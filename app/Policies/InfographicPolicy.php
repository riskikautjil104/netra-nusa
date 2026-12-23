<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Infographic;
use App\Models\User;

class InfographicPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasRole(
            UserRole::Superadmin,
            UserRole::InstitutionAdmin,
            UserRole::Editor,
        );
    }

    public function view(User $user, Infographic $infographic): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Infographic $infographic): bool
    {
        return $this->viewAny($user);
    }

    public function publish(User $user, Infographic $infographic): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, Infographic $infographic): bool
    {
        return $this->viewAny($user);
    }
}
