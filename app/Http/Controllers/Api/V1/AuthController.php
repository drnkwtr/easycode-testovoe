<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\Auth\LoginAction;
use App\Core\Http\Controllers\ApiController;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use OpenApi\Attributes as OA;

class AuthController extends ApiController
{
    public function __construct(
        private readonly LoginAction $loginAction,
        private readonly UserRepository $repository,
    ) {
    }

    #[OA\Post(
        path: '/v1/auth/login',
        summary: 'Вход в систему',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/LoginRequest')),
        tags: ['Авторизация'],
        responses: [
            new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(ref: '#/components/schemas/UserResource')),
            new OA\Response(response: 422, description: 'Неверные учётные данные или ошибка валидации'),
        ],
    )]
    public function login(LoginRequest $request): UserResource
    {
        return new UserResource(
            $this->loginAction->do($request->toDto())
        );
    }

    #[OA\Post(
        path: '/v1/auth/logout',
        summary: 'Выход из системы',
        tags: ['Авторизация'],
        responses: [
            new OA\Response(response: 204, description: 'Сессия завершена'),
            new OA\Response(response: 401, description: 'Не аутентифицирован'),
        ],
    )]
    public function logout(Request $request): Response
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->noContent();
    }

    #[OA\Get(
        path: '/v1/auth/me',
        summary: 'Текущий пользователь',
        tags: ['Авторизация'],
        responses: [
            new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(ref: '#/components/schemas/UserResource')),
            new OA\Response(response: 401, description: 'Не аутентифицирован'),
        ],
    )]
    public function me(Request $request): UserResource
    {
        /** @var User $user */
        $user = $request->user();

        return new UserResource($this->repository->toDto($user));
    }
}
