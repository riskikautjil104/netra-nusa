<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'slug', 'logo_media_id', 'website_url', 'description', 'approved_at', 'sort_order'])]
class Partner extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->whereNotNull('approved_at');
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'logo_media_id');
    }

    public function isApproved(): bool
    {
        return $this->approved_at !== null;
    }

    public function hasPublicLogo(): bool
    {
        return $this->isApproved()
            && $this->logo !== null
            && $this->logo->isImage()
            && $this->logo->consent_status->allowsPublicDisplay();
    }
}
