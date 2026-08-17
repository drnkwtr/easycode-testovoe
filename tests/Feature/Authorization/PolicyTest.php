<?php

declare(strict_types=1);

namespace Tests\Feature\Authorization;

use App\Models\AnalysisRule;
use App\Models\Dialog;
use App\Models\User;
use App\Repositories\AnalysisRuleRepository;
use App\Repositories\ClientRepository;
use App\Repositories\DialogRepository;
use App\Types\DialogOutcomeType;
use App\Types\EventSeverityType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class PolicyTest extends TestCase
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

    public function test_only_admin_manages_rules(): void
    {
        $rule = $this->rule();

        $this->assertTrue(Gate::forUser($this->admin)->allows('create', AnalysisRule::class));
        $this->assertTrue(Gate::forUser($this->admin)->allows('update', $rule));
        $this->assertTrue(Gate::forUser($this->admin)->allows('delete', $rule));

        $this->assertFalse(Gate::forUser($this->manager)->allows('create', AnalysisRule::class));
        $this->assertFalse(Gate::forUser($this->manager)->allows('update', $rule));
        $this->assertFalse(Gate::forUser($this->manager)->allows('delete', $rule));
    }

    public function test_manager_may_only_read_rules(): void
    {
        $rule = $this->rule();

        $this->assertTrue(Gate::forUser($this->manager)->allows('viewAny', AnalysisRule::class));
        $this->assertTrue(Gate::forUser($this->manager)->allows('view', $rule));
    }

    public function test_only_admin_reanalyzes_dialog(): void
    {
        $dialog = $this->dialog($this->manager);

        $this->assertTrue(Gate::forUser($this->admin)->allows('analyze', $dialog));
        $this->assertFalse(Gate::forUser($this->manager)->allows('analyze', $dialog));
    }

    public function test_manager_may_view_only_own_dialog(): void
    {
        $own = $this->dialog($this->manager);
        $foreign = $this->dialog($this->otherManager);

        $this->assertTrue(Gate::forUser($this->manager)->allows('view', $own));
        $this->assertFalse(Gate::forUser($this->manager)->allows('view', $foreign));
        $this->assertTrue(Gate::forUser($this->admin)->allows('view', $foreign));
    }

    private function user(string $email): User
    {
        return User::query()->where('email', $email)->firstOrFail();
    }

    private function rule(): AnalysisRule
    {
        $dto = app(AnalysisRuleRepository::class)->store([
            'code' => 'slow_response',
            'name' => 'Долгий ответ менеджера',
            'handler' => 'slow_response',
            'severity' => EventSeverityType::MEDIUM,
            'is_enabled' => true,
            'config' => ['threshold_minutes' => 30],
            'sort_order' => 0,
        ]);

        return AnalysisRule::query()->findOrFail($dto->id);
    }

    private function dialog(User $manager): Dialog
    {
        $client = app(ClientRepository::class)->store([
            'name' => 'ООО «Ромашка»',
            'phone' => '+7 900 000-00-00',
        ]);

        $dto = app(DialogRepository::class)->store([
            'manager_id' => $manager->getKey(),
            'client_id' => $client->id,
            'outcome' => DialogOutcomeType::IN_PROGRESS,
            'started_at' => now()->subDay(),
            'last_message_at' => now()->subHour(),
            'messages_count' => 0,
        ]);

        return Dialog::query()->findOrFail($dto->id);
    }
}
