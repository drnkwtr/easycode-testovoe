<?php

declare(strict_types=1);

namespace Tests\Feature\Rule;

use App\DTO\Rule\RuleDTO;
use App\Models\User;
use App\Repositories\AnalysisRuleRepository;
use App\Services\Analysis\Rules\KeywordMatchRule;
use App\Services\Analysis\Rules\SlowResponseRule;
use App\Types\EventSeverityType;
use App\Types\MessageSenderType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RuleApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $manager;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedUsers();

        $this->admin = $this->user('admin@easycode.test');
        $this->manager = $this->user('ivanov@easycode.test');
    }

    public function test_guest_cannot_list_rules(): void
    {
        $this->getJson('/api/v1/rules')->assertUnauthorized();
    }

    public function test_manager_reads_rules(): void
    {
        $rule = $this->rule();

        $this->actingAs($this->manager)
            ->getJson('/api/v1/rules')
            ->assertOk()
            ->assertJsonPath('meta.total_count', 1)
            ->assertJsonPath('data.0.code', $rule->code)
            ->assertJsonPath('data.0.config.threshold_minutes', 30);
    }

    public function test_rules_come_in_display_order(): void
    {
        $this->rule('stop_words', sortOrder: 70);
        $this->rule('slow_response', sortOrder: 10);

        $this->actingAs($this->manager)
            ->getJson('/api/v1/rules?perPage=-1')
            ->assertOk()
            ->assertJsonPath('data.0.code', 'slow_response')
            ->assertJsonPath('data.1.code', 'stop_words');
    }

    public function test_manager_cannot_create_rule(): void
    {
        $this->actingAs($this->manager)
            ->postJson('/api/v1/rules', $this->payload())
            ->assertForbidden();
    }

    public function test_manager_cannot_update_or_delete_rule(): void
    {
        $rule = $this->rule();

        $this->actingAs($this->manager)
            ->patchJson("/api/v1/rules/{$rule->id}", ['is_enabled' => false])
            ->assertForbidden();

        $this->actingAs($this->manager)
            ->deleteJson("/api/v1/rules/{$rule->id}")
            ->assertForbidden();
    }

    public function test_admin_creates_keyword_rule_without_touching_code(): void
    {
        $this->actingAs($this->admin)
            ->postJson('/api/v1/rules', $this->payload())
            ->assertCreated()
            ->assertJsonPath('code', 'delivery_questions')
            ->assertJsonPath('handler', KeywordMatchRule::handler())
            ->assertJsonPath('config.keywords', ['доставка', 'когда привезёте'])
            ->assertJsonPath('config.sender', MessageSenderType::CLIENT->value)
            ->assertJsonPath('config.min_hits', 1);
    }

    public function test_config_is_normalized_by_handler_schema(): void
    {
        $this->actingAs($this->admin)
            ->postJson('/api/v1/rules', $this->payload([
                'config' => [
                    'keywords' => ['  доставка  ', '', 'сроки'],
                    'sender' => 'нет такого',
                    'min_hits' => 0,
                    'unknown_key' => 'мусор',
                ],
            ]))
            ->assertCreated()
            ->assertJsonPath('config.keywords', ['доставка', 'сроки'])
            ->assertJsonPath('config.sender', MessageSenderType::CLIENT->value)
            ->assertJsonPath('config.min_hits', 1)
            ->assertJsonMissingPath('config.unknown_key');
    }

    public function test_unknown_handler_is_rejected(): void
    {
        $this->actingAs($this->admin)
            ->postJson('/api/v1/rules', $this->payload(['handler' => 'telepathy']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('handler');
    }

    public function test_duplicate_code_is_rejected(): void
    {
        $this->rule();

        $this->actingAs($this->admin)
            ->postJson('/api/v1/rules', $this->payload(['code' => 'slow_response']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('code');
    }

    public function test_admin_toggles_rule_off(): void
    {
        $rule = $this->rule();

        $this->actingAs($this->admin)
            ->patchJson("/api/v1/rules/{$rule->id}", ['is_enabled' => false])
            ->assertOk()
            ->assertJsonPath('is_enabled', false)
            ->assertJsonPath('name', $rule->name);
    }

    public function test_partial_update_keeps_untouched_fields(): void
    {
        $rule = $this->rule();

        $this->actingAs($this->admin)
            ->patchJson("/api/v1/rules/{$rule->id}", ['severity' => EventSeverityType::HIGH->value])
            ->assertOk()
            ->assertJsonPath('severity', EventSeverityType::HIGH->value)
            ->assertJsonPath('name', $rule->name)
            ->assertJsonPath('is_enabled', true)
            ->assertJsonPath('config.threshold_minutes', 30);
    }

    public function test_explicit_null_clears_the_field(): void
    {
        $rule = $this->rule();
        $this->assertNotNull($rule->description);

        $this->actingAs($this->admin)
            ->patchJson("/api/v1/rules/{$rule->id}", ['description' => null])
            ->assertOk()
            ->assertJsonPath('description', null)
            ->assertJsonPath('name', $rule->name);
    }

    public function test_update_normalizes_config_for_existing_handler(): void
    {
        $rule = $this->rule();

        $this->actingAs($this->admin)
            ->patchJson("/api/v1/rules/{$rule->id}", ['config' => ['threshold_minutes' => '45', 'nonsense' => 1]])
            ->assertOk()
            ->assertJsonPath('config.threshold_minutes', 45)
            ->assertJsonMissingPath('config.nonsense');
    }

    public function test_admin_deletes_rule(): void
    {
        $rule = $this->rule();

        $this->actingAs($this->admin)
            ->deleteJson("/api/v1/rules/{$rule->id}")
            ->assertNoContent();

        $this->actingAs($this->admin)
            ->getJson("/api/v1/rules/{$rule->id}")
            ->assertNotFound();
    }

    public function test_handlers_endpoint_describes_config_schema(): void
    {
        $response = $this->actingAs($this->manager)
            ->getJson('/api/v1/rule-handlers')
            ->assertOk()
            ->assertJsonCount(6, 'data');

        $handlers = collect($response->json('data'))->keyBy('handler');

        $this->assertSame(
            SlowResponseRule::defaultConfig(),
            $handlers[SlowResponseRule::handler()]['default_config'],
        );
        $this->assertSame(
            'threshold_minutes',
            $handlers[SlowResponseRule::handler()]['config_schema'][0]['key'],
        );
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'code' => 'delivery_questions',
            'name' => 'Вопросы о доставке',
            'description' => 'Клиент спрашивал про сроки',
            'handler' => KeywordMatchRule::handler(),
            'severity' => EventSeverityType::LOW->value,
            'config' => ['keywords' => ['доставка', 'когда привезёте']],
            'sort_order' => 20,
        ], $overrides);
    }

    private function rule(string $code = 'slow_response', int $sortOrder = 10): RuleDTO
    {
        return app(AnalysisRuleRepository::class)->store([
            'code' => $code,
            'name' => 'Долгий ответ менеджера',
            'description' => 'Ответ позже получаса',
            'handler' => SlowResponseRule::handler(),
            'severity' => EventSeverityType::MEDIUM,
            'is_enabled' => true,
            'config' => ['threshold_minutes' => 30],
            'sort_order' => $sortOrder,
        ]);
    }

    private function user(string $email): User
    {
        return User::query()->where('email', $email)->firstOrFail();
    }
}
