<?php

declare(strict_types=1);

namespace App\Core\Http\Requests;

use App\Core\DTO\Request\IndexRequestDTO;
use Illuminate\Foundation\Http\FormRequest;

abstract class AbstractRequest extends FormRequest implements RequestInterface
{
    public function toDto(): RequestDTOInterface
    {
        return IndexRequestDTO::fromRequest($this);
    }
}
