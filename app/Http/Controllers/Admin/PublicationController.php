<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePublicationRequest;
use App\Http\Requests\Admin\UpdatePublicationRequest;
use App\Models\MediaAsset;
use App\Models\Publication;
use App\Models\Redirect;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicationController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function index(): View
    {
        $this->authorize('viewAny', Publication::class);

        return view('admin.publications.index', [
            'publications' => Publication::query()->with('fileMedia')->latest()->paginate(20),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Publication::class);

        return view('admin.publications.create', [
            'types' => Publication::TYPES,
            'pdfAssets' => MediaAsset::query()->where('mime', 'application/pdf')->latest()->limit(50)->get(),
            'imageAssets' => MediaAsset::query()->where('mime', 'like', 'image/%')->latest()->limit(50)->get(),
        ]);
    }

    public function store(StorePublicationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $targetStatus = ContentStatus::from($data['status']);

        $publication = new Publication([
            'title' => $data['title'],
            'slug' => $this->resolveUniqueSlug($data['slug'] ?? $data['title']),
            'type' => $data['type'],
            'year' => (int) $data['year'],
            'authors' => $data['authors'] ?? null,
            'summary' => $data['summary'] ?? null,
            'language' => $data['language'],
            'file_media_id' => $data['file_media_id'] ?? null,
            'cover_media_id' => $data['cover_media_id'] ?? null,
            'identifier' => $data['identifier'] ?? null,
            'license' => $data['license'] ?? null,
        ]);

        $publication->status = $targetStatus;
        $publication->author_id = $request->user()->getKey();
        if ($targetStatus === ContentStatus::Published) {
            $publication->published_at = now();
        }
        $publication->save();

        $this->auditLogger->log('publication.created', $request->user(), $publication, [
            'slug' => $publication->slug,
            'status' => $publication->status->value,
        ]);

        return redirect()
            ->route('admin.publications.edit', $publication)
            ->with('status', 'Publikasi berhasil disimpan.');
    }

    public function edit(Publication $publication): View
    {
        $this->authorize('update', $publication);

        $publication->load(['fileMedia', 'coverMedia']);

        return view('admin.publications.edit', [
            'publication' => $publication,
            'types' => Publication::TYPES,
            'pdfAssets' => MediaAsset::query()->where('mime', 'application/pdf')->latest()->limit(50)->get(),
            'imageAssets' => MediaAsset::query()->where('mime', 'like', 'image/%')->latest()->limit(50)->get(),
        ]);
    }

    public function update(UpdatePublicationRequest $request, Publication $publication): RedirectResponse
    {
        $data = $request->validated();
        $oldSlug = $publication->slug;
        $newSlug = $this->resolveUniqueSlug($data['slug'] ?? $data['title'], $publication->getKey());
        $targetStatus = ContentStatus::from($data['status']);

        $publication->fill([
            'title' => $data['title'],
            'slug' => $newSlug,
            'type' => $data['type'],
            'year' => (int) $data['year'],
            'authors' => $data['authors'] ?? null,
            'summary' => $data['summary'] ?? null,
            'language' => $data['language'],
            'file_media_id' => $data['file_media_id'] ?? null,
            'cover_media_id' => $data['cover_media_id'] ?? null,
            'identifier' => $data['identifier'] ?? null,
            'license' => $data['license'] ?? null,
        ]);

        $publication->status = $targetStatus;
        if ($targetStatus === ContentStatus::Published && $publication->published_at === null) {
            $publication->published_at = now();
        }
        $publication->save();

        if ($oldSlug !== $newSlug) {
            Redirect::query()->where('to_path', "/publikasi/{$oldSlug}")->update(['to_path' => "/publikasi/{$newSlug}"]);
            Redirect::query()->updateOrCreate(
                ['from_path' => "/publikasi/{$oldSlug}"],
                ['to_path' => "/publikasi/{$newSlug}", 'status_code' => 301]
            );
        }

        $this->auditLogger->log('publication.updated', $request->user(), $publication, [
            'slug' => $publication->slug,
            'status' => $publication->status->value,
        ]);

        return redirect()
            ->route('admin.publications.edit', $publication)
            ->with('status', 'Publikasi berhasil diperbarui.');
    }

    public function destroy(Request $request, Publication $publication): RedirectResponse
    {
        $this->authorize('delete', $publication);

        $publication->delete();
        $this->auditLogger->log('publication.deleted', $request->user(), $publication, ['slug' => $publication->slug]);

        return redirect()
            ->route('admin.publications.index')
            ->with('status', 'Publikasi berhasil dihapus.');
    }

    private function resolveUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'publikasi';
        $slug = $base;
        $counter = 2;

        while (Publication::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
