<?php

declare(strict_types=1);

namespace App\Core\DTO\Pagination;

use Illuminate\Support\Collection;

final readonly class PaginatedListDTO
{
    public function __construct(
        public Collection $collection,
        public PaginationDTO $pagination,
    ) {
    }
}
