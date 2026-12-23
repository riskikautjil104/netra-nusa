<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Partner;
use App\Models\User;

class PartnerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasRole(
            UserRole::Superadmin,
            UserRole::InstitutionAdmin,
        );
    }

    public function view(User $user, Partner $partner): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Partner $partner): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, Partner $partner): bool
    {
        return $this->viewAny($user);
    }
}
