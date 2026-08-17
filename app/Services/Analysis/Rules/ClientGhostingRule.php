<?php

declare(strict_types=1);

namespace App\Services\Analysis\Rules;

use App\DTO\Analysis\DetectedEventDTO;
use App\DTO\Analysis\DialogContextDTO;
use App\DTO\Rule\RuleDTO;
use App\Services\Analysis\RuleAnalyzer;
use App\Types\MessageSenderType;

final readonly class ClientGhostingRule implements RuleAnalyzer
{
    private const int DEFAULT_SILENCE_HOURS = 24;

    public static function handler(): string
    {
        return 'client_ghosting';
    }

    public static function configSchema(): array
    {
        return [
            [
                'key' => 'silence_hours',
                'label' => 'Молчание клиента, часов',
                'type' => 'integer',
                'min' => 1,
                'default' => self::DEFAULT_SILENCE_HOURS,
            ],
        ];
    }

    public static function defaultConfig(): array
    {
        return ['silence_hours' => self::DEFAULT_SILENCE_HOURS];
    }

    public function analyze(DialogContextDTO $dialog, RuleDTO $rule): array
    {
        $last = $dialog->lastMessage();

        if ($dialog->isPurchased() || $last === null || ! $last->isFrom(MessageSenderType::MANAGER)) {
            return [];
        }

        $threshold = max(1, (int) $rule->config('silence_hours', self::DEFAULT_SILENCE_HOURS));
        $silenceHours = intdiv($dialog->secondsSinceLastMessage(), 3600);

        if ($silenceHours < $threshold) {
            return [];
        }

        return [
            new DetectedEventDTO(
                title: sprintf('Клиент перестал отвечать после сообщения менеджера №%d', $last->position),
                details: [
                    'last_message_position' => $last->position,
                    'silence_hours' => $silenceHours,
                    'threshold_hours' => $threshold,
                    'outcome' => $dialog->outcome->value,
                ],
                triggerMessageIds: [$last->id],
            ),
        ];
    }
}
