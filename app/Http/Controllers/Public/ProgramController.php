<?php

namespace App\Http\Controllers\Public;

use App\Enums\ProgramStatus;
use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Redirect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        $status = null;

        if ($request->filled('status') && ProgramStatus::tryFrom($request->string('status')->toString())) {
            $status = ProgramStatus::from($request->string('status')->toString());
        }

        $programs = Program::publicPrograms();
        if ($status !== null) {
            $programs = $programs
                ->filter(fn (Program $program): bool => $program->status === $status)
                ->values();
        }

        return view('public.programs.index', [
            'programs' => $this->paginate($programs, 12, $request),
            'statuses' => ProgramStatus::cases(),
        ]);
    }

    public function show(string $slug): View|RedirectResponse
    {
        $program = Program::publicPrograms()->firstWhere('slug', $slug);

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

    private function paginate(Collection $items, int $perPage, Request $request): LengthAwarePaginator
    {
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        return new LengthAwarePaginator(
            $items->forPage($currentPage, $perPage)->values(),
            $items->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );
    }
}
