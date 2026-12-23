<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Setting;
use App\Models\User;

class SettingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasRole(UserRole::Superadmin, UserRole::InstitutionAdmin);
    }

    public function update(User $user, ?Setting $setting = null): bool
    {
        return $user->isActive() && $user->hasRole(UserRole::Superadmin);
    }
}
