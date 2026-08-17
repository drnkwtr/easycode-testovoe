<?php

declare(strict_types=1);

namespace App\DTO\Dialog;

use App\Core\DTO\Models\AbstractModelDTO;
use App\Types\MessageSenderType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

final readonly class MessageDTO extends AbstractModelDTO
{
    public function __construct(
        public int $id,
        public int $dialogId,
        public int $position,
        public MessageSenderType $sender,
        public string $body,
        public Carbon $sentAt,
        public ?int $responseTimeSeconds,
    ) {
    }

    public static function fromModel(Model $model): self
    {
        return new self(
            id: $model->getAttribute('id'),
            dialogId: $model->getAttribute('dialog_id'),
            position: $model->getAttribute('position'),
            sender: $model->getAttribute('sender'),
            body: $model->getAttribute('body'),
            sentAt: $model->getAttribute('sent_at'),
            responseTimeSeconds: $model->getAttribute('response_time_seconds'),
        );
    }

    public function isFrom(MessageSenderType $sender): bool
    {
        return $this->sender === $sender;
    }

    public function map(): array
    {
        return [
            'id' => $this->id,
            'dialog_id' => $this->dialogId,
            'position' => $this->position,
            'sender' => $this->sender->value,
            'body' => $this->body,
            'sent_at' => $this->sentAt->toIso8601String(),
            'response_time_seconds' => $this->responseTimeSeconds,
        ];
    }
}
