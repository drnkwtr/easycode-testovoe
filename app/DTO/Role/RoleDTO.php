<?php

declare(strict_types=1);

namespace App\DTO\Role;

use App\Core\DTO\Models\AbstractModelDTO;
use App\Types\RolesType;
use Illuminate\Database\Eloquent\Model;

final readonly class RoleDTO extends AbstractModelDTO
{
    public function __construct(
        public int $id,
        public string $name,
    ) {
    }

    public static function fromModel(Model $model): self
    {
        return new self(
            id: $model->getAttribute('id'),
            name: $model->getAttribute('name'),
        );
    }

    public function is(RolesType $role): bool
    {
        return $this->name === $role->value;
    }

    public function map(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
        ];
    }
}
