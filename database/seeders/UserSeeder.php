<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;
use App\Types\RolesType;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    private const string PASSWORD = 'password';

    public function __construct(
        private readonly UserRepository $repository,
        private readonly RoleRepository $roles,
    ) {
    }

    public function run(): void
    {
        $admin = $this->roles->getByName(RolesType::ADMIN);
        $manager = $this->roles->getByName(RolesType::MANAGER);

        $users = [
            [
                'username' => 'admin',
                'email' => 'admin@easycode.test',
                'firstname' => 'Виктор',
                'lastname' => 'Королёв',
                'role_id' => $admin->id,
            ],
            [
                'username' => 'ivanov',
                'email' => 'ivanov@easycode.test',
                'firstname' => 'Иван',
                'lastname' => 'Иванов',
                'role_id' => $manager->id,
            ],
            [
                'username' => 'petrova',
                'email' => 'petrova@easycode.test',
                'firstname' => 'Мария',
                'lastname' => 'Петрова',
                'role_id' => $manager->id,
            ],
            [
                'username' => 'sidorov',
                'email' => 'sidorov@easycode.test',
                'firstname' => 'Сергей',
                'lastname' => 'Сидоров',
                'role_id' => $manager->id,
            ],
        ];

        foreach ($users as $user) {
            $this->repository->updateOrCreate(
                ['email' => $user['email']],
                [...$user, 'password' => self::PASSWORD],
            );
        }
    }
}
