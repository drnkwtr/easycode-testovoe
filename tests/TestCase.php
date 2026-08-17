<?php

declare(strict_types=1);

namespace Tests;

use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function seedUsers(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);
    }
}
