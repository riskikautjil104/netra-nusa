<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\OrganizationPeriod;
use App\Models\OrganizationUnit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function index(Request $request): View
    {
        $publishedPeriods = OrganizationPeriod::query()
            ->published()
            ->orderByDesc('starts_on')
            ->get();

        $activePeriod = null;
        if ($request->filled('periode')) {
            $activePeriod = $publishedPeriods->firstWhere('slug', $request->string('periode')->toString());
        }
        $activePeriod ??= $publishedPeriods->firstWhere('is_current', true) ?? $publishedPeriods->first();

        $memberships = $activePeriod
            ? $activePeriod->memberships()
                ->with(['unit', 'position', 'person.photo'])
                ->whereHas('person', fn ($q) => $q->where('is_active', true))
                ->orderBy('sort_order')
                ->get()
            : collect();

        $units = OrganizationUnit::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.organization.index', [
            'periods' => $publishedPeriods,
            'activePeriod' => $activePeriod,
            'memberships' => $memberships,
            'units' => $units,
        ]);
    }
}
