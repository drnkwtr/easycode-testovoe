<?php

declare(strict_types=1);

namespace Tests\Unit\Analysis;

use App\Services\Analysis\Rules\KeywordMatchRule;
use App\Types\MessageSenderType;

class KeywordMatchRuleTest extends RuleTestCase
{
    private KeywordMatchRule $rule;

    protected function setUp(): void
    {
        parent::setUp();

        $this->rule = new KeywordMatchRule();
    }

    public function test_client_objection_is_detected(): void
    {
        $context = $this->context([
            $this->manager(0, 'Стоимость 120 000 рублей'),
            $this->client(5, 'Это дорого, я подумаю'),
        ]);

        $events = $this->rule->analyze($context, $this->rule([
            'keywords' => ['дорого', 'подумаю', 'у конкурентов дешевле'],
        ]));

        $this->assertCount(1, $events);
        $this->assertSame(['дорого', 'подумаю'], $events[0]->details['keywords']);
        $this->assertSame(1, $events[0]->details['hits']);
        $this->assertSame([2], $events[0]->triggerMessageIds);
        $this->assertSame('Тестовое правило', $events[0]->title);
    }

    public function test_match_is_case_insensitive(): void
    {
        $context = $this->context([
            $this->client(0, 'ДОРОГО!'),
        ]);

        $this->assertCount(1, $this->rule->analyze($context, $this->rule(['keywords' => ['дорого']])));
    }

    public function test_sender_from_config_limits_the_search(): void
    {
        $context = $this->context([
            $this->client(0, 'А есть скидка?'),
            $this->manager(5, 'Не знаю, это не ко мне'),
        ]);

        $config = ['keywords' => ['не знаю'], 'sender' => MessageSenderType::MANAGER->value];

        $events = $this->rule->analyze($context, $this->rule($config));

        $this->assertCount(1, $events);
        $this->assertSame([2], $events[0]->triggerMessageIds);
        $this->assertSame([], $this->rule->analyze($context, $this->rule([...$config, 'sender' => 'client'])));
    }

    public function test_min_hits_is_respected(): void
    {
        $context = $this->context([
            $this->client(0, 'Дорого'),
            $this->manager(5, 'Есть рассрочка'),
            $this->client(10, 'Всё равно подумаю'),
        ]);

        $config = ['keywords' => ['дорого', 'подумаю']];

        $this->assertCount(1, $this->rule->analyze($context, $this->rule([...$config, 'min_hits' => 2])));
        $this->assertSame([], $this->rule->analyze($context, $this->rule([...$config, 'min_hits' => 3])));
    }

    public function test_rule_without_keywords_does_nothing(): void
    {
        $context = $this->context([$this->client(0, 'Дорого')]);

        $this->assertSame([], $this->rule->analyze($context, $this->rule()));
    }
}
