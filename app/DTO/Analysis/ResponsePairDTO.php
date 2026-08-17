<?php

declare(strict_types=1);

namespace App\DTO\Analysis;

use App\DTO\Dialog\MessageDTO;

final readonly class ResponsePairDTO
{
    public function __construct(
        public MessageDTO $question,
        public MessageDTO $response,
        public int $seconds,
    ) {
    }

    public function minutes(): int
    {
        return intdiv($this->seconds, 60);
    }
}
