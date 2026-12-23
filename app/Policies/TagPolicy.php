<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Tag;
use App\Models\User;

class TagPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasRole(
            UserRole::Superadmin,
            UserRole::InstitutionAdmin,
            UserRole::Editor,
            UserRole::Writer,
        );
    }

    public function create(User $user): bool
    {
        return $user->isActive() && $user->hasRole(
            UserRole::Superadmin,
            UserRole::InstitutionAdmin,
            UserRole::Editor,
        );
    }

    public function update(User $user, Tag $tag): bool
    {
        return $this->create($user);
    }

    public function delete(User $user, Tag $tag): bool
    {
        return $this->create($user);
    }
}
