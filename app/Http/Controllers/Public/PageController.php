<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Redirect;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(string $slug): View|RedirectResponse
    {
        $page = Page::query()
            ->visible()
            ->where('slug', $slug)
            ->first();

        if (! $page) {
            $redirect = Redirect::query()->where('from_path', "/halaman/{$slug}")->first();
            if ($redirect) {
                return redirect($redirect->to_path, $redirect->status_code);
            }

            abort(404);
        }

        return view('public.pages.show', [
            'page' => $page,
            'isPreview' => false,
        ]);
    }
}
