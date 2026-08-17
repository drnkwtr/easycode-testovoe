<?php

declare(strict_types=1);

namespace App\DTO\Dialog;

use App\Core\DTO\Models\AbstractModelDTO;
use App\DTO\Client\ClientDTO;
use App\DTO\User\UserDTO;
use App\Types\DialogOutcomeType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

final readonly class DialogDTO extends AbstractModelDTO
{
    public function __construct(
        public int $id,
        public int $managerId,
        public int $clientId,
        public DialogOutcomeType $outcome,
        public Carbon $startedAt,
        public Carbon $lastMessageAt,
        public int $messagesCount,
        public ?Carbon $analyzedAt,
        public ?UserDTO $manager = null,
        public ?ClientDTO $client = null,
        public ?Collection $messages = null,
        public ?Collection $events = null,
    ) {
    }

    public static function fromModel(Model $model): self
    {
        return new self(
            id: $model->getAttribute('id'),
            managerId: $model->getAttribute('manager_id'),
            clientId: $model->getAttribute('client_id'),
            outcome: $model->getAttribute('outcome'),
            startedAt: $model->getAttribute('started_at'),
            lastMessageAt: $model->getAttribute('last_message_at'),
            messagesCount: $model->getAttribute('messages_count'),
            analyzedAt: $model->getAttribute('analyzed_at'),
            manager: $model->relationLoaded('manager')
                ? UserDTO::fromModel($model->getRelation('manager'))
                : null,
            client: $model->relationLoaded('client')
                ? ClientDTO::fromModel($model->getRelation('client'))
                : null,
            messages: $model->relationLoaded('messages')
                ? MessageDTO::fromCollection($model->getRelation('messages'))
                : null,
            events: $model->relationLoaded('events')
                ? DialogEventDTO::fromCollection($model->getRelation('events'))
                : null,
        );
    }

    public function map(): array
    {
        return [
            'id' => $this->id,
            'manager_id' => $this->managerId,
            'client_id' => $this->clientId,
            'outcome' => $this->outcome->value,
            'started_at' => $this->startedAt->toIso8601String(),
            'last_message_at' => $this->lastMessageAt->toIso8601String(),
            'messages_count' => $this->messagesCount,
            'analyzed_at' => $this->analyzedAt?->toIso8601String(),
            'manager' => $this->manager?->map(),
            'client' => $this->client?->map(),
            'messages' => $this->messages?->map(fn (MessageDTO $message) => $message->map())->all(),
            'events' => $this->events?->map(fn (DialogEventDTO $event) => $event->map())->all(),
        ];
    }
}
