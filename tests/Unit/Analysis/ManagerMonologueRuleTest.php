<?php

declare(strict_types=1);

namespace Tests\Unit\Analysis;

use App\Services\Analysis\Rules\ManagerMonologueRule;

class ManagerMonologueRuleTest extends RuleTestCase
{
    private ManagerMonologueRule $rule;

    protected function setUp(): void
    {
        parent::setUp();

        $this->rule = new ManagerMonologueRule();
    }

    public function test_streak_at_the_end_of_the_dialog_is_detected(): void
    {
        $context = $this->context([
            $this->client(0, 'Здравствуйте'),
            $this->manager(5),
            $this->manager(60),
            $this->manager(600),
            $this->manager(1500),
        ]);

        $events = $this->rule->analyze($context, $this->rule());

        $this->assertCount(1, $events);
        $this->assertSame(4, $events[0]->details['messages_in_row']);
        $this->assertSame(2, $events[0]->details['from_position']);
        $this->assertSame(5, $events[0]->details['to_position']);
        $this->assertSame([2, 3, 4, 5], $events[0]->triggerMessageIds);
    }

    public function test_client_reply_breaks_the_streak(): void
    {
        $context = $this->context([
            $this->manager(0),
            $this->manager(5),
            $this->manager(10),
            $this->client(15, 'Да, интересно'),
            $this->manager(20),
        ]);

        $this->assertSame([], $this->rule->analyze($context, $this->rule()));
    }

    public function test_two_streaks_produce_two_events(): void
    {
        $context = $this->context([
            $this->manager(0),
            $this->manager(5),
            $this->manager(10),
            $this->manager(15),
            $this->client(20, 'Да'),
            $this->manager(25),
            $this->manager(30),
            $this->manager(35),
            $this->manager(40),
        ]);

        $events = $this->rule->analyze($context, $this->rule());

        $this->assertCount(2, $events);
        $this->assertSame([1, 4], [$events[0]->details['from_position'], $events[0]->details['to_position']]);
        $this->assertSame([6, 9], [$events[1]->details['from_position'], $events[1]->details['to_position']]);
    }

    public function test_max_in_row_comes_from_config(): void
    {
        $context = $this->context([
            $this->manager(0),
            $this->manager(5),
        ]);

        $this->assertSame([], $this->rule->analyze($context, $this->rule()));
        $this->assertCount(1, $this->rule->analyze($context, $this->rule(['max_in_row' => 1])));
    }
}
