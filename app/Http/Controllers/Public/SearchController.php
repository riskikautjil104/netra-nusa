<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use App\Models\Infographic;
use App\Models\Post;
use App\Models\Program;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $queryText = trim($request->string('q')->toString());

        $posts = collect();
        $programs = collect();
        $infographics = collect();
        $publications = collect();
        $aboutSections = collect();

        if ($queryText !== '' && mb_strlen($queryText) >= 2) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $queryText);
            $pattern = "%{$escaped}%";

            $posts = Post::query()
                ->visible()
                ->where(function ($q) use ($pattern): void {
                    $q->where('title', 'like', $pattern)
                        ->orWhere('excerpt', 'like', $pattern);
                })
                ->latest('published_at')
                ->limit(15)
                ->get();

            $programs = Program::query()
                ->visible()
                ->where(function ($q) use ($pattern): void {
                    $q->where('title', 'like', $pattern)
                        ->orWhere('summary', 'like', $pattern);
                })
                ->latest('starts_on')
                ->limit(10)
                ->get();

            $infographics = Infographic::query()
                ->visible()
                ->where(function ($q) use ($pattern): void {
                    $q->where('title', 'like', $pattern)
                        ->orWhere('summary', 'like', $pattern);
                })
                ->latest('published_at')
                ->limit(10)
                ->get();

            $publications = Publication::query()
                ->visible()
                ->where(function ($q) use ($pattern): void {
                    $q->where('title', 'like', $pattern)
                        ->orWhere('summary', 'like', $pattern);
                })
                ->orderByDesc('year')
                ->limit(10)
                ->get();

            $normalizedQuery = mb_strtolower($queryText);

            $aboutSections = AboutSection::publicSections()
                ->filter(fn (AboutSection $section): bool => str_contains(
                    mb_strtolower(strip_tags($section->title.' '.$section->body)),
                    $normalizedQuery
                ))
                ->take(10)
                ->values();
        }

        $totalResults = $posts->count()
            + $programs->count()
            + $infographics->count()
            + $publications->count()
            + $aboutSections->count();

        return view('public.search.index', [
            'q' => $queryText,
            'totalResults' => $totalResults,
            'posts' => $posts,
            'programs' => $programs,
            'infographics' => $infographics,
            'publications' => $publications,
            'aboutSections' => $aboutSections,
        ]);
    }
}
