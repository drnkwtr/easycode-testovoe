<?php

declare(strict_types=1);

namespace App\Http\Requests\Dialog;

use App\Core\Http\Requests\AbstractRequest;
use App\Models\Dialog;
use Illuminate\Contracts\Auth\Access\Gate;

class AnalyzeDialogRequest extends AbstractRequest
{
    public function authorize(Gate $gate): bool
    {
        return $gate->allows('analyze', Dialog::class);
    }
}
