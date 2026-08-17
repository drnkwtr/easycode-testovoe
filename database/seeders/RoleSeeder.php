<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Repositories\RoleRepository;
use App\Types\RolesType;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function __construct(
        private readonly RoleRepository $repository,
    ) {
    }

    public function run(): void
    {
        foreach (RolesType::cases() as $role) {
            $this->repository->updateOrCreate(['name' => $role->value]);
        }
    }
}
