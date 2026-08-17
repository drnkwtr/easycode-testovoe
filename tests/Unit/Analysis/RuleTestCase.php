<?php

declare(strict_types=1);

namespace Tests\Unit\Analysis;

use App\DTO\Analysis\DialogContextDTO;
use App\DTO\Dialog\DialogDTO;
use App\DTO\Dialog\MessageDTO;
use App\DTO\Rule\RuleDTO;
use App\Services\Analysis\DialogContextFactory;
use App\Types\DialogOutcomeType;
use App\Types\EventSeverityType;
use App\Types\MessageSenderType;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

abstract class RuleTestCase extends TestCase
{
    protected Carbon $start;

    protected function setUp(): void
    {
        parent::setUp();

        $this->start = Carbon::parse('2026-08-10 10:00:00');
    }

    protected function context(
        array $messages,
        DialogOutcomeType $outcome = DialogOutcomeType::NOT_PURCHASED,
        ?Carbon $analyzedAt = null,
    ): DialogContextDTO {
        $collection = collect($messages)->map(fn (array $message, int $index) => new MessageDTO(
            id: $index + 1,
            dialogId: 1,
            position: $index + 1,
            sender: $message[0],
            body: $message[2],
            sentAt: $this->start->copy()->addMinutes($message[1]),
            responseTimeSeconds: null,
        ));

        $dialog = new DialogDTO(
            id: 1,
            managerId: 1,
            clientId: 1,
            outcome: $outcome,
            startedAt: $this->start->copy(),
            lastMessageAt: $collection->last()?->sentAt ?? $this->start->copy(),
            messagesCount: $collection->count(),
            analyzedAt: null,
            messages: $collection,
        );

        return new DialogContextFactory()->make($dialog, $analyzedAt ?? $this->start->copy()->addDays(7));
    }

    protected function rule(array $config = [], EventSeverityType $severity = EventSeverityType::MEDIUM): RuleDTO
    {
        return new RuleDTO(
            id: 1,
            code: 'test_rule',
            name: 'Тестовое правило',
            description: null,
            handler: 'test',
            severity: $severity,
            isEnabled: true,
            config: $config,
            sortOrder: 0,
        );
    }

    protected function client(int $minutes, string $body = 'Сообщение клиента'): array
    {
        return [MessageSenderType::CLIENT, $minutes, $body];
    }

    protected function manager(int $minutes, string $body = 'Сообщение менеджера'): array
    {
        return [MessageSenderType::MANAGER, $minutes, $body];
    }
}
