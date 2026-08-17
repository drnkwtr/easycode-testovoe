<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repositories\AbstractRepository;
use App\DTO\Rule\RuleDTO;
use App\Models\AnalysisRule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class AnalysisRuleRepository extends AbstractRepository
{
    public function query(): Builder
    {
        return AnalysisRule::query()->orderBy('sort_order')->orderBy('id');
    }

    public function toDto(Model $model): RuleDTO
    {
        return RuleDTO::fromModel($model);
    }

    public function index(): Collection
    {
        return $this->query()->get()->map([$this, 'toDto']);
    }

    public function enabled(): Collection
    {
        return $this->query()->where('is_enabled', true)->get()->map([$this, 'toDto']);
    }
}
