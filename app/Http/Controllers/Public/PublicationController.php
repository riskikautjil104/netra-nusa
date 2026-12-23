<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Models\Redirect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Publication::query()
            ->visible()
            ->with(['fileMedia', 'coverMedia'])
            ->orderByDesc('year')
            ->latest('published_at');

        if ($request->filled('jenis') && in_array($request->string('jenis')->toString(), Publication::TYPES, true)) {
            $query->where('type', $request->string('jenis')->toString());
        }

        return view('public.publications.index', [
            'publications' => $query->paginate(12)->withQueryString(),
            'types' => Publication::TYPES,
        ]);
    }

    public function show(string $slug): View|RedirectResponse
    {
        $publication = Publication::query()
            ->visible()
            ->with(['fileMedia', 'coverMedia'])
            ->where('slug', $slug)
            ->first();

        if (! $publication) {
            $redirect = Redirect::query()->where('from_path', "/publikasi/{$slug}")->first();
            if ($redirect) {
                return redirect($redirect->to_path, $redirect->status_code);
            }

            abort(404);
        }

        return view('public.publications.show', [
            'publication' => $publication,
        ]);
    }

    public function download(string $slug): StreamedResponse
    {
        $publication = Publication::query()
            ->visible()
            ->with('fileMedia')
            ->where('slug', $slug)
            ->firstOrFail();

        $file = $publication->fileMedia;
        abort_unless($file !== null && $file->isPdf(), 404);

        $disk = Storage::disk($file->disk);
        abort_unless($disk->exists($file->path), 404);

        $publication->increment('download_count');

        $downloadName = $publication->slug.'.pdf';

        return $disk->response($file->path, $downloadName, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$downloadName}\"",
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
