<?php

declare(strict_types=1);

namespace App\Services\Analysis\Rules;

use App\DTO\Analysis\DetectedEventDTO;
use App\DTO\Analysis\DialogContextDTO;
use App\DTO\Dialog\MessageDTO;
use App\DTO\Rule\RuleDTO;
use App\Services\Analysis\RuleAnalyzer;
use App\Types\MessageSenderType;

final readonly class NoNextStepRule implements RuleAnalyzer
{
    private const array DEFAULT_PHRASES = [
        'счет', 'счёт', 'договор', 'встреч', 'созвон', 'звонок', 'презентац', 'демо',
        'оформ', 'отправлю', 'пришлю', 'заявк', 'бронир', 'предоплат', 'коммерческое предложение',
    ];

    public static function handler(): string
    {
        return 'no_next_step';
    }

    public static function configSchema(): array
    {
        return [
            [
                'key' => 'phrases',
                'label' => 'Формулировки следующего шага',
                'type' => 'list',
                'default' => self::DEFAULT_PHRASES,
            ],
        ];
    }

    public static function defaultConfig(): array
    {
        return ['phrases' => self::DEFAULT_PHRASES];
    }

    public function analyze(DialogContextDTO $dialog, RuleDTO $rule): array
    {
        if ($dialog->isPurchased()) {
            return [];
        }

        $phrases = array_filter(array_map(trim(...), (array) $rule->config('phrases', self::DEFAULT_PHRASES)));
        $messages = $dialog->from(MessageSenderType::MANAGER);

        if ($phrases === [] || $messages->isEmpty()) {
            return [];
        }

        foreach ($messages as $message) {
            if (array_any($phrases, fn ($phrase) => mb_stripos($message->body, $phrase) !== false)) {
                return [];
            }
        }

        /** @var MessageDTO $last */
        $last = $messages->last();

        return [
            new DetectedEventDTO(
                title: 'Менеджер ни разу не предложил следующий шаг',
                details: [
                    'manager_messages_count' => $messages->count(),
                    'last_manager_message_position' => $last->position,
                    'outcome' => $dialog->outcome->value,
                ],
                contextMessageIds: [$last->id],
            ),
        ];
    }
}
