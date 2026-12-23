<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\AboutSection;
use App\Models\User;

class AboutSectionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasRole(
            UserRole::Superadmin,
            UserRole::InstitutionAdmin,
        );
    }

    public function view(User $user, AboutSection $aboutSection): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, AboutSection $aboutSection): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, AboutSection $aboutSection): bool
    {
        return $this->viewAny($user);
    }
}
