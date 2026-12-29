<?php

namespace App\Models;

use App\Enums\ProgramStatus;
use App\Support\DefaultProgramContent;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Throwable;

#[Fillable([
    'title',
    'slug',
    'status',
    'location',
    'starts_on',
    'ends_on',
    'summary',
    'body',
    'objectives',
    'featured_media_id',
    'is_published',
])]
class Program extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'status' => ProgramStatus::class,
            'starts_on' => 'date',
            'ends_on' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public const PUBLIC_CACHE_KEY = 'programs.public';

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::PUBLIC_CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::PUBLIC_CACHE_KEY));
        static::restored(fn () => Cache::forget(self::PUBLIC_CACHE_KEY));
    }

    /**
     * Return published CMS programs, falling back to the supplied focus areas per slug.
     *
     * @return Collection<int, self>
     */
    public static function publicPrograms(): Collection
    {
        $defaults = DefaultProgramContent::programs();

        try {
            /** @var array<int, array<string, mixed>> $rows */
            $rows = Cache::remember(
                self::PUBLIC_CACHE_KEY,
                now()->addHours(6),
                fn (): array => static::query()
                    ->visible()
                    ->with('featuredMedia:id,uuid,disk,path,mime,alt_text,consent_status')
                    ->get()
                    ->map(function (self $program): array {
                        $data = $program->getAttributes();
                        $data['_featured_media'] = $program->featuredMedia?->getAttributes();

                        return $data;
                    })
                    ->all(),
            );

            $published = collect($rows)->map(function (array $row): self {
                $mediaRow = $row['_featured_media'] ?? null;
                unset($row['_featured_media']);

                $program = static::hydrate([$row])->first();
                if (is_array($mediaRow)) {
                    $program->setRelation('featuredMedia', MediaAsset::hydrate([$mediaRow])->first());
                } else {
                    $program->setRelation('featuredMedia', null);
                }

                return $program;
            });
        } catch (Throwable) {
            return $defaults;
        }

        $publishedBySlug = $published->keyBy('slug');

        return $defaults
            ->map(fn (self $default): self => $publishedBySlug->get($default->slug, $default))
            ->concat($published->reject(fn (self $program): bool => $defaults->contains('slug', $program->slug)))
            ->sortBy(fn (self $program): string => sprintf('%05d-%s', (int) ($program->default_order ?? 9999), $program->title))
            ->values();
    }

    public function isDefaultContent(): bool
    {
        return (bool) $this->getAttribute('is_default');
    }

    public function featuredMedia(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'featured_media_id');
    }
}
