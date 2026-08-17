<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Repositories\AnalysisRuleRepository;
use App\Services\Analysis\Rules\ClientGhostingRule;
use App\Services\Analysis\Rules\KeywordMatchRule;
use App\Services\Analysis\Rules\ManagerMonologueRule;
use App\Services\Analysis\Rules\NoNextStepRule;
use App\Services\Analysis\Rules\SlowResponseRule;
use App\Services\Analysis\Rules\UnansweredQuestionRule;
use App\Types\EventSeverityType;
use App\Types\MessageSenderType;
use Illuminate\Database\Seeder;

class AnalysisRuleSeeder extends Seeder
{
    public function __construct(
        private readonly AnalysisRuleRepository $repository,
    ) {
    }

    public function run(): void
    {
        foreach ($this->rules() as $sortOrder => $rule) {
            $this->repository->updateOrCreate(
                ['code' => $rule['code']],
                [...$rule, 'is_enabled' => true, 'sort_order' => $sortOrder],
            );
        }
    }

    private function rules(): array
    {
        return [
            [
                'code' => 'slow_response',
                'name' => 'Долгий ответ менеджера',
                'description' => 'Клиент ждал ответа дольше допустимого. Скорость первого ответа — главный фактор конверсии, правило контролирует SLA.',
                'handler' => SlowResponseRule::handler(),
                'severity' => EventSeverityType::MEDIUM->value,
                'config' => SlowResponseRule::defaultConfig(),
            ],
            [
                'code' => 'client_ghosting',
                'name' => 'Клиент перестал отвечать',
                'description' => 'Последнее слово осталось за менеджером, сделки нет, клиент молчит. Прямая утечка воронки: лида никто не дожал.',
                'handler' => ClientGhostingRule::handler(),
                'severity' => EventSeverityType::HIGH->value,
                'config' => ClientGhostingRule::defaultConfig(),
            ],
            [
                'code' => 'unanswered_question',
                'name' => 'Вопрос клиента без ответа',
                'description' => 'Клиент задал вопрос, и менеджер ему больше не написал. Самая дорогая и самая легко исправимая ошибка.',
                'handler' => UnansweredQuestionRule::handler(),
                'severity' => EventSeverityType::HIGH->value,
                'config' => UnansweredQuestionRule::defaultConfig(),
            ],
            [
                'code' => 'objection_detected',
                'name' => 'Обнаружено возможное возражение клиента',
                'description' => 'Клиент высказал сомнение в цене или условиях. Материал для обучения: видно, на чём именно теряются сделки.',
                'handler' => KeywordMatchRule::handler(),
                'severity' => EventSeverityType::LOW->value,
                'config' => [
                    'keywords' => [
                        'дорого', 'подумаю', 'у конкурентов дешевле', 'не по карману',
                        'надо посоветоваться', 'слишком высокая цена', 'дороговато',
                    ],
                    'sender' => MessageSenderType::CLIENT->value,
                    'min_hits' => 1,
                ],
            ],
            [
                'code' => 'no_next_step',
                'name' => 'Менеджер не предложил следующий шаг',
                'description' => 'В диалоге ни разу не прозвучал счёт, договор, встреча или созвон. Диалог без call-to-action почти не закрывается.',
                'handler' => NoNextStepRule::handler(),
                'severity' => EventSeverityType::MEDIUM->value,
                'config' => NoNextStepRule::defaultConfig(),
            ],
            [
                'code' => 'manager_monologue',
                'name' => 'Монолог менеджера',
                'description' => 'Менеджер пишет несколько сообщений подряд, клиент молчит. Давление вместо диалога и предвестник гостинга.',
                'handler' => ManagerMonologueRule::handler(),
                'severity' => EventSeverityType::LOW->value,
                'config' => ManagerMonologueRule::defaultConfig(),
            ],
            [
                'code' => 'stop_words',
                'name' => 'Стоп-слова в речи менеджера',
                'description' => 'Менеджер использовал формулировки, нарушающие скрипт продаж. Репутационный риск и повод для разбора на планёрке.',
                'handler' => KeywordMatchRule::handler(),
                'severity' => EventSeverityType::MEDIUM->value,
                'config' => [
                    'keywords' => [
                        'не знаю', 'это не ко мне', 'не моя зона', 'ничем не могу помочь',
                        'я тут ни при чём', 'перезвоните позже', 'это не мой вопрос',
                    ],
                    'sender' => MessageSenderType::MANAGER->value,
                    'min_hits' => 1,
                ],
            ],
        ];
    }
}
