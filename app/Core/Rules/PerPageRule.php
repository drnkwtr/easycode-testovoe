<?php

declare(strict_types=1);

namespace App\Core\Rules;

use App\Core\DTO\Request\IndexRequestDTO;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

readonly class PerPageRule implements ValidationRule
{
    private const int MAX_PER_PAGE = 100;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = (int) $value;

        if ($value === IndexRequestDTO::ALL_PER_PAGE) {
            return;
        }

        if ($value < 1 || $value > self::MAX_PER_PAGE) {
            $fail(sprintf('Поле :attribute должно быть -1 (все записи) или числом от 1 до %d.', self::MAX_PER_PAGE));
        }
    }
}
