<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Publication;
use App\Models\User;

class PublicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasRole(
            UserRole::Superadmin,
            UserRole::InstitutionAdmin,
            UserRole::Editor,
        );
    }

    public function view(User $user, Publication $publication): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Publication $publication): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, Publication $publication): bool
    {
        return $this->viewAny($user);
    }
}
