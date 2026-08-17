<?php

declare(strict_types=1);

namespace App\Services\Analysis;

use App\DTO\Analysis\DialogContextDTO;
use App\DTO\Analysis\ResponsePairDTO;
use App\DTO\Dialog\DialogDTO;
use App\Types\MessageSenderType;
use Carbon\Carbon;
use Illuminate\Support\Collection;

final readonly class DialogContextFactory
{
    public function make(DialogDTO $dialog, ?Carbon $analyzedAt = null): DialogContextDTO
    {
        $messages = ($dialog->messages ?? collect())->values();

        return new DialogContextDTO(
            dialogId: $dialog->id,
            outcome: $dialog->outcome,
            analyzedAt: $analyzedAt ?? Carbon::now(),
            messages: $messages,
            responsePairs: $this->responsePairs($messages),
        );
    }

    private function responsePairs(Collection $messages): Collection
    {
        $pairs = collect();
        $awaiting = null;

        foreach ($messages as $message) {
            if ($message->isFrom(MessageSenderType::SYSTEM)) {
                continue;
            }

            if ($message->isFrom(MessageSenderType::CLIENT)) {
                $awaiting ??= $message;

                continue;
            }

            if ($awaiting === null) {
                continue;
            }

            $pairs->push(new ResponsePairDTO(
                question: $awaiting,
                response: $message,
                seconds: (int) $awaiting->sentAt->diffInSeconds($message->sentAt),
            ));

            $awaiting = null;
        }

        return $pairs;
    }
}
