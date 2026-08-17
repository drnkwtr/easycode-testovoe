<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Repositories\ClientRepository;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function __construct(
        private readonly ClientRepository $repository,
    ) {
    }

    public function run(): void
    {
        $clients = [
            ['name' => 'ООО «Ромашка»', 'phone' => '+7 495 120-11-01', 'email' => 'zakupki@romashka.test'],
            ['name' => 'Сеть кофеен «Гранула»', 'phone' => '+7 812 330-77-14', 'email' => 'office@granula.test'],
            ['name' => 'ИП Кузнецов А. В.', 'phone' => '+7 903 415-88-20', 'email' => 'kuznetsov@mail.test'],
            ['name' => 'ООО «Стройдвор»', 'phone' => '+7 351 260-04-70', 'email' => 'snab@stroydvor.test'],
            ['name' => 'Клиника «Медлайн»', 'phone' => '+7 843 214-56-90', 'email' => 'info@medline.test'],
            ['name' => 'Логистика «ТрансВей»', 'phone' => '+7 383 377-12-45', 'email' => 'logist@transway.test'],
            ['name' => 'Студия «Пиксель»', 'phone' => '+7 921 550-30-08', 'email' => 'hello@pixel.test'],
            ['name' => 'ООО «Агроторг-Юг»', 'phone' => '+7 861 202-99-31', 'email' => 'zakaz@agrotorg.test'],
        ];

        foreach ($clients as $client) {
            $this->repository->updateOrCreate(['name' => $client['name']], $client);
        }
    }
}
