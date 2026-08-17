<?php

declare(strict_types=1);

namespace App\Models;

use App\Types\DialogOutcomeType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dialog extends Model
{
    protected $fillable = [
        'manager_id',
        'client_id',
        'outcome',
        'started_at',
        'last_message_at',
        'messages_count',
        'analyzed_at',
    ];

    protected $casts = [
        'outcome' => DialogOutcomeType::class,
        'started_at' => 'datetime',
        'last_message_at' => 'datetime',
        'analyzed_at' => 'datetime',
    ];

    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        if (!$user || ! $user->isManager()) {
            return $query;
        }

        return $query->where('manager_id', $user->getKey());
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('position');
    }

    public function events(): HasMany
    {
        return $this->hasMany(DialogEvent::class);
    }
}
