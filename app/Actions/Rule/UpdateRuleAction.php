<?php

declare(strict_types=1);

namespace App\Actions\Rule;

use App\DTO\Rule\RuleDTO;
use App\DTO\Rule\UpdateRuleDTO;
use App\Repositories\AnalysisRuleRepository;
use App\Services\Rule\RuleService;

final readonly class UpdateRuleAction
{
    public function __construct(
        private AnalysisRuleRepository $repository,
        private RuleService $service,
    ) {
    }

    public function do(int $id, UpdateRuleDTO $dto): RuleDTO
    {
        if ($dto->config) {
            /** @var RuleDTO $rule */
            $rule = $this->repository->show($id);

            $dto = $dto->withConfig($this->service->normalizeConfig($rule->handler, $dto->config));
        }

        /** @var RuleDTO */
        return $this->repository->update($id, $dto);
    }
}
