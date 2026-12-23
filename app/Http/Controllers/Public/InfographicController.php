<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Infographic;
use App\Models\Redirect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InfographicController extends Controller
{
    public function index(Request $request): View
    {
        $query = Infographic::query()
            ->visible()
            ->with('media')
            ->latest('published_at');

        if ($request->filled('kategori') && in_array($request->string('kategori')->toString(), Infographic::CATEGORIES, true)) {
            $query->where('category', $request->string('kategori')->toString());
        }

        return view('public.infographics.index', [
            'infographics' => $query->paginate(12)->withQueryString(),
            'categories' => Infographic::CATEGORIES,
        ]);
    }

    public function show(string $slug): View|RedirectResponse
    {
        $infographic = Infographic::query()
            ->visible()
            ->with('media')
            ->where('slug', $slug)
            ->first();

        if (! $infographic) {
            $redirect = Redirect::query()->where('from_path', "/infografis/{$slug}")->first();
            if ($redirect) {
                return redirect($redirect->to_path, $redirect->status_code);
            }

            abort(404);
        }

        return view('public.infographics.show', [
            'infographic' => $infographic,
        ]);
    }
}
