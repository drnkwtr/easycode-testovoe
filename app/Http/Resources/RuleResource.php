<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Core\Http\Resources\AbstractResource;
use App\Types\EventSeverityType;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'RuleResource',
    title: 'RuleResource',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'code', type: 'string', example: 'slow_response'),
        new OA\Property(property: 'name', type: 'string', example: 'Долгий ответ менеджера'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'handler', type: 'string', example: 'slow_response'),
        new OA\Property(property: 'severity', type: 'string', enum: EventSeverityType::ALL, example: 'medium'),
        new OA\Property(property: 'is_enabled', type: 'boolean', example: true),
        new OA\Property(property: 'config', type: 'object', example: ['threshold_minutes' => 30]),
        new OA\Property(property: 'sort_order', type: 'integer', example: 10),
    ],
    type: 'object',
)]
class RuleResource extends AbstractResource
{
}
