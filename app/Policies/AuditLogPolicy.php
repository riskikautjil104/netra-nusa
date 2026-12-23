<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\User;

class AuditLogPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasRole(UserRole::Superadmin, UserRole::InstitutionAdmin);
    }

    public function view(User $user, AuditLog $auditLog): bool
    {
        return $user->isActive() && $user->hasRole(UserRole::Superadmin, UserRole::InstitutionAdmin);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, AuditLog $auditLog): bool
    {
        return false;
    }

    public function delete(User $user, AuditLog $auditLog): bool
    {
        return false;
    }
}
