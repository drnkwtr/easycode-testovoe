<?php

declare(strict_types=1);

namespace Tests\Unit\Analysis;

use App\Services\Analysis\Rules\UnansweredQuestionRule;

class UnansweredQuestionRuleTest extends RuleTestCase
{
    private UnansweredQuestionRule $rule;

    protected function setUp(): void
    {
        parent::setUp();

        $this->rule = new UnansweredQuestionRule();
    }

    public function test_question_after_the_last_manager_message_is_detected(): void
    {
        $context = $this->context([
            $this->client(0, 'Здравствуйте'),
            $this->manager(5, 'Добрый день!'),
            $this->client(10, 'А доставка в Казань есть?'),
        ]);

        $events = $this->rule->analyze($context, $this->rule());

        $this->assertCount(1, $events);
        $this->assertSame([3], $events[0]->details['positions']);
        $this->assertSame(1, $events[0]->details['questions_count']);
        $this->assertSame([3], $events[0]->triggerMessageIds);
    }

    public function test_answered_question_is_ignored(): void
    {
        $context = $this->context([
            $this->client(0, 'А доставка в Казань есть?'),
            $this->manager(5, 'Да, три дня'),
        ]);

        $this->assertSame([], $this->rule->analyze($context, $this->rule()));
    }

    public function test_several_questions_produce_one_event(): void
    {
        $context = $this->context([
            $this->manager(0, 'Добрый день!'),
            $this->client(5, 'А гарантия какая?'),
            $this->client(6, 'И когда привезёте?'),
        ]);

        $events = $this->rule->analyze($context, $this->rule());

        $this->assertCount(1, $events);
        $this->assertSame([2, 3], $events[0]->details['positions']);
        $this->assertSame([2, 3], $events[0]->triggerMessageIds);
    }

    public function test_statement_without_question_is_ignored(): void
    {
        $context = $this->context([
            $this->manager(0, 'Добрый день!'),
            $this->client(5, 'Спасибо, подумаю.'),
        ]);

        $this->assertSame([], $this->rule->analyze($context, $this->rule()));
    }

    public function test_markers_come_from_config(): void
    {
        $context = $this->context([
            $this->manager(0, 'Добрый день!'),
            $this->client(5, 'Уточните пожалуйста по срокам'),
        ]);

        $this->assertSame([], $this->rule->analyze($context, $this->rule()));
        $this->assertCount(1, $this->rule->analyze($context, $this->rule(['markers' => ['?', 'уточните']])));
    }
}
