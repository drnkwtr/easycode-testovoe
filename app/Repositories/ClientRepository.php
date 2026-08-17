<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repositories\AbstractRepository;
use App\DTO\Client\ClientDTO;
use App\Models\Client;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ClientRepository extends AbstractRepository
{
    public function query(): Builder
    {
        return Client::query();
    }

    public function toDto(Model $model): ClientDTO
    {
        return ClientDTO::fromModel($model);
    }

    public function getByName(string $name): ClientDTO
    {
        return $this->toDto(
            $this->query()->where('name', $name)->firstOrFail()
        );
    }
}
