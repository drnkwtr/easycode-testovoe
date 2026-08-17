<?php

declare(strict_types=1);

namespace App\Core\DTO\Pagination;

final readonly class PaginationDTO
{
    public function __construct(
        public int $page,
        public int $perPage,
        public int $total,
    ) {
    }

    public function pageCount(): int
    {
        return (int) ceil($this->total / max($this->perPage, 1));
    }
}
