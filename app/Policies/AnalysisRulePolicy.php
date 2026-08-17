<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\AnalysisRule;
use App\Models\User;

class AnalysisRulePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function view(User $user, AnalysisRule $rule): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, AnalysisRule $rule): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, AnalysisRule $rule): bool
    {
        return $user->isAdmin();
    }
}
