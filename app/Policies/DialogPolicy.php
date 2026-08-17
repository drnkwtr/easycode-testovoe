<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Dialog;
use App\Models\User;

class DialogPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function view(User $user, Dialog $dialog): bool
    {
        return $user->isAdmin() || $dialog->getAttribute('manager_id') === $user->getKey();
    }

    public function analyze(User $user): bool
    {
        return $user->isAdmin();
    }
}
