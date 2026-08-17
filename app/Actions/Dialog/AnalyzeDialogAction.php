<?php

declare(strict_types=1);

namespace App\Actions\Dialog;

use App\Services\Analysis\DialogAnalyzer;
use Illuminate\Support\Collection;

final readonly class AnalyzeDialogAction
{
    public function __construct(
        private DialogAnalyzer $analyzer,
    ) {
    }

    public function do(int $dialogId): Collection
    {
        return $this->analyzer->analyze($dialogId);
    }
}
