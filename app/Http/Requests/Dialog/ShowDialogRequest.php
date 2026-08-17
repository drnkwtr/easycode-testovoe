<?php

declare(strict_types=1);

namespace App\Http\Requests\Dialog;

use App\Core\DTO\Request\IndexRequestDTO;
use App\Core\Http\Requests\AbstractRequest;
use App\Models\Dialog;
use App\Repositories\Queries\DialogQuery;
use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Validation\Rule;

class ShowDialogRequest extends AbstractRequest
{
    public function authorize(Gate $gate): bool
    {
        return $gate->allows('viewAny', Dialog::class);
    }

    public function rules(): array
    {
        return [
            'include' => 'sometimes|array',
            'include.*' => ['sometimes', 'string', Rule::in(DialogQuery::getRelations())],
        ];
    }

}
