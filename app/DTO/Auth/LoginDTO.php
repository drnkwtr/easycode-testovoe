<?php

declare(strict_types=1);

namespace App\DTO\Auth;

use App\Core\Http\Requests\RequestDTOInterface;
use Illuminate\Http\Request;

final readonly class LoginDTO implements RequestDTOInterface
{
    public function __construct(
        public string $email,
        public string $password,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        return new self(
            email: $request->input('email'),
            password: $request->input('password'),
        );
    }

    public function credentials(): array
    {
        return [
            'email' => $this->email,
            'password' => $this->password,
        ];
    }
}
