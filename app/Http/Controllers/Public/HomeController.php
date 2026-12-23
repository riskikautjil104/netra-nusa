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
        $organization = OrganizationPeriod::publicData();

        return view('public.home', [
            'recentPosts' => Post::query()
                ->visible()
                ->with(['category', 'featuredMedia'])
                ->latest('published_at')
                ->limit(3)
                ->get(),
            'programs' => Program::publicPrograms()->take(3),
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
            'currentPeriod' => $organization['activePeriod'],
            'teamMembers' => $organization['memberships'],
        ]);
    }
}
