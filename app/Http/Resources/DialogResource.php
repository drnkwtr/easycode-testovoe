<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Core\Http\Resources\AbstractResource;
use App\DTO\Dialog\DialogDTO;
use App\Types\DialogOutcomeType;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DialogResource',
    title: 'DialogResource',
    description: 'Связи (manager, client, messages, events) приходят только если запрошены через include[]',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 4),
        new OA\Property(property: 'manager_id', type: 'integer', example: 2),
        new OA\Property(property: 'client_id', type: 'integer', example: 3),
        new OA\Property(property: 'outcome', type: 'string', example: 'not_purchased', enum: DialogOutcomeType::ALL),
        new OA\Property(property: 'started_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'last_message_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'messages_count', type: 'integer', example: 14),
        new OA\Property(property: 'analyzed_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'manager', ref: '#/components/schemas/UserResource'),
        new OA\Property(property: 'client', ref: '#/components/schemas/ClientResource'),
        new OA\Property(
            property: 'messages',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/MessageResource'),
        ),
        new OA\Property(
            property: 'events',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/DialogEventResource'),
        ),
    ],
    type: 'object',
)]
class DialogResource extends AbstractResource
{
    public function toArray(Request $request): array
    {
        /** @var DialogDTO $dto */
        $dto = $this->resource;

        $data = $dto->map();

        if ($dto->manager) {
            $data['manager'] = new UserResource($dto->manager);
        }

        if ($dto->client) {
            $data['client'] = new ClientResource($dto->client);
        }

        if ($dto->messages) {
            $data['messages'] = MessageResource::collection($dto->messages);
        }

        if ($dto->events) {
            $data['events'] = DialogEventResource::collection($dto->events);
        }

        return $data;
    }
}
