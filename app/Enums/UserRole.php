<?php

namespace App\Enums;

enum UserRole: string
{
    case Superadmin = 'superadmin';
    case InstitutionAdmin = 'institution_admin';
    case Editor = 'editor';
    case Writer = 'writer';
    case MediaManager = 'media_manager';

    public function label(): string
    {
        return match ($this) {
            self::Superadmin => 'Superadmin',
            self::InstitutionAdmin => 'Admin Lembaga',
            self::Editor => 'Editor',
            self::Writer => 'Penulis',
            self::MediaManager => 'Pengelola Media',
        };
    }

    public function requiresTwoFactor(): bool
    {
        return in_array($this, [self::Superadmin, self::InstitutionAdmin], true);
    }

    public function canManageUsers(): bool
    {
        return $this === self::Superadmin;
    }

    public function canManageOrganization(): bool
    {
        return in_array($this, [self::Superadmin, self::InstitutionAdmin], true);
    }

    public function canPublishNews(): bool
    {
        return in_array($this, [self::Superadmin, self::Editor], true);
    }

    public function canPublishPublications(): bool
    {
        return in_array($this, [self::Superadmin, self::InstitutionAdmin, self::Editor], true);
    }
}
