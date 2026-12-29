<?php

namespace App\Models;

use App\Support\DefaultAboutContent;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Throwable;

#[Fillable(['title', 'slug', 'body', 'sort_order', 'is_published'])]
class AboutSection extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderBy('title');
    }

    public const PUBLIC_CACHE_KEY = 'about_sections.public';

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::PUBLIC_CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::PUBLIC_CACHE_KEY));
    }

    /**
     * Return published CMS sections, falling back to the supplied institutional content per slug.
     *
     * @return Collection<int, self>
     */
    public static function publicSections(): Collection
    {
        $defaults = DefaultAboutContent::sections();

        try {
            /** @var array<int, array<string, mixed>> $rows */
            $rows = Cache::remember(
                self::PUBLIC_CACHE_KEY,
                now()->addHours(6),
                fn (): array => static::query()
                    ->published()
                    ->get(['id', 'title', 'slug', 'body', 'sort_order', 'is_published'])
                    ->map(fn (self $section): array => $section->getAttributes())
                    ->all(),
            );
            $published = static::hydrate($rows);
        } catch (Throwable) {
            return $defaults;
        }

        $publishedBySlug = $published->keyBy('slug');

        return $defaults
            ->map(fn (self $default): self => $publishedBySlug->get($default->slug, $default))
            ->concat($published->reject(fn (self $section): bool => $defaults->contains('slug', $section->slug)))
            ->sortBy(fn (self $section): string => sprintf('%05d-%s', $section->sort_order, $section->title))
            ->values();
    }
}
