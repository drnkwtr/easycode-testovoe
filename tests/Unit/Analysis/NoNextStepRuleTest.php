<?php

declare(strict_types=1);

namespace Tests\Unit\Analysis;

use App\Services\Analysis\Rules\NoNextStepRule;
use App\Types\DialogOutcomeType;

class NoNextStepRuleTest extends RuleTestCase
{
    private NoNextStepRule $rule;

    protected function setUp(): void
    {
        parent::setUp();

        $this->rule = new NoNextStepRule();
    }

    public function test_dialog_without_call_to_action_is_detected(): void
    {
        $context = $this->context([
            $this->client(0, 'Сколько стоит?'),
            $this->manager(5, '120 000 рублей'),
            $this->client(10, 'Понятно'),
            $this->manager(15, 'Да, вот такая цена'),
        ]);

        $events = $this->rule->analyze($context, $this->rule());

        $this->assertCount(1, $events);
        $this->assertSame(2, $events[0]->details['manager_messages_count']);
        $this->assertSame(4, $events[0]->details['last_manager_message_position']);
        $this->assertSame([4], $events[0]->contextMessageIds);
        $this->assertSame([], $events[0]->triggerMessageIds);
    }

    public function test_offered_next_step_is_ignored(): void
    {
        $context = $this->context([
            $this->client(0, 'Сколько стоит?'),
            $this->manager(5, '120 000 рублей, давайте я выставлю счёт'),
        ]);

        $this->assertSame([], $this->rule->analyze($context, $this->rule()));
    }

    public function test_purchase_is_ignored(): void
    {
        $context = $this->context([
            $this->client(0, 'Беру'),
            $this->manager(5, 'Отлично'),
        ], DialogOutcomeType::PURCHASED);

        $this->assertSame([], $this->rule->analyze($context, $this->rule()));
    }

    public function test_dialog_without_manager_messages_is_ignored(): void
    {
        $context = $this->context([
            $this->client(0, 'Здравствуйте'),
        ]);

        $this->assertSame([], $this->rule->analyze($context, $this->rule()));
    }

    public function test_phrases_come_from_config(): void
    {
        $context = $this->context([
            $this->client(0, 'Сколько стоит?'),
            $this->manager(5, 'Готов записать вас на примерку'),
        ]);

        $this->assertCount(1, $this->rule->analyze($context, $this->rule()));
        $this->assertSame([], $this->rule->analyze($context, $this->rule(['phrases' => ['примерк']])));
    }
}
