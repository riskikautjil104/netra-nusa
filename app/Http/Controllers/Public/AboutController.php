<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use App\Models\Redirect;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function show(string $slug): View|RedirectResponse
    {
        $section = AboutSection::query()
            ->published()
            ->where('slug', $slug)
            ->first();

        if (! $section) {
            $redirect = Redirect::query()->where('from_path', "/tentang/{$slug}")->first();
            if ($redirect) {
                return redirect($redirect->to_path, $redirect->status_code);
            }

            abort(404);
        }

        $allSections = AboutSection::query()->published()->get();

        return view('public.about.show', [
            'section' => $section,
            'allSections' => $allSections,
        ]);
    }
}
