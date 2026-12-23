<?php

namespace App\Models;

use App\Enums\MediaConsentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['alt_text', 'caption', 'credit', 'source', 'license', 'consent_status', 'is_published'])]
class MediaAsset extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'consent_status' => MediaConsentStatus::class,
            'is_published' => 'boolean',
            'size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
        ];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime, 'image/');
    }

    public function isPdf(): bool
    {
        return $this->mime === 'application/pdf';
    }

    public function formattedSize(): string
    {
        if ($this->size >= 1024 * 1024) {
            return number_format($this->size / (1024 * 1024), 2).' MB';
        }

        return number_format(max(1, (int) round($this->size / 1024))).' KB';
    }
}
