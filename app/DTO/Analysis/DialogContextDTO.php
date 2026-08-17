<?php

declare(strict_types=1);

namespace App\DTO\Analysis;

use App\DTO\Dialog\MessageDTO;
use App\Types\DialogOutcomeType;
use App\Types\MessageSenderType;
use Carbon\Carbon;
use Illuminate\Support\Collection;

final readonly class DialogContextDTO
{
    public function __construct(
        public int $dialogId,
        public DialogOutcomeType $outcome,
        public Carbon $analyzedAt,
        /** @var Collection<int, MessageDTO> */
        public Collection $messages,
        /** @var Collection<int, ResponsePairDTO> */
        public Collection $responsePairs,
    ) {
    }

    public function isPurchased(): bool
    {
        return $this->outcome === DialogOutcomeType::PURCHASED;
    }

    public function lastMessage(): ?MessageDTO
    {
        return $this->messages->last();
    }

    public function from(MessageSenderType $sender): Collection
    {
        return $this->messages->filter(fn (MessageDTO $message) => $message->isFrom($sender))->values();
    }

    public function secondsSinceLastMessage(): int
    {
        $last = $this->lastMessage();

        return (int)$last?->sentAt->diffInSeconds($this->analyzedAt);
    }
}
