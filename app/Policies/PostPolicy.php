<?php

namespace App\Policies;

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Models\Post;
use App\Models\User;

class PostPolicy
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

    public function view(User $user, Post $post): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->hasRole(UserRole::Superadmin, UserRole::InstitutionAdmin, UserRole::Editor)) {
            return true;
        }

        return $user->hasRole(UserRole::Writer) && (int) $post->author_id === (int) $user->getKey();
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Post $post): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->hasRole(UserRole::Superadmin, UserRole::Editor)) {
            return true;
        }

        return $user->hasRole(UserRole::Writer)
            && (int) $post->author_id === (int) $user->getKey()
            && in_array($post->status, [ContentStatus::Draft, ContentStatus::Revision], true);
    }

    public function submitForReview(User $user, Post $post): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->hasRole(UserRole::Superadmin, UserRole::Editor)) {
            return true;
        }

        return $user->hasRole(UserRole::Writer)
            && (int) $post->author_id === (int) $user->getKey()
            && in_array($post->status, [ContentStatus::Draft, ContentStatus::Revision], true);
    }

    public function publish(User $user, Post $post): bool
    {
        return $user->isActive() && $user->hasRole(
            UserRole::Superadmin,
            UserRole::Editor,
        );
    }

    public function delete(User $user, Post $post): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->hasRole(UserRole::Superadmin, UserRole::Editor)) {
            return true;
        }

        return $user->hasRole(UserRole::Writer)
            && (int) $post->author_id === (int) $user->getKey()
            && $post->status === ContentStatus::Draft;
    }
}
