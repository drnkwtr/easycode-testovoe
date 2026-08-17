<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repositories\AbstractRepository;
use App\DTO\Dialog\DialogEventDTO;
use App\Models\DialogEvent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DialogEventRepository extends AbstractRepository
{
    public function query(): Builder
    {
        return DialogEvent::query();
    }

    public function toDto(Model $model): DialogEventDTO
    {
        return DialogEventDTO::fromModel($model);
    }
}
