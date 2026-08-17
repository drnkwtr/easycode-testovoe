<?php

declare(strict_types=1);

namespace Tests\Feature\Dialog;

use App\Actions\Dialog\AnalyzeDialogAction;
use App\DTO\Dialog\DialogDTO;
use App\DTO\Rule\RuleDTO;
use App\Models\User;
use App\Repositories\AnalysisRuleRepository;
use App\Repositories\ClientRepository;
use App\Repositories\DialogRepository;
use App\Repositories\MessageRepository;
use App\Services\Analysis\Rules\SlowResponseRule;
use App\Types\DialogOutcomeType;
use App\Types\EventSeverityType;
use App\Types\MessageSenderType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DialogApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $manager;

    private User $otherManager;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedUsers();

        $this->admin = $this->user('admin@easycode.test');
        $this->manager = $this->user('ivanov@easycode.test');
        $this->otherManager = $this->user('petrova@easycode.test');
    }

    public function test_guest_cannot_list_dialogs(): void
    {
        $this->getJson('/api/v1/dialogs')->assertUnauthorized();
    }

    public function test_manager_sees_only_own_dialogs(): void
    {
        $own = $this->dialog($this->manager);
        $this->dialog($this->otherManager);

        $this->actingAs($this->manager)
            ->getJson('/api/v1/dialogs')
            ->assertOk()
            ->assertJsonPath('meta.total_count', 1)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $own->id);
    }

    public function test_admin_sees_every_dialog(): void
    {
        $this->dialog($this->manager);
        $this->dialog($this->otherManager);

        $this->actingAs($this->admin)
            ->getJson('/api/v1/dialogs')
            ->assertOk()
            ->assertJsonPath('meta.total_count', 2);
    }

    public function test_freshest_dialog_goes_first(): void
    {
        $older = $this->dialog($this->manager, lastMessageHoursAgo: 5);
        $fresher = $this->dialog($this->manager, lastMessageHoursAgo: 1);

        $this->actingAs($this->manager)
            ->getJson('/api/v1/dialogs')
            ->assertOk()
            ->assertJsonPath('data.0.id', $fresher->id)
            ->assertJsonPath('data.1.id', $older->id);
    }

    public function test_second_page_returns_remaining_dialogs(): void
    {
        $this->dialog($this->manager);
        $this->dialog($this->manager);
        $this->dialog($this->manager);

        $this->actingAs($this->manager)
            ->getJson('/api/v1/dialogs?page=2&perPage=2')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.current_page', 2)
            ->assertJsonPath('meta.total_count', 3)
            ->assertJsonPath('meta.page_count', 2);
    }

    public function test_unknown_relation_is_rejected(): void
    {
        $this->actingAs($this->manager)
            ->getJson('/api/v1/dialogs?include[]=secrets')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('include.0');
    }

    public function test_relations_come_only_when_requested(): void
    {
        $dialog = $this->dialog($this->manager);

        $this->actingAs($this->manager)
            ->getJson('/api/v1/dialogs')
            ->assertOk()
            ->assertJsonMissingPath('data.0.messages')
            ->assertJsonMissingPath('data.0.client');

        $this->actingAs($this->manager)
            ->getJson('/api/v1/dialogs?include[]=messages&include[]=client')
            ->assertOk()
            ->assertJsonCount(2, 'data.0.messages')
            ->assertJsonPath('data.0.client.name', 'ООО «Ромашка»')
            ->assertJsonPath('data.0.messages.0.position', 1)
            ->assertJsonPath('data.0.id', $dialog->id);
    }

    public function test_dialog_card_returns_messages_and_events(): void
    {
        $dialog = $this->dialog($this->manager);
        $this->analyze($dialog);

        $this->actingAs($this->manager)
            ->getJson("/api/v1/dialogs/{$dialog->id}?include[]=messages&include[]=events&include[]=events.messages")
            ->assertOk()
            ->assertJsonPath('id', $dialog->id)
            ->assertJsonPath('outcome', DialogOutcomeType::NOT_PURCHASED->value)
            ->assertJsonCount(2, 'messages')
            ->assertJsonCount(1, 'events')
            ->assertJsonPath('events.0.rule_code', 'slow_response')
            ->assertJsonPath('events.0.severity', EventSeverityType::MEDIUM->value)
            ->assertJsonCount(2, 'events.0.message_ids');

        $this->actingAs($this->manager)
            ->getJson("/api/v1/dialogs/{$dialog->id}?include[]=events")
            ->assertOk()
            ->assertJsonCount(1, 'events')
            ->assertJsonMissingPath('events.0.message_ids');
    }

    public function test_foreign_dialog_answers_404_not_403(): void
    {
        $foreign = $this->dialog($this->otherManager);

        $this->actingAs($this->manager)
            ->getJson("/api/v1/dialogs/{$foreign->id}")
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }

    public function test_admin_opens_foreign_dialog(): void
    {
        $foreign = $this->dialog($this->otherManager);

        $this->actingAs($this->admin)
            ->getJson("/api/v1/dialogs/{$foreign->id}?include[]=manager")
            ->assertOk()
            ->assertJsonPath('manager.email', 'petrova@easycode.test');
    }

    public function test_admin_reanalyzes_dialog(): void
    {
        $dialog = $this->dialog($this->manager);
        $this->rule();

        $this->actingAs($this->admin)
            ->postJson("/api/v1/dialogs/{$dialog->id}/analyze")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.rule_code', 'slow_response')
            ->assertJsonPath('data.0.dialog_id', $dialog->id);

        $this->assertNotNull(app(DialogRepository::class)->show($dialog->id)->analyzedAt);
    }

    public function test_disabled_rule_removes_its_events_on_reanalysis(): void
    {
        $dialog = $this->dialog($this->manager);
        $rule = $this->rule();

        $this->actingAs($this->admin)->postJson("/api/v1/dialogs/{$dialog->id}/analyze")->assertJsonCount(1, 'data');

        app(AnalysisRuleRepository::class)->update($rule->id, ['is_enabled' => false]);

        $this->actingAs($this->admin)
            ->postJson("/api/v1/dialogs/{$dialog->id}/analyze")
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_manager_cannot_reanalyze_dialog(): void
    {
        $dialog = $this->dialog($this->manager);

        $this->actingAs($this->manager)
            ->postJson("/api/v1/dialogs/{$dialog->id}/analyze")
            ->assertForbidden();
    }

    public function test_missing_dialog_answers_404(): void
    {
        $this->actingAs($this->admin)
            ->getJson('/api/v1/dialogs/999')
            ->assertNotFound();
    }

    private function analyze(DialogDTO $dialog): void
    {
        $this->rule();

        app(AnalyzeDialogAction::class)->do($dialog->id);
    }

    private function rule(): RuleDTO
    {
        return app(AnalysisRuleRepository::class)->updateOrCreate(
            ['code' => 'slow_response'],
            [
                'name' => 'Долгий ответ менеджера',
                'handler' => SlowResponseRule::handler(),
                'severity' => EventSeverityType::MEDIUM,
                'is_enabled' => true,
                'config' => ['threshold_minutes' => 30],
                'sort_order' => 10,
            ],
        );
    }

    private function dialog(
        User $manager,
        DialogOutcomeType $outcome = DialogOutcomeType::NOT_PURCHASED,
        int $lastMessageHoursAgo = 1,
    ): DialogDTO {
        $client = app(ClientRepository::class)->updateOrCreate(['name' => 'ООО «Ромашка»']);

        $startedAt = now()->subHours($lastMessageHoursAgo + 1);

        $dialog = app(DialogRepository::class)->store([
            'manager_id' => $manager->getKey(),
            'client_id' => $client->id,
            'outcome' => $outcome,
            'started_at' => $startedAt,
            'last_message_at' => $startedAt->copy()->addHour(),
            'messages_count' => 2,
        ]);

        $messages = app(MessageRepository::class);

        $messages->store([
            'dialog_id' => $dialog->id,
            'position' => 1,
            'sender' => MessageSenderType::CLIENT,
            'body' => 'Здравствуйте! Сколько стоит партия?',
            'sent_at' => $startedAt,
            'response_time_seconds' => null,
        ]);

        $messages->store([
            'dialog_id' => $dialog->id,
            'position' => 2,
            'sender' => MessageSenderType::MANAGER,
            'body' => 'Добрый день! Сейчас посчитаю.',
            'sent_at' => $startedAt->copy()->addHour(),
            'response_time_seconds' => 3600,
        ]);

        return $dialog;
    }

    private function user(string $email): User
    {
        return User::query()->where('email', $email)->firstOrFail();
    }
}
