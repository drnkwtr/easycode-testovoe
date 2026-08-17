<?php

declare(strict_types=1);

namespace App\Core\Repositories\Queries;

use App\Core\DTO\Request\IndexRequestDTO;
use Illuminate\Database\Eloquent\Builder;

abstract class AbstractQuery implements QueryInterface
{
    public const array RELATIONS = [];

    public function __construct(
        protected readonly IndexRequestDTO $dto,
    ) {
    }

    public static function getRelations(): array
    {
        return static::RELATIONS;
    }

    public function applyRelations(Builder $query): Builder
    {
        foreach ($this->dto->relations as $relation) {
            if (in_array($relation, static::getRelations(), true)) {
                $query->with($relation);
            }
        }

        return $query;
    }

    public function getPaginationPage(): int
    {
        return max($this->dto->page, 1);
    }

    public function getPaginationPerPage(): int
    {
        return $this->dto->perPage;
    }
}
