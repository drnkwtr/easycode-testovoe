<?php

declare(strict_types=1);

namespace App\Core\DTO\Models;

trait HasPartialUpdate
{
    protected function filterByKeys(array $attributes, array $keys): array
    {
        return collect($attributes)
            ->filter(fn (mixed $value, string $key) => in_array($key, $keys, true))
            ->all();
    }
}
