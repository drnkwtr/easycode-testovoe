<?php

declare(strict_types=1);

namespace App\Models;

use App\Types\EventSeverityType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnalysisRule extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'handler',
        'severity',
        'is_enabled',
        'config',
        'sort_order',
    ];

    protected $casts = [
        'severity' => EventSeverityType::class,
        'is_enabled' => 'boolean',
        'config' => 'array',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(DialogEvent::class);
    }
}
