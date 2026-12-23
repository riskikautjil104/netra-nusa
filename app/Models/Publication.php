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
    'type',
    'year',
    'authors',
    'summary',
    'language',
    'file_media_id',
    'cover_media_id',
    'identifier',
    'license',
])]
class Publication extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPES = [
        'Laporan kegiatan',
        'Laporan tahunan',
        'Policy brief',
        'Hasil kajian',
        'Modul edukasi',
        'Panduan',
        'Dokumen publik lain',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'status' => ContentStatus::class,
            'published_at' => 'datetime',
            'download_count' => 'integer',
        ];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query
            ->where('status', ContentStatus::Published)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function fileMedia(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'file_media_id');
    }

    public function coverMedia(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'cover_media_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
