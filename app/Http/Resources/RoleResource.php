<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Core\Http\Resources\AbstractResource;
use App\Types\RolesType;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'RoleResource',
    title: 'RoleResource',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 2),
        new OA\Property(property: 'name', type: 'string', enum: RolesType::ALL, example: 'manager'),
    ],
    type: 'object',
)]
class RoleResource extends AbstractResource
{
}
