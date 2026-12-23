<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\ContactMessage;
use App\Models\User;

class ContactMessagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasRole(
            UserRole::Superadmin,
            UserRole::InstitutionAdmin,
        );
    }

    public function view(User $user, ContactMessage $contactMessage): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, ContactMessage $contactMessage): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, ContactMessage $contactMessage): bool
    {
        return $this->viewAny($user);
    }
}
