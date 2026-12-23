<?php

namespace App\Enums;

enum MediaConsentStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case NotApplicable = 'not_applicable';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu Izin',
            self::Approved => 'Disetujui',
            self::Rejected => 'Ditolak',
            self::NotApplicable => 'Tidak Memerlukan Izin',
        };
    }

    public function allowsPublicDisplay(): bool
    {
        return in_array($this, [self::Approved, self::NotApplicable], true);
    }
}
