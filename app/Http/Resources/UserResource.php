<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Core\Http\Resources\AbstractResource;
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
        new OA\Property(property: 'avatar', type: 'string', example: null, nullable: true),
        new OA\Property(
            property: 'role',
            properties: [
                new OA\Property(property: 'id', type: 'integer', example: 2),
                new OA\Property(property: 'name', type: 'string', example: 'manager', enum: ['admin', 'manager']),
            ],
            type: 'object',
            nullable: true,
        ),
    ],
    type: 'object',
)]
class UserResource extends AbstractResource {
}
