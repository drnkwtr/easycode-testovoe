<?php

declare(strict_types=1);

namespace App\DTO\User;

use App\Core\DTO\Models\AbstractModelDTO;
use App\DTO\Role\RoleDTO;
use Illuminate\Database\Eloquent\Model;

final readonly class UserDTO extends AbstractModelDTO
{
    public function __construct(
        public int $id,
        public string $username,
        public string $email,
        public string $firstname,
        public string $lastname,
        public ?string $avatar,
        public int $roleId,
        public ?RoleDTO $role = null,
    ) {}

    public static function fromModel(Model $model): self
    {
        return new self(
            id: $model->getAttribute('id'),
            username: $model->getAttribute('username'),
            email: $model->getAttribute('email'),
            firstname: $model->getAttribute('firstname'),
            lastname: $model->getAttribute('lastname'),
            avatar: $model->getAttribute('avatar'),
            roleId: $model->getAttribute('role_id'),
            role: $model->relationLoaded('role')
                ? RoleDTO::fromModel($model->getRelation('role'))
                : null,
        );
    }

    public function map(): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'avatar' => $this->avatar,
            'role' => $this->role?->map(),
        ];
    }
}
