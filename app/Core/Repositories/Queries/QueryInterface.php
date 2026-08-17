<?php

declare(strict_types=1);

namespace App\Core\Repositories\Queries;

use Illuminate\Database\Eloquent\Builder;

interface QueryInterface
{
    public function applyRelations(Builder $query): Builder;

    public function getPaginationPage(): int;

    public function getPaginationPerPage(): int;
}
