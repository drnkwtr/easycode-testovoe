<?php

declare(strict_types=1);

namespace App\Services\Analysis\Rules;

use App\DTO\Analysis\DetectedEventDTO;
use App\DTO\Analysis\DialogContextDTO;
use App\DTO\Dialog\MessageDTO;
use App\DTO\Rule\RuleDTO;
use App\Services\Analysis\RuleAnalyzer;
use App\Types\MessageSenderType;

final readonly class KeywordMatchRule implements RuleAnalyzer
{
    private const int DEFAULT_MIN_HITS = 1;

    public static function handler(): string
    {
        return 'keyword_match';
    }

    public static function configSchema(): array
    {
        return [
            [
                'key' => 'keywords',
                'label' => 'Ключевые слова',
                'type' => 'list',
                'default' => [],
            ],
            [
                'key' => 'sender',
                'label' => 'Чьи сообщения проверять',
                'type' => 'select',
                'options' => MessageSenderType::ALL,
                'default' => MessageSenderType::CLIENT->value,
            ],
            [
                'key' => 'min_hits',
                'label' => 'Минимум совпадений',
                'type' => 'integer',
                'min' => 1,
                'default' => self::DEFAULT_MIN_HITS,
            ],
        ];
    }

    public static function defaultConfig(): array
    {
        return [
            'keywords' => [],
            'sender' => MessageSenderType::CLIENT->value,
            'min_hits' => self::DEFAULT_MIN_HITS,
        ];
    }

    public function analyze(DialogContextDTO $dialog, RuleDTO $rule): array
    {
        $keywords = array_values(array_filter(array_map(trim(...), (array) $rule->config('keywords', []))));

        if ($keywords === []) {
            return [];
        }

        $sender = MessageSenderType::tryFrom((string) $rule->config('sender', MessageSenderType::CLIENT->value))
            ?? MessageSenderType::CLIENT;
        $minHits = max(1, (int) $rule->config('min_hits', self::DEFAULT_MIN_HITS));

        $matched = [];
        $found = [];

        foreach ($dialog->from($sender) as $message) {
            $hits = $this->hits($message->body, $keywords);

            if ($hits === []) {
                continue;
            }

            $matched[] = $message;
            $found = [...$found, ...$hits];
        }

        if (count($matched) < $minHits) {
            return [];
        }

        return [
            new DetectedEventDTO(
                title: $rule->name,
                details: [
                    'keywords' => array_values(array_unique($found)),
                    'hits' => count($matched),
                    'sender' => $sender->value,
                    'positions' => array_map(static fn (MessageDTO $message) => $message->position, $matched),
                ],
                triggerMessageIds: array_map(static fn (MessageDTO $message) => $message->id, $matched),
            ),
        ];
    }

    private function hits(string $body, array $keywords): array
    {
        return array_values(array_filter(
            $keywords,
            static fn (string $keyword) => mb_stripos($body, $keyword) !== false,
        ));
    }
}
