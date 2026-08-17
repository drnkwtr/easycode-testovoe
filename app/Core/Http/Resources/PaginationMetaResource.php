<?php

declare(strict_types=1);

namespace App\Core\Http\Resources;

use App\Core\DTO\Pagination\PaginationDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PaginationMetaResource',
    title: 'PaginationMetaResource',
    properties: [
        new OA\Property(property: 'current_page', description: 'Текущая страница', type: 'integer', example: 1),
        new OA\Property(property: 'per_page', description: 'Записей на странице', type: 'integer', example: 10),
        new OA\Property(property: 'total_count', description: 'Всего записей', type: 'integer', example: 42),
        new OA\Property(property: 'page_count', description: 'Всего страниц', type: 'integer', example: 5),
    ],
    type: 'object',
)]
class PaginationMetaResource extends JsonResource
{
    public static $wrap = null;

    public function __construct(PaginationDTO $resource)
    {
        parent::__construct($resource);
    }

    public function toArray(Request $request): array
    {
        return [
            'current_page' => $this->resource->page,
            'per_page' => $this->resource->perPage,
            'total_count' => $this->resource->total,
            'page_count' => $this->resource->pageCount(),
        ];
    }
}
