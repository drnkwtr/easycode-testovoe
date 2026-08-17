<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\DTO\Auth\LoginDTO;
use App\DTO\User\UserDTO;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

final readonly class LoginAction
{
    public function __construct(
        private UserRepository $repository,
    ) {
    }

    public function do(LoginDTO $dto): UserDTO
    {
        if (! Auth::attempt($dto->credentials())) {
            throw ValidationException::withMessages([
                'email' => 'Неверный e-mail или пароль.',
            ]);
        }

        Session::regenerate();

        /** @var User $user */
        $user = Auth::user();

        return $this->repository->toDto($user);
    }
}
