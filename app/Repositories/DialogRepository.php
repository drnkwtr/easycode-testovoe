<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repositories\AbstractRepository;
use App\DTO\Dialog\DialogDTO;
use App\Models\Dialog;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class DialogRepository extends AbstractRepository
{
    public function query(bool $rawQuery = false): Builder
    {
        $query = Dialog::query();

        if ($rawQuery) {
            return $query;
        }

        return $query->visibleTo(Auth::user())->orderByDesc('last_message_at');
    }

    public function toDto(Model $model): DialogDTO
    {
        return DialogDTO::fromModel($model);
    }

    public function ids(): Collection
    {
        return $this->query(rawQuery: true)->orderBy('id')->pluck('id');
    }

    public function markAnalyzed(int $id, Carbon $analyzedAt): void
    {
        $this->query(rawQuery: true)->whereKey($id)->update(['analyzed_at' => $analyzedAt]);
    }
}
