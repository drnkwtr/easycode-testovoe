<?php

declare(strict_types=1);

namespace Tests\Unit\Analysis;

use App\Services\Analysis\Rules\ClientGhostingRule;
use App\Types\DialogOutcomeType;

class ClientGhostingRuleTest extends RuleTestCase
{
    private ClientGhostingRule $rule;

    protected function setUp(): void
    {
        parent::setUp();

        $this->rule = new ClientGhostingRule();
    }

    public function test_client_stopped_answering(): void
    {
        $context = $this->context([
            $this->client(0),
            $this->manager(10),
            $this->manager(60, 'Подскажите, актуально ещё?'),
        ]);

        $events = $this->rule->analyze($context, $this->rule());

        $this->assertCount(1, $events);
        $this->assertSame(3, $events[0]->details['last_message_position']);
        $this->assertSame([3], $events[0]->triggerMessageIds);
        $this->assertStringContainsString('№3', $events[0]->title);
    }

    public function test_last_word_of_the_client_is_not_ghosting(): void
    {
        $context = $this->context([
            $this->manager(0),
            $this->client(10, 'Спасибо, не интересно'),
        ]);

        $this->assertSame([], $this->rule->analyze($context, $this->rule()));
    }

    public function test_purchase_is_not_ghosting(): void
    {
        $context = $this->context([
            $this->client(0),
            $this->manager(10, 'Счёт отправил'),
        ], DialogOutcomeType::PURCHASED);

        $this->assertSame([], $this->rule->analyze($context, $this->rule()));
    }

    public function test_fresh_dialog_in_progress_is_not_ghosting(): void
    {
        $context = $this->context(
            [
                $this->client(0),
                $this->manager(10),
            ],
            DialogOutcomeType::IN_PROGRESS,
            $this->start->copy()->addHours(3),
        );

        $this->assertSame([], $this->rule->analyze($context, $this->rule()));
    }

    public function test_silence_threshold_comes_from_config(): void
    {
        $context = $this->context(
            [
                $this->client(0),
                $this->manager(10),
            ],
            DialogOutcomeType::IN_PROGRESS,
            $this->start->copy()->addHours(5),
        );

        $this->assertCount(1, $this->rule->analyze($context, $this->rule(['silence_hours' => 4])));
        $this->assertSame([], $this->rule->analyze($context, $this->rule(['silence_hours' => 8])));
    }

    public function test_empty_dialog_is_skipped(): void
    {
        $this->assertSame([], $this->rule->analyze($this->context([]), $this->rule()));
    }
}
