<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use App\Core\Http\Requests\AbstractRequest;
use App\DTO\Auth\LoginDTO;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'LoginRequest',
    title: 'LoginRequest',
    required: ['email', 'password'],
    properties: [
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'admin@easycode.test'),
        new OA\Property(property: 'password', type: 'string', format: 'password', example: 'password'),
    ],
    type: 'object',
)]
class LoginRequest extends AbstractRequest
{
    public function rules(): array
    {
        return [
            'email' => 'required|string|email|max:255',
            'password' => 'required|string',
        ];
    }

    public function toDto(): LoginDTO
    {
        return LoginDTO::fromRequest($this);
    }
}
