<?php

declare(strict_types=1);

namespace App\Models;

use App\Types\RolesType;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use SoftDeletes;

    protected $with = ['role'];

    protected $fillable = [
        'username',
        'email',
        'password',
        'firstname',
        'lastname',
        'avatar',
        'role_id',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function hasRole(RolesType $role): bool
    {
        return $this->role?->name === $role->value;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(RolesType::ADMIN);
    }

    public function isManager(): bool
    {
        return $this->hasRole(RolesType::MANAGER);
    }
}
