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
use Illuminate\Support\Facades\Schema;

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

    /**
     * Return published CMS programs, falling back to the supplied focus areas per slug.
     *
     * @return Collection<int, self>
     */
    public static function publicPrograms(): Collection
    {
        $defaults = DefaultProgramContent::programs();

        if (! Schema::hasTable('programs')) {
            return $defaults;
        }

        $published = static::query()->visible()->with('featuredMedia')->get();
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
