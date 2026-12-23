<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'title',
    'slug',
    'category',
    'summary',
    'media_id',
    'alt_text',
    'data_period',
    'source_name',
    'source_url',
    'methodology_note',
    'creator_credit',
])]
class Infographic extends Model
{
    use HasFactory, SoftDeletes;

    public const CATEGORIES = [
        'Ekosistem laut dan pesisir',
        'Keanekaragaman hayati',
        'Sampah laut dan pencemaran',
        'Perubahan iklim dan pesisir',
        'Program dan capaian lembaga',
        'Edukasi masyarakat',
        'Data wilayah',
    ];

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query
            ->where('status', ContentStatus::Published)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'media_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function hasRequiredPublicationMetadata(): bool
    {
        return $this->media_id !== null
            && trim((string) $this->alt_text) !== ''
            && trim((string) $this->data_period) !== ''
            && trim((string) $this->source_name) !== '';
    }
}
