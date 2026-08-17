<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repositories\AbstractRepository;
use App\DTO\Dialog\DialogDTO;
use App\Models\Dialog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class DialogRepository extends AbstractRepository
{
    public function query(): Builder
    {
        return Dialog::query();
    }

    public function toDto(Model $model): DialogDTO
    {
        return DialogDTO::fromModel($model);
    }

    public function queryFor(User $user): Builder
    {
        return $this->query()->when(
            $user->isManager(),
            fn (Builder $query) => $query->where('manager_id', $user->getKey()),
        );
    }

    public function indexFor(User $user): Collection
    {
        return $this->queryFor($user)
            ->with(['manager', 'client', 'events'])
            ->orderByDesc('last_message_at')
            ->get()
            ->map([$this, 'toDto']);
    }

    public function showFor(User $user, int $id): DialogDTO
    {
        return $this->toDto(
            $this->queryFor($user)
                ->with(['manager', 'client', 'messages', 'events.messages'])
                ->findOrFail($id)
        );
    }
}
