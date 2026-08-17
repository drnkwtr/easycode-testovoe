<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Core\Http\Resources\AbstractCollectionResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'RuleCollectionResource',
    title: 'RuleCollectionResource',
    properties: [
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/RuleResource')),
        new OA\Property(property: 'meta', ref: '#/components/schemas/PaginationMetaResource'),
    ],
    type: 'object',
)]
class RuleCollectionResource extends AbstractCollectionResource
{
    protected function itemResource(): string
    {
        return RuleResource::class;
    }
}
