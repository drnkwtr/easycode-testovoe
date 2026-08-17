<?php

declare(strict_types=1);

namespace Tests\Unit\Analysis;

use App\Services\Analysis\Rules\SlowResponseRule;
use App\Types\EventSeverityType;

class SlowResponseRuleTest extends RuleTestCase
{
    private SlowResponseRule $rule;

    protected function setUp(): void
    {
        parent::setUp();

        $this->rule = new SlowResponseRule();
    }

    public function test_late_answer_is_detected(): void
    {
        $context = $this->context([
            $this->client(0, 'Здравствуйте, сколько стоит?'),
            $this->manager(47, 'Добрый день! 120 000 рублей.'),
        ]);

        $events = $this->rule->analyze($context, $this->rule());

        $this->assertCount(1, $events);
        $this->assertSame(47, $events[0]->details['response_minutes']);
        $this->assertSame(30, $events[0]->details['threshold_minutes']);
        $this->assertSame([2], $events[0]->triggerMessageIds);
        $this->assertSame([1], $events[0]->contextMessageIds);
        $this->assertStringContainsString('47 мин.', $events[0]->title);
    }

    public function test_fast_answer_is_ignored(): void
    {
        $context = $this->context([
            $this->client(0),
            $this->manager(12),
        ]);

        $this->assertSame([], $this->rule->analyze($context, $this->rule()));
    }

    public function test_threshold_comes_from_rule_config(): void
    {
        $context = $this->context([
            $this->client(0),
            $this->manager(45),
        ]);

        $this->assertSame([], $this->rule->analyze($context, $this->rule(['threshold_minutes' => 60])));
        $this->assertCount(1, $this->rule->analyze($context, $this->rule(['threshold_minutes' => 10])));
    }

    public function test_waiting_is_counted_from_the_first_client_message(): void
    {
        $context = $this->context([
            $this->client(0, 'Здравствуйте'),
            $this->client(5, 'Вы на месте?'),
            $this->manager(40, 'Извините за задержку'),
        ]);

        $events = $this->rule->analyze($context, $this->rule());

        $this->assertCount(1, $events);
        $this->assertSame(40, $events[0]->details['response_minutes']);
        $this->assertSame(1, $events[0]->details['client_message_position']);
    }

    public function test_severity_is_taken_from_the_rule(): void
    {
        $context = $this->context([
            $this->client(0),
            $this->manager(90),
        ]);

        $rule = $this->rule(severity: EventSeverityType::HIGH);
        $stored = $this->rule->analyze($context, $rule)[0]->toStoreDto(1, $rule, $this->start);

        $this->assertSame(EventSeverityType::HIGH, $stored->severity);
        $this->assertSame($rule->code, $stored->type);
    }
}
