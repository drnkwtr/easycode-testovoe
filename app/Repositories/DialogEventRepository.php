<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repositories\AbstractRepository;
use App\Core\Repositories\MappableInterface;
use App\DTO\Dialog\DialogEventDTO;
use App\DTO\Dialog\StoreDialogEventDTO;
use App\Models\DialogEvent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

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

    public function store(MappableInterface|array $dto): DialogEventDTO
    {
        return DB::transaction(function () use ($dto): DialogEventDTO {
            /** @var DialogEvent $event */
            $event = $this->query()->create($dto instanceof MappableInterface ? $dto->map() : $dto);

            if ($dto instanceof StoreDialogEventDTO && $dto->messageRoles !== []) {
                $event->messages()->sync($dto->messagesPivot());
            }

            return $this->toDto($event->load('messages'));
        });
    }

    public function replaceForDialog(int $dialogId, Collection $events): Collection
    {
        return DB::transaction(function () use ($dialogId, $events): Collection {
            $this->query()->where('dialog_id', $dialogId)->delete();

            return $events->map(fn (StoreDialogEventDTO $dto): DialogEventDTO => $this->store($dto))->values();
        });
    }
}
