<?php

declare(strict_types=1);

namespace App\Services\Analysis;

use App\Core\DTO\Request\IndexRequestDTO;
use App\DTO\Analysis\DetectedEventDTO;
use App\DTO\Analysis\DialogContextDTO;
use App\DTO\Dialog\DialogDTO;
use App\DTO\Rule\RuleDTO;
use App\Repositories\AnalysisRuleRepository;
use App\Repositories\DialogEventRepository;
use App\Repositories\DialogRepository;
use App\Repositories\Queries\DialogQuery;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Throwable;

final readonly class DialogAnalyzer
{
    public function __construct(
        private DialogRepository $dialogs,
        private AnalysisRuleRepository $rules,
        private DialogEventRepository $events,
        private DialogContextFactory $contexts,
        private RuleRegistry $registry,
    ) {
    }

    public function analyze(int $dialogId): Collection
    {
        /** @var DialogDTO $dialog */
        $dialog = $this->dialogs->show($dialogId, new DialogQuery(new IndexRequestDTO(relations: ['messages'])));

        $context = $this->contexts->make($dialog);

        $drafts = $this->rules->enabled()
            ->flatMap(fn (RuleDTO $rule) => $this->apply($rule, $context));

        $events = $this->events->replaceForDialog($dialogId, $drafts);

        $this->dialogs->markAnalyzed($dialogId, $context->analyzedAt);

        return $events;
    }

    private function apply(RuleDTO $rule, DialogContextDTO $context): array
    {
        if (! $this->registry->has($rule->handler)) {
            Log::warning('Правило ссылается на неизвестный обработчик', [
                'rule_code' => $rule->code,
                'handler' => $rule->handler,
            ]);

            return [];
        }

        try {
            $detected = $this->registry->resolve($rule->handler)->analyze($context, $rule);
        } catch (Throwable $exception) {
            Log::error('Правило упало во время анализа диалога', [
                'rule_code' => $rule->code,
                'dialog_id' => $context->dialogId,
                'exception' => $exception,
            ]);

            return [];
        }

        return array_map(
            static fn (DetectedEventDTO $event) => $event->toStoreDto($context->dialogId, $rule, $context->analyzedAt),
            $detected,
        );
    }
}
