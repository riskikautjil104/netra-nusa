<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\MediaAsset;
use App\Models\User;

class MediaAssetPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasRole(
            UserRole::Superadmin,
            UserRole::InstitutionAdmin,
            UserRole::Editor,
            UserRole::MediaManager,
            UserRole::Writer,
        );
    }

    public function view(User $user, MediaAsset $mediaAsset): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->hasRole(UserRole::Superadmin, UserRole::InstitutionAdmin, UserRole::Editor, UserRole::MediaManager)) {
            return true;
        }

        return $user->hasRole(UserRole::Writer) && (int) $mediaAsset->uploaded_by === (int) $user->getKey();
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, MediaAsset $mediaAsset): bool
    {
        return $this->view($user, $mediaAsset);
    }

    public function delete(User $user, MediaAsset $mediaAsset): bool
    {
        return $this->view($user, $mediaAsset);
    }
}
