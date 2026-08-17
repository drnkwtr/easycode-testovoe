<?php

declare(strict_types=1);

namespace App\Services\Analysis\Rules;

use App\DTO\Analysis\DetectedEventDTO;
use App\DTO\Analysis\DialogContextDTO;
use App\DTO\Analysis\ResponsePairDTO;
use App\DTO\Rule\RuleDTO;
use App\Services\Analysis\RuleAnalyzer;

final readonly class SlowResponseRule implements RuleAnalyzer
{
    private const int DEFAULT_THRESHOLD_MINUTES = 30;

    public static function handler(): string
    {
        return 'slow_response';
    }

    public static function configSchema(): array
    {
        return [
            [
                'key' => 'threshold_minutes',
                'label' => 'Порог ответа, минут',
                'type' => 'integer',
                'min' => 1,
                'default' => self::DEFAULT_THRESHOLD_MINUTES,
            ],
        ];
    }

    public static function defaultConfig(): array
    {
        return ['threshold_minutes' => self::DEFAULT_THRESHOLD_MINUTES];
    }

    public function analyze(DialogContextDTO $dialog, RuleDTO $rule): array
    {
        $threshold = max(1, (int) $rule->config('threshold_minutes', self::DEFAULT_THRESHOLD_MINUTES));

        return $dialog->responsePairs
            ->filter(fn (ResponsePairDTO $pair) => $pair->minutes() > $threshold)
            ->map(fn (ResponsePairDTO $pair) => new DetectedEventDTO(
                title: sprintf(
                    'Время ответа менеджера составило %d мин. (сообщение №%d)',
                    $pair->minutes(),
                    $pair->response->position,
                ),
                details: [
                    'response_minutes' => $pair->minutes(),
                    'threshold_minutes' => $threshold,
                    'client_message_position' => $pair->question->position,
                    'manager_message_position' => $pair->response->position,
                ],
                triggerMessageIds: [$pair->response->id],
                contextMessageIds: [$pair->question->id],
            ))
            ->values()
            ->all();
    }
}
