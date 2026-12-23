<?php

namespace App\Models;

use App\Support\DefaultAboutContent;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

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

    /**
     * Return published CMS sections, falling back to the supplied institutional content per slug.
     *
     * @return Collection<int, self>
     */
    public static function publicSections(): Collection
    {
        $defaults = DefaultAboutContent::sections();

        if (! Schema::hasTable('about_sections')) {
            return $defaults;
        }

        $published = static::query()->published()->get();
        $publishedBySlug = $published->keyBy('slug');

        return $defaults
            ->map(fn (self $default): self => $publishedBySlug->get($default->slug, $default))
            ->concat($published->reject(fn (self $section): bool => $defaults->contains('slug', $section->slug)))
            ->sortBy(fn (self $section): string => sprintf('%05d-%s', $section->sort_order, $section->title))
            ->values();
    }
}
