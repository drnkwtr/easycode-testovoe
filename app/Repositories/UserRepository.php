<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repositories\AbstractRepository;
use App\DTO\User\UserDTO;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class UserRepository extends AbstractRepository
{
    public function query(): Builder
    {
        return User::query();
    }

    public function toDto(Model $model): UserDTO
    {
        return UserDTO::fromModel($model);
    }

    public function getByEmail(string $email): UserDTO
    {
        return $this->toDto(
            $this->query()->where('email', $email)->firstOrFail()
        );
    }
}
