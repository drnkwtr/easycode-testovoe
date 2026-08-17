<?php

declare(strict_types=1);

namespace App\DTO\Analysis;

use App\DTO\Dialog\StoreDialogEventDTO;
use App\DTO\Rule\RuleDTO;
use App\Types\EventMessageRoleType;
use App\Types\EventSeverityType;
use Carbon\Carbon;

final readonly class DetectedEventDTO
{
    public function __construct(
        public string $title,
        public array $details = [],
        public array $triggerMessageIds = [],
        public array $contextMessageIds = [],
        public ?string $type = null,
        public ?EventSeverityType $severity = null,
    ) {
    }

    public function toStoreDto(int $dialogId, RuleDTO $rule, Carbon $detectedAt): StoreDialogEventDTO
    {
        $roles = [];

        foreach ($this->triggerMessageIds as $id) {
            $roles[$id] = EventMessageRoleType::TRIGGER;
        }

        foreach ($this->contextMessageIds as $id) {
            $roles[$id] ??= EventMessageRoleType::CONTEXT;
        }

        return new StoreDialogEventDTO(
            dialogId: $dialogId,
            ruleCode: $rule->code,
            type: $this->type ?? $rule->code,
            severity: $this->severity ?? $rule->severity,
            title: $this->title,
            detectedAt: $detectedAt,
            analysisRuleId: $rule->id,
            details: $this->details,
            messageRoles: $roles,
        );
    }
}
