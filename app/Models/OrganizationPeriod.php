<?php

namespace App\Models;

use App\Support\DefaultOrganizationContent;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

#[Fillable(['name', 'slug', 'starts_on', 'ends_on', 'is_current', 'is_published'])]
class OrganizationPeriod extends Model
{
    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'is_current' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(OrganizationMembership::class, 'period_id')->orderBy('sort_order');
    }

    /**
     * Return the public organization snapshot, using the document fallback until a period is published.
     *
     * @return array{periods: Collection, activePeriod: self, memberships: Collection, units: Collection}
     */
    public static function publicData(?string $requestedSlug = null): array
    {
        if (! Schema::hasTable('organization_periods')) {
            return DefaultOrganizationContent::data();
        }

        $periods = static::query()
            ->published()
            ->orderByDesc('starts_on')
            ->get();

        if ($periods->isEmpty()) {
            return DefaultOrganizationContent::data();
        }

        $activePeriod = $requestedSlug !== null
            ? $periods->firstWhere('slug', $requestedSlug)
            : null;
        $activePeriod ??= $periods->firstWhere('is_current', true) ?? $periods->first();

        $memberships = $activePeriod
            ? $activePeriod->memberships()
                ->with(['unit', 'position', 'person.photo'])
                ->whereHas('person', fn ($query) => $query->where('is_active', true))
                ->orderBy('sort_order')
                ->get()
            : collect();

        return [
            'periods' => $periods,
            'activePeriod' => $activePeriod,
            'memberships' => $memberships,
            'units' => OrganizationUnit::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ];
    }
}
