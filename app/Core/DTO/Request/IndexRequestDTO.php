<?php

declare(strict_types=1);

namespace App\Core\DTO\Request;

use App\Core\Http\Requests\RequestDTOInterface;
use Illuminate\Http\Request;

readonly class IndexRequestDTO implements RequestDTOInterface
{
    public const int ALL_PER_PAGE = -1;

    private const int DEFAULT_PER_PAGE = 10;

    public function __construct(
        public array $relations = [],
        public int $page = 1,
        public int $perPage = self::DEFAULT_PER_PAGE,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        return new self(
            relations: $request->input('include', []),
            page: $request->integer('page', 1),
            perPage: $request->integer('perPage', self::DEFAULT_PER_PAGE),
        );
    }
}
