<?php

declare(strict_types=1);

namespace App\Http\Requests\Rule;

use App\Core\DTO\Request\IndexRequestDTO;
use App\Core\Http\Requests\AbstractRequest;
use App\Core\Rules\PerPageRule;
use App\Models\AnalysisRule;
use Illuminate\Contracts\Auth\Access\Gate;

class IndexRuleRequest extends AbstractRequest
{
    public function authorize(Gate $gate): bool
    {
        return $gate->allows('viewAny', AnalysisRule::class);
    }

    public function rules(): array
    {
        return [
            'page' => 'sometimes|integer|min:1',
            'perPage' => ['sometimes', 'integer', new PerPageRule()],
        ];
    }

}
