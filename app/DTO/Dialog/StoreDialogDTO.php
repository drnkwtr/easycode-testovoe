<?php

declare(strict_types=1);

namespace App\DTO\Dialog;

use App\Core\Repositories\MappableInterface;
use App\Types\DialogOutcomeType;
use Carbon\Carbon;

final readonly class StoreDialogDTO implements MappableInterface
{
    public function __construct(
        public int $managerId,
        public int $clientId,
        public DialogOutcomeType $outcome,
        public Carbon $startedAt,
        public Carbon $lastMessageAt,
        public int $messagesCount = 0,
        public ?Carbon $analyzedAt = null,
    ) {
    }

    public function map(): array
    {
        return [
            'manager_id' => $this->managerId,
            'client_id' => $this->clientId,
            'outcome' => $this->outcome->value,
            'started_at' => $this->startedAt,
            'last_message_at' => $this->lastMessageAt,
            'messages_count' => $this->messagesCount,
            'analyzed_at' => $this->analyzedAt,
        ];
    }
}
