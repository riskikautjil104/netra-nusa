<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Throwable;

#[Fillable([
    'title',
    'slug',
    'body',
    'seo_title',
    'seo_description',
])]
class Page extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public const PUBLIC_CACHE_KEY = 'pages.public';

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::PUBLIC_CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::PUBLIC_CACHE_KEY));
        static::restored(fn () => Cache::forget(self::PUBLIC_CACHE_KEY));
    }

    /**
     * @return Collection<int, self>
     */
    public static function publicPages(): Collection
    {
        try {
            /** @var array<int, array<string, mixed>> $rows */
            $rows = Cache::remember(
                self::PUBLIC_CACHE_KEY,
                now()->addHours(6),
                fn (): array => static::query()
                    ->visible()
                    ->orderBy('title')
                    ->get(['id', 'title', 'slug'])
                    ->map(fn (self $page): array => $page->getAttributes())
                    ->all(),
            );

            return static::hydrate($rows);
        } catch (Throwable) {
            return collect();
        }
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query
            ->where('status', ContentStatus::Published)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function isVisibleToPublic(): bool
    {
        return $this->status === ContentStatus::Published
            && $this->published_at !== null
            && $this->published_at->lessThanOrEqualTo(now());
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'editor_id');
    }

    public function revisions(): MorphMany
    {
        return $this->morphMany(Revision::class, 'revisionable')->latest('created_at');
    }
}
