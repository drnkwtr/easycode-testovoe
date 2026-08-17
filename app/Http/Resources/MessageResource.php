<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Core\Http\Resources\AbstractResource;
use App\Types\MessageSenderType;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'MessageResource',
    title: 'MessageResource',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 14),
        new OA\Property(property: 'dialog_id', type: 'integer', example: 4),
        new OA\Property(property: 'position', description: 'Номер сообщения в диалоге', type: 'integer', example: 3),
        new OA\Property(property: 'sender', type: 'string', enum: MessageSenderType::ALL, example: 'client'),
        new OA\Property(property: 'body', type: 'string', example: 'Добрый день! Сколько будет стоить партия из 200 штук?'),
        new OA\Property(property: 'sent_at', type: 'string', format: 'date-time'),
        new OA\Property(
            property: 'response_time_seconds',
            description: 'Сколько секунд прошло с предыдущего сообщения собеседника',
            type: 'integer',
            example: 2820,
            nullable: true,
        ),
    ],
    type: 'object',
)]
class MessageResource extends AbstractResource
{
}
