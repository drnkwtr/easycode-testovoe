<?php

declare(strict_types=1);

namespace App\Core\Repositories;

use App\Core\DTO\Models\ModelDTOInterface;
use App\Core\DTO\Pagination\PaginatedListDTO;
use App\Core\DTO\Pagination\PaginationDTO;
use App\Core\DTO\Request\IndexRequestDTO;
use App\Core\Repositories\Queries\QueryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

abstract class AbstractRepository
{
    abstract public function query(): Builder;

    abstract public function toDto(Model $model): ModelDTOInterface;

    public function index(QueryInterface $query): PaginatedListDTO
    {
        $builder = $query->applyRelations($this->query());

        if ($query->getPaginationPerPage() === IndexRequestDTO::ALL_PER_PAGE) {
            $items = $builder->get();

            return new PaginatedListDTO(
                $items->map([$this, 'toDto']),
                new PaginationDTO(1, max($items->count(), 1), $items->count()),
            );
        }

        $paginator = $builder->paginate(
            $query->getPaginationPerPage(),
            page: $query->getPaginationPage(),
        );

        return new PaginatedListDTO(
            collect($paginator->items())->map([$this, 'toDto']),
            new PaginationDTO($paginator->currentPage(), $paginator->perPage(), $paginator->total()),
        );
    }

    public function show(int $id, ?QueryInterface $query = null): ModelDTOInterface
    {
        $builder = $this->query();

        if ($query) {
            $builder = $query->applyRelations($builder);
        }

        return $this->toDto($builder->findOrFail($id));
    }

    public function store(MappableInterface|array $dto): ModelDTOInterface
    {
        return $this->toDto(
            $this->query()->create(
                $dto instanceof MappableInterface ? $dto->map() : $dto
            )
        );
    }

    public function update(int $id, MappableInterface|array $dto): ModelDTOInterface
    {
        $model = $this->query()->findOrFail($id);
        $model->update($dto instanceof MappableInterface ? $dto->map() : $dto);

        return $this->toDto($model);
    }

    public function updateOrCreate(array $attributes, MappableInterface|array $dto = []): ModelDTOInterface
    {
        return $this->toDto(
            $this->query()->updateOrCreate(
                $attributes,
                $dto instanceof MappableInterface ? $dto->map() : $dto
            )
        );
    }

    public function destroy(int $id): void
    {
        $this->query()->findOrFail($id)->delete();
    }
}
