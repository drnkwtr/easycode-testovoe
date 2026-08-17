<?php

declare(strict_types=1);

namespace App\Core\Http\Resources;

use App\Core\DTO\Pagination\PaginatedListDTO;
use App\Core\Repositories\MappableInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

abstract class AbstractCollectionResource extends JsonResource
{
    public static $wrap = null;

    public function __construct(PaginatedListDTO $resource)
    {
        parent::__construct($resource);
    }

    abstract protected function itemResource(): string;

    public function toArray(Request $request): array
    {
        $item = $this->itemResource();

        return [
            'data' => $this->resource->collection->map(
                fn (MappableInterface $dto) => new $item($dto)
            ),
            'meta' => new PaginationMetaResource($this->resource->pagination),
        ];
    }
}
