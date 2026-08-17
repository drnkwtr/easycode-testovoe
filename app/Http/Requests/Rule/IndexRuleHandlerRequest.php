<?php

declare(strict_types=1);

namespace App\Http\Requests\Rule;

use App\Core\Http\Requests\AbstractRequest;
use App\Models\AnalysisRule;
use Illuminate\Contracts\Auth\Access\Gate;

class IndexRuleHandlerRequest extends AbstractRequest
{
    public function authorize(Gate $gate): bool
    {
        return $gate->allows('viewAny', AnalysisRule::class);
    }
}
