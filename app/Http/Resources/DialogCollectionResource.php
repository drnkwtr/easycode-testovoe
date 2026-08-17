<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Core\Http\Resources\AbstractCollectionResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DialogCollectionResource',
    title: 'DialogCollectionResource',
    properties: [
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/DialogResource')),
        new OA\Property(property: 'meta', ref: '#/components/schemas/PaginationMetaResource'),
    ],
    type: 'object',
)]
class DialogCollectionResource extends AbstractCollectionResource
{
    protected function itemResource(): string
    {
        return DialogResource::class;
    }
}
