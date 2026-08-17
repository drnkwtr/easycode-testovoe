<?php

declare(strict_types=1);

namespace App\Services\Analysis\Rules;

use App\DTO\Analysis\DetectedEventDTO;
use App\DTO\Analysis\DialogContextDTO;
use App\DTO\Dialog\MessageDTO;
use App\DTO\Rule\RuleDTO;
use App\Services\Analysis\RuleAnalyzer;
use App\Types\MessageSenderType;

final readonly class ManagerMonologueRule implements RuleAnalyzer
{
    private const int DEFAULT_MAX_IN_ROW = 3;

    public static function handler(): string
    {
        return 'manager_monologue';
    }

    public static function configSchema(): array
    {
        return [
            [
                'key' => 'max_in_row',
                'label' => 'Сообщений подряд без ответа клиента',
                'type' => 'integer',
                'min' => 1,
                'default' => self::DEFAULT_MAX_IN_ROW,
            ],
        ];
    }

    public static function defaultConfig(): array
    {
        return ['max_in_row' => self::DEFAULT_MAX_IN_ROW];
    }

    public function analyze(DialogContextDTO $dialog, RuleDTO $rule): array
    {
        $maxInRow = max(1, (int) $rule->config('max_in_row', self::DEFAULT_MAX_IN_ROW));

        $events = [];
        $streak = [];

        foreach ($dialog->messages as $message) {
            if ($message->isFrom(MessageSenderType::SYSTEM)) {
                continue;
            }

            if ($message->isFrom(MessageSenderType::MANAGER)) {
                $streak[] = $message;

                continue;
            }

            $events = [...$events, ...$this->flush($streak, $maxInRow)];
            $streak = [];
        }

        return [...$events, ...$this->flush($streak, $maxInRow)];
    }

    private function flush(array $streak, int $maxInRow): array
    {
        if (count($streak) <= $maxInRow) {
            return [];
        }

        $first = $streak[0];
        $last = $streak[count($streak) - 1];

        return [
            new DetectedEventDTO(
                title: sprintf(
                    'Менеджер отправил %d сообщений подряд без ответа клиента (№%d–№%d)',
                    count($streak),
                    $first->position,
                    $last->position,
                ),
                details: [
                    'messages_in_row' => count($streak),
                    'max_in_row' => $maxInRow,
                    'from_position' => $first->position,
                    'to_position' => $last->position,
                ],
                triggerMessageIds: array_map(static fn (MessageDTO $message) => $message->id, $streak),
            ),
        ];
    }
}
