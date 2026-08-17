<?php

declare(strict_types=1);

namespace App\Models;

use App\Types\EventSeverityType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class DialogEvent extends Model
{
    protected $fillable = [
        'dialog_id',
        'analysis_rule_id',
        'rule_code',
        'type',
        'severity',
        'title',
        'details',
        'detected_at',
    ];

    protected $casts = [
        'severity' => EventSeverityType::class,
        'details' => 'array',
        'detected_at' => 'datetime',
    ];

    public function dialog(): BelongsTo
    {
        return $this->belongsTo(Dialog::class);
    }

    public function rule(): BelongsTo
    {
        return $this->belongsTo(AnalysisRule::class, 'analysis_rule_id');
    }

    public function messages(): BelongsToMany
    {
        return $this->belongsToMany(Message::class)->withPivot('role')->orderBy('position');
    }
}
