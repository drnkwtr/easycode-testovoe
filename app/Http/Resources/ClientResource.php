<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Core\Http\Resources\AbstractResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ClientResource',
    title: 'ClientResource',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 3),
        new OA\Property(property: 'name', type: 'string', example: 'ООО «Ромашка»'),
        new OA\Property(property: 'phone', type: 'string', example: '+7 900 000-00-01', nullable: true),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'zakupki@romashka.test', nullable: true),
    ],
    type: 'object',
)]
class ClientResource extends AbstractResource
{
}
