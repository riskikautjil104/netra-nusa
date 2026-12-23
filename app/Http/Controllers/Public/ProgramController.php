<?php

namespace App\Http\Controllers\Public;

use App\Enums\ProgramStatus;
use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Redirect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        $query = Program::query()
            ->visible()
            ->with('featuredMedia')
            ->latest('starts_on');

        if ($request->filled('status') && ProgramStatus::tryFrom($request->string('status')->toString())) {
            $query->where('status', $request->string('status')->toString());
        }

        return view('public.programs.index', [
            'programs' => $query->paginate(12)->withQueryString(),
            'statuses' => ProgramStatus::cases(),
        ]);
    }

    public function show(string $slug): View|RedirectResponse
    {
        $program = Program::query()
            ->visible()
            ->with('featuredMedia')
            ->where('slug', $slug)
            ->first();

        if (! $program) {
            $redirect = Redirect::query()->where('from_path', "/program/{$slug}")->first();
            if ($redirect) {
                return redirect($redirect->to_path, $redirect->status_code);
            }

            abort(404);
        }

        return view('public.programs.show', [
            'program' => $program,
        ]);
    }
}
