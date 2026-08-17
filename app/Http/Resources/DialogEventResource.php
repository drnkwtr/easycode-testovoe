<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Core\Http\Resources\AbstractResource;
use App\Types\EventSeverityType;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DialogEventResource',
    title: 'DialogEventResource',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 7),
        new OA\Property(property: 'dialog_id', type: 'integer', example: 4),
        new OA\Property(
            property: 'analysis_rule_id',
            description: 'null, если правило удалили после анализа',
            type: 'integer',
            example: 2,
            nullable: true,
        ),
        new OA\Property(property: 'rule_code', description: 'Снимок кода правила', type: 'string', example: 'client_ghosting'),
        new OA\Property(property: 'type', type: 'string', example: 'client_ghosting'),
        new OA\Property(property: 'severity', type: 'string', enum: EventSeverityType::ALL, example: 'high'),
        new OA\Property(property: 'title', type: 'string', example: 'Клиент перестал отвечать после сообщения менеджера №14'),
        new OA\Property(
            property: 'details',
            description: 'Измеренные величины, на которых построен вывод',
            type: 'object',
            example: ['silence_hours' => 52, 'threshold_hours' => 24, 'last_message_position' => 14],
        ),
        new OA\Property(property: 'detected_at', type: 'string', format: 'date-time'),
        new OA\Property(
            property: 'message_ids',
            description: 'Сообщения-доказательства',
            type: 'array',
            items: new OA\Items(type: 'integer'),
            example: [14],
        ),
    ],
    type: 'object',
)]
class DialogEventResource extends AbstractResource
{
}
