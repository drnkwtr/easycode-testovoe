<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Core\Http\Resources\AbstractResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'RuleHandlerResource',
    title: 'RuleHandlerResource',
    properties: [
        new OA\Property(property: 'handler', type: 'string', example: 'keyword_match'),
        new OA\Property(
            property: 'config_schema',
            description: 'Описание полей конфига: по нему UI строит форму правила',
            type: 'array',
            items: new OA\Items(
                properties: [
                    new OA\Property(property: 'key', type: 'string', example: 'keywords'),
                    new OA\Property(property: 'label', type: 'string', example: 'Ключевые слова'),
                    new OA\Property(property: 'type', type: 'string', enum: ['integer', 'list', 'select'], example: 'list'),
                    new OA\Property(property: 'min', type: 'integer', example: 1, nullable: true),
                    new OA\Property(property: 'options', type: 'array', items: new OA\Items(type: 'string'), nullable: true),
                    new OA\Property(property: 'default', example: []),
                ],
                type: 'object',
            ),
        ),
        new OA\Property(property: 'default_config', type: 'object', example: ['keywords' => [], 'sender' => 'client', 'min_hits' => 1]),
    ],
    type: 'object',
)]
class RuleHandlerResource extends AbstractResource
{
}
