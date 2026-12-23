<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'photo_media_id', 'bio', 'consent_at', 'is_active'])]
class Person extends Model
{
    protected function casts(): array
    {
        return [
            'consent_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'photo_media_id');
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(OrganizationMembership::class);
    }

    public function hasPublicConsent(): bool
    {
        return $this->consent_at !== null;
    }

    public function hasPublicPhoto(): bool
    {
        return $this->hasPublicConsent()
            && $this->photo !== null
            && $this->photo->isImage()
            && $this->photo->consent_status->allowsPublicDisplay();
    }
}
