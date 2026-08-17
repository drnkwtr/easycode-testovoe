<?php

declare(strict_types=1);

namespace App\DTO\Dialog;

use App\Core\Repositories\MappableInterface;
use App\Types\EventMessageRoleType;
use App\Types\EventSeverityType;
use Carbon\Carbon;

final readonly class StoreDialogEventDTO implements MappableInterface
{
    public function __construct(
        public int $dialogId,
        public string $ruleCode,
        public string $type,
        public EventSeverityType $severity,
        public string $title,
        public Carbon $detectedAt,
        public ?int $analysisRuleId = null,
        public array $details = [],
        public array $messageRoles = [],
    ) {
    }

    public function messagesPivot(): array
    {
        return array_map(
            static fn (EventMessageRoleType $role): array => ['role' => $role->value],
            $this->messageRoles,
        );
    }

    public function map(): array
    {
        return [
            'dialog_id' => $this->dialogId,
            'analysis_rule_id' => $this->analysisRuleId,
            'rule_code' => $this->ruleCode,
            'type' => $this->type,
            'severity' => $this->severity->value,
            'title' => $this->title,
            'details' => $this->details,
            'detected_at' => $this->detectedAt,
        ];
    }
}
