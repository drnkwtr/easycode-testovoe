<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repositories\AbstractRepository;
use App\DTO\Dialog\MessageDTO;
use App\Models\Message;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MessageRepository extends AbstractRepository
{
    public function query(): Builder
    {
        return Message::query();
    }

    public function toDto(Model $model): MessageDTO
    {
        return MessageDTO::fromModel($model);
    }
}
