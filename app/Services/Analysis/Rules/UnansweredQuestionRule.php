<?php

declare(strict_types=1);

namespace App\Services\Analysis\Rules;

use App\DTO\Analysis\DetectedEventDTO;
use App\DTO\Analysis\DialogContextDTO;
use App\DTO\Dialog\MessageDTO;
use App\DTO\Rule\RuleDTO;
use App\Services\Analysis\RuleAnalyzer;
use App\Types\MessageSenderType;

final readonly class UnansweredQuestionRule implements RuleAnalyzer
{
    private const array DEFAULT_MARKERS = ['?'];

    public static function handler(): string
    {
        return 'unanswered_question';
    }

    public static function configSchema(): array
    {
        return [
            [
                'key' => 'markers',
                'label' => 'Признаки вопроса',
                'type' => 'list',
                'default' => self::DEFAULT_MARKERS,
            ],
        ];
    }

    public static function defaultConfig(): array
    {
        return ['markers' => self::DEFAULT_MARKERS];
    }

    public function analyze(DialogContextDTO $dialog, RuleDTO $rule): array
    {
        $markers = array_filter(array_map(trim(...), (array) $rule->config('markers', self::DEFAULT_MARKERS)));

        if ($markers === []) {
            return [];
        }

        $lastManagerPosition = $dialog->from(MessageSenderType::MANAGER)->last()?->position;

        $questions = $dialog->from(MessageSenderType::CLIENT)
            ->filter(fn (MessageDTO $message) => $lastManagerPosition === null || $message->position > $lastManagerPosition)
            ->filter(fn (MessageDTO $message) => $this->looksLikeQuestion($message->body, $markers))
            ->values();

        if ($questions->isEmpty()) {
            return [];
        }

        $positions = $questions->map(fn (MessageDTO $message) => $message->position)->all();

        return [
            new DetectedEventDTO(
                title: sprintf(
                    'Вопрос клиента остался без ответа (%s)',
                    implode(', ', array_map(static fn (int $position) => "сообщение №{$position}", $positions)),
                ),
                details: [
                    'positions' => $positions,
                    'questions_count' => count($positions),
                    'question' => $questions->first()->body,
                ],
                triggerMessageIds: $questions->map(fn (MessageDTO $message) => $message->id)->all(),
            ),
        ];
    }

    private function looksLikeQuestion(string $body, array $markers): bool
    {
        return array_any($markers, fn ($marker) => mb_stripos($body, $marker) !== false);
    }
}
