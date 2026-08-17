<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedUsers();
    }

    public function test_login_authenticates_user_and_returns_profile(): void
    {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'ivanov@easycode.test',
            'password' => 'password',
        ])
            ->assertOk()
            ->assertJsonPath('email', 'ivanov@easycode.test')
            ->assertJsonPath('role.name', 'manager')
            ->assertJsonMissingPath('password');

        $this->assertAuthenticated();
    }

    public function test_login_with_wrong_password_fails_validation(): void
    {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'ivanov@easycode.test',
            'password' => 'wrong-password',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->assertGuest();
    }

    public function test_guest_gets_401_on_protected_route(): void
    {
        $this->getJson('/api/v1/auth/me')->assertUnauthorized();
    }

    public function test_me_returns_authenticated_user(): void
    {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'admin@easycode.test',
            'password' => 'password',
        ])->assertOk();

        $this->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('username', 'admin')
            ->assertJsonPath('role.name', 'admin');
    }

    public function test_logout_ends_session(): void
    {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'admin@easycode.test',
            'password' => 'password',
        ])->assertOk();

        $this->postJson('/api/v1/auth/logout')->assertNoContent();

        $this->assertGuest();
        $this->getJson('/api/v1/auth/me')->assertUnauthorized();
    }
}
