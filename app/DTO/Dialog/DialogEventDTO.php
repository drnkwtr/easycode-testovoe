<?php

declare(strict_types=1);

namespace App\DTO\Dialog;

use App\Core\DTO\Models\AbstractModelDTO;
use App\Models\Message;
use App\Types\EventSeverityType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

final readonly class DialogEventDTO extends AbstractModelDTO
{
    public function __construct(
        public int $id,
        public int $dialogId,
        public ?int $analysisRuleId,
        public string $ruleCode,
        public string $type,
        public EventSeverityType $severity,
        public string $title,
        public array $details,
        public Carbon $detectedAt,
        public array $messageIds = [],
    ) {
    }

    public static function fromModel(Model $model): self
    {
        $messageIds = $model->relationLoaded('messages')
            ? $model->getRelation('messages')->map(fn (Message $message) => $message->getKey())->all()
            : [];

        return new self(
            id: $model->getAttribute('id'),
            dialogId: $model->getAttribute('dialog_id'),
            analysisRuleId: $model->getAttribute('analysis_rule_id'),
            ruleCode: $model->getAttribute('rule_code'),
            type: $model->getAttribute('type'),
            severity: $model->getAttribute('severity'),
            title: $model->getAttribute('title'),
            details: $model->getAttribute('details') ?? [],
            detectedAt: $model->getAttribute('detected_at'),
            messageIds: $messageIds,
        );
    }

    public function map(): array
    {
        return [
            'id' => $this->id,
            'dialog_id' => $this->dialogId,
            'analysis_rule_id' => $this->analysisRuleId,
            'rule_code' => $this->ruleCode,
            'type' => $this->type,
            'severity' => $this->severity->value,
            'title' => $this->title,
            'details' => $this->details,
            'detected_at' => $this->detectedAt->toIso8601String(),
            'message_ids' => $this->messageIds,
        ];
    }
}
