<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Core\Http\Resources\AbstractResource;
use App\DTO\User\UserDTO;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'UserResource',
    title: 'UserResource',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'username', type: 'string', example: 'ivanov'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'ivanov@easycode.test'),
        new OA\Property(property: 'firstname', type: 'string', example: 'Иван'),
        new OA\Property(property: 'lastname', type: 'string', example: 'Иванов'),
        new OA\Property(property: 'role', ref: '#/components/schemas/RoleResource'),
    ],
    type: 'object',
)]
class UserResource extends AbstractResource
{
    public function toArray(Request $request): array
    {
        /** @var UserDTO $dto */
        $dto = $this->resource;

        $data = $dto->map();

        if ($dto->role) {
            $data['role'] = new RoleResource($dto->role);
        }

        return $data;
    }
}
