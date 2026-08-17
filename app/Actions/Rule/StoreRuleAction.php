<?php

declare(strict_types=1);

namespace App\Actions\Rule;

use App\DTO\Rule\RuleDTO;
use App\DTO\Rule\StoreRuleDTO;
use App\Repositories\AnalysisRuleRepository;
use App\Services\Rule\RuleService;

final readonly class StoreRuleAction
{
    public function __construct(
        private AnalysisRuleRepository $repository,
        private RuleService $service,
    ) {
    }

    public function do(StoreRuleDTO $dto): RuleDTO
    {
        /** @var RuleDTO */
        return $this->repository->store(
            $dto->withConfig($this->service->normalizeConfig($dto->handler, $dto->config))
        );
    }
}
