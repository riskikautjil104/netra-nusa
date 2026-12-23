<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Infographic;
use App\Models\OrganizationPeriod;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Program;
use App\Models\Publication;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $currentPeriod = OrganizationPeriod::query()
            ->published()
            ->orderByDesc('is_current')
            ->orderByDesc('starts_on')
            ->first();

        $teamMembers = $currentPeriod
            ? $currentPeriod->memberships()
                ->with(['unit', 'position', 'person.photo'])
                ->whereHas('person', fn ($q) => $q->where('is_active', true))
                ->orderBy('sort_order')
                ->get()
            : collect();

        return view('public.home', [
            'recentPosts' => Post::query()
                ->visible()
                ->with(['category', 'featuredMedia'])
                ->latest('published_at')
                ->limit(3)
                ->get(),
            'programs' => Program::query()
                ->visible()
                ->with('featuredMedia')
                ->latest('starts_on')
                ->limit(3)
                ->get(),
            'infographics' => Infographic::query()
                ->visible()
                ->with('media')
                ->latest('published_at')
                ->limit(3)
                ->get(),
            'publications' => Publication::query()
                ->visible()
                ->with(['fileMedia', 'coverMedia'])
                ->orderByDesc('year')
                ->latest('published_at')
                ->limit(3)
                ->get(),
            'partners' => Partner::query()
                ->approved()
                ->with('logo')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->limit(3)
                ->get(),
            'currentPeriod' => $currentPeriod,
            'teamMembers' => $teamMembers,
        ]);
    }
}
