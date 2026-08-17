<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Actions\Dialog\AnalyzeDialogAction;
use App\DTO\Dialog\DialogDTO;
use App\Repositories\ClientRepository;
use App\Repositories\DialogRepository;
use App\Repositories\MessageRepository;
use App\Repositories\UserRepository;
use App\Types\DialogOutcomeType;
use App\Types\MessageSenderType;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DialogSeeder extends Seeder
{
    public function __construct(
        private readonly DialogRepository $dialogs,
        private readonly MessageRepository $messages,
        private readonly UserRepository $users,
        private readonly ClientRepository $clients,
        private readonly AnalyzeDialogAction $analyze,
    ) {
    }

    public function run(): void
    {
        if ($this->dialogs->ids()->isNotEmpty()) {
            $this->command?->warn('Диалоги уже есть, сидер пропущен. Полный пересев: php artisan migrate:fresh --seed');

            return;
        }

        foreach ($this->scenarios() as $scenario) {
            $this->analyze->do($this->create($scenario)->id);
        }
    }

    private function create(array $scenario): DialogDTO
    {
        $startedAt = $scenario['started_at'];
        $messages = $scenario['messages'];

        /** @var DialogDTO $dialog */
        $dialog = $this->dialogs->store([
            'manager_id' => $this->users->getByEmail($scenario['manager'])->id,
            'client_id' => $this->clients->getByName($scenario['client'])->id,
            'outcome' => $scenario['outcome'],
            'started_at' => $startedAt,
            'last_message_at' => $startedAt->copy()->addMinutes($messages[count($messages) - 1][1]),
            'messages_count' => count($messages),
        ]);

        $awaiting = null;

        foreach ($messages as $index => [$sender, $offset, $body]) {
            $sentAt = $startedAt->copy()->addMinutes($offset);
            $responseTime = null;

            if ($sender === MessageSenderType::CLIENT) {
                $awaiting ??= $sentAt;
            } elseif ($awaiting !== null) {
                $responseTime = (int) $awaiting->diffInSeconds($sentAt);
                $awaiting = null;
            }

            $this->messages->store([
                'dialog_id' => $dialog->id,
                'position' => $index + 1,
                'sender' => $sender,
                'body' => $body,
                'sent_at' => $sentAt,
                'response_time_seconds' => $responseTime,
            ]);
        }

        return $dialog;
    }

    private function scenarios(): array
    {
        return [
            [
                'manager' => 'ivanov@easycode.test',
                'client' => 'ООО «Ромашка»',
                'outcome' => DialogOutcomeType::PURCHASED,
                'started_at' => $this->start(9, 9, 40),
                'messages' => [
                    $this->client(0, 'Здравствуйте! Интересует партия упаковки 5 000 штук. Можете сориентировать по цене?'),
                    $this->manager(6, 'Добрый день, Анна! По 5 000 штук цена 14,2 ₽ за единицу, срок изготовления — 7 рабочих дней.'),
                    $this->client(14, 'А если возьмём 10 000?'),
                    $this->manager(19, 'При 10 000 будет 12,8 ₽. Могу подготовить коммерческое предложение сегодня.'),
                    $this->client(31, 'Давайте.'),
                    $this->manager(38, 'Отправил на почту. Если всё устраивает — выставлю счёт.'),
                    $this->client(96, 'Всё подходит, выставляйте счёт.'),
                    $this->manager(104, 'Счёт во вложении. После оплаты запускаем производство.'),
                    $this->client(190, 'Оплатили сегодня утром.'),
                ],
            ],

            [
                'manager' => 'petrova@easycode.test',
                'client' => 'Сеть кофеен «Гранула»',
                'outcome' => DialogOutcomeType::PURCHASED,
                'started_at' => $this->start(7, 11, 5),
                'messages' => [
                    $this->client(0, 'Добрый день! Нужны стаканы 300 мл с нашим логотипом. Какой минимальный тираж?'),
                    $this->manager(47, 'Здравствуйте! Прошу прощения за задержку. Минимальный тираж — 2 000 штук.'),
                    $this->client(55, 'Хорошо, посчитайте на 3 000.'),
                    $this->manager(62, '3 000 штук — 47 700 ₽ с печатью в два цвета. Готов выставить счёт.'),
                    $this->client(70, 'Выставляйте.'),
                    $this->manager(76, 'Счёт отправил на office@granula.test.'),
                    $this->client(300, 'Оплатили, спасибо!'),
                ],
            ],

            [
                'manager' => 'ivanov@easycode.test',
                'client' => 'ИП Кузнецов А. В.',
                'outcome' => DialogOutcomeType::NOT_PURCHASED,
                'started_at' => $this->start(6, 15, 20),
                'messages' => [
                    $this->client(0, 'Здравствуйте, сколько будет стоить комплект оборудования?'),
                    $this->manager(4, 'Добрый день! Полный комплект — 268 000 ₽ с установкой и годовой гарантией.'),
                    $this->client(12, 'Честно говоря, дорого. У конкурентов дешевле процентов на пятнадцать.'),
                    $this->manager(18, 'Понимаю. В нашу цену входит выезд инженера и обслуживание в первый год — у коллег это обычно отдельной строкой. Могу отправить сравнительный расчёт и договор на согласование.'),
                    $this->client(26, 'Пришлите, я подумаю.'),
                    $this->manager(30, 'Отправил. Буду на связи, наберу в четверг.'),
                    $this->client(40, 'Хорошо.'),
                ],
            ],

            [
                'manager' => 'sidorov@easycode.test',
                'client' => 'ООО «Стройдвор»',
                'outcome' => DialogOutcomeType::NOT_PURCHASED,
                'started_at' => $this->start(12, 10, 0),
                'messages' => [
                    $this->client(0, 'Здравствуйте! Нужен расчёт на металлочерепицу, объект в Челябинске.'),
                    $this->manager(7, 'Добрый день! Площадь кровли известна?'),
                    $this->client(15, 'Да, 340 м².'),
                    $this->manager(22, 'Понял, считаю. К вечеру пришлю смету.'),
                    $this->client(300, 'Смета пришла, спасибо. Сроки поставки какие?'),
                    $this->manager(315, 'От 10 рабочих дней с момента оплаты.'),
                    $this->client(480, 'А монтаж вы делаете?'),
                    $this->manager(495, 'Да, есть своя бригада, монтаж считается отдельно.'),
                    $this->client(700, 'Понял, обсудим внутри.'),
                    $this->manager(720, 'Хорошо, жду обратной связи.'),
                    $this->client(1400, 'Пока решаем по бюджету.'),
                    $this->manager(1420, 'Понимаю. Могу зафиксировать цену до конца месяца.'),
                    $this->client(1800, 'Спасибо, я вернусь с ответом.'),
                    $this->manager(1820, 'Добрый день! Подскажите, объект ещё актуален? Готов выставить счёт с фиксированной ценой.'),
                ],
            ],

            [
                'manager' => 'petrova@easycode.test',
                'client' => 'Клиника «Медлайн»',
                'outcome' => DialogOutcomeType::NOT_PURCHASED,
                'started_at' => $this->start(5, 12, 30),
                'messages' => [
                    $this->client(0, 'Добрый день! Интересует система хранения медкарт.'),
                    $this->manager(95, 'Здравствуйте! Извините, был на объекте. Расскажу подробнее.'),
                    $this->client(110, 'Сколько это стоит для клиники на 12 кабинетов?'),
                    $this->manager(125, 'Базовый комплект — 143 000 ₽. Могу организовать демонстрацию у вас.'),
                    $this->client(140, 'А рассрочка возможна?'),
                    $this->client(142, 'И что входит в поддержку после установки?'),
                ],
            ],

            [
                'manager' => 'ivanov@easycode.test',
                'client' => 'Логистика «ТрансВей»',
                'outcome' => DialogOutcomeType::NOT_PURCHASED,
                'started_at' => $this->start(8, 9, 15),
                'messages' => [
                    $this->client(0, 'Здравствуйте, нужен расчёт доставки Новосибирск — Красноярск, 20 тонн.'),
                    $this->manager(12, 'Добрый день! Считаю, вернусь с цифрами.'),
                    $this->manager(180, 'Готово: 68 000 ₽ за рейс, машина завтра свободна.'),
                    $this->manager(1500, 'Добрый день! Напоминаю про расчёт, машина ещё держится за вами.'),
                    $this->manager(2900, 'Могу зафиксировать цену и выставить счёт, если решение принято.'),
                    $this->manager(4300, 'Если стало неактуально, тоже напишите — сниму бронь.'),
                ],
            ],

            [
                'manager' => 'sidorov@easycode.test',
                'client' => 'Студия «Пиксель»',
                'outcome' => DialogOutcomeType::NOT_PURCHASED,
                'started_at' => $this->start(4, 14, 0),
                'messages' => [
                    $this->client(0, 'Здравствуйте! Хотим заказать ролик, нужен монтаж и озвучка. Что по срокам?'),
                    $this->manager(9, 'Добрый день! По срокам не знаю, это не ко мне — я по продажам, уточню у продакшена.'),
                    $this->client(20, 'Хорошо, а по цене?'),
                    $this->manager(27, 'Ориентировочно 180 000 ₽. Давайте назначим встречу с продюсером на этой неделе.'),
                    $this->client(35, 'Давайте в четверг.'),
                    $this->manager(40, 'Отлично, забронировал четверг в 15:00, пришлю приглашение.'),
                    $this->client(50, 'Договорились.'),
                ],
            ],

            [
                'manager' => 'petrova@easycode.test',
                'client' => 'ООО «Агроторг-Юг»',
                'outcome' => DialogOutcomeType::PURCHASED,
                'started_at' => $this->start(15, 8, 50),
                'messages' => [
                    $this->client(0, 'Доброе утро! Нужна линия фасовки для крупы, 2 тонны в час.'),
                    $this->manager(11, 'Здравствуйте! Такие линии есть. Какая фасовка — от 500 г?'),
                    $this->client(25, 'От 500 г до 3 кг.'),
                    $this->manager(33, 'Понял. Подберу конфигурацию и пришлю на согласование.'),
                    $this->client(120, 'Ждём.'),
                    $this->manager(185, 'Прошу прощения за паузу — уточнял наличие на складе. Конфигурация готова, отправил на почту.'),
                    $this->client(240, 'Посмотрели. Что по пусконаладке?'),
                    $this->manager(252, 'Пусконаладка входит, две недели после монтажа.'),
                    $this->client(300, 'А обучение операторов?'),
                    $this->manager(310, 'Тоже включено, два дня на площадке.'),
                    $this->client(420, 'Хорошо. Пришлите договор.'),
                    $this->manager(435, 'Договор отправил, реквизиты в шапке.'),
                    $this->client(1500, 'Юристы согласовали, есть правки по срокам оплаты.'),
                    $this->manager(1520, 'Принял, передал нашим юристам. Вернусь завтра.'),
                    $this->client(2900, 'Всё утвердили, выставляйте счёт.'),
                    $this->manager(2915, 'Счёт отправил. Спасибо за доверие!'),
                ],
            ],

            [
                'manager' => 'ivanov@easycode.test',
                'client' => 'ООО «Ромашка»',
                'outcome' => DialogOutcomeType::IN_PROGRESS,
                'started_at' => Carbon::now()->subHours(5),
                'messages' => [
                    $this->client(0, 'Здравствуйте! Нужна ещё одна партия, но с другим дизайном. Успеем к ноябрю?'),
                    $this->manager(8, 'Добрый день, Анна! Успеем, если утвердим макет до конца недели.'),
                    $this->client(21, 'Макет пришлю завтра.'),
                    $this->manager(26, 'Отлично, тогда сразу подготовлю счёт и запустим в работу.'),
                ],
            ],

            [
                'manager' => 'sidorov@easycode.test',
                'client' => 'ИП Кузнецов А. В.',
                'outcome' => DialogOutcomeType::NOT_PURCHASED,
                'started_at' => $this->start(3, 16, 40),
                'messages' => [
                    $this->client(0, 'Добрый день! Подскажите, у вас есть модель на 400 литров?'),
                    $this->manager(14, 'Здравствуйте! Есть, 400 литров в наличии.'),
                    $this->client(25, 'Какая цена?'),
                    $this->manager(33, '92 000 ₽.'),
                    $this->client(44, 'А доставка?'),
                    $this->manager(51, 'По городу 2 000 ₽.'),
                    $this->client(62, 'Понятно. Мы пока откажемся, взяли в другом месте.'),
                ],
            ],
        ];
    }

    private function start(int $daysAgo, int $hour, int $minute): Carbon
    {
        return Carbon::now()->subDays($daysAgo)->setTime($hour, $minute);
    }

    private function client(int $minutes, string $body): array
    {
        return [MessageSenderType::CLIENT, $minutes, $body];
    }

    private function manager(int $minutes, string $body): array
    {
        return [MessageSenderType::MANAGER, $minutes, $body];
    }
}
