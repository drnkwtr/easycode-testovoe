<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repositories\AbstractRepository;
use App\DTO\Role\RoleDTO;
use App\Models\Role;
use App\Types\RolesType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RoleRepository extends AbstractRepository
{
    public function query(): Builder
    {
        return Role::query();
    }

    public function toDto(Model $model): RoleDTO
    {
        return RoleDTO::fromModel($model);
    }

    public function getByName(RolesType $role): RoleDTO
    {
        return $this->toDto(
            $this->query()->where('name', $role->value)->firstOrFail()
        );
    }
}
