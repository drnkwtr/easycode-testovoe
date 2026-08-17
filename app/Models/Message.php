<?php

declare(strict_types=1);

namespace App\Models;

use App\Types\MessageSenderType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Message extends Model
{
    protected $fillable = [
        'dialog_id',
        'position',
        'sender',
        'body',
        'sent_at',
        'response_time_seconds',
    ];

    protected $casts = [
        'sender' => MessageSenderType::class,
        'sent_at' => 'datetime',
    ];

    public function dialog(): BelongsTo
    {
        return $this->belongsTo(Dialog::class);
    }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(DialogEvent::class)->withPivot('role');
    }
}
