<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Banner;
use App\Models\User;

class BannerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasRole(UserRole::Superadmin);
    }

    public function view(User $user, Banner $banner): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Banner $banner): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, Banner $banner): bool
    {
        return $this->viewAny($user);
    }
}
