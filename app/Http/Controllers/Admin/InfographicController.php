<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreInfographicRequest;
use App\Http\Requests\Admin\UpdateInfographicRequest;
use App\Models\Infographic;
use App\Models\MediaAsset;
use App\Models\Redirect;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InfographicController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function index(): View
    {
        $this->authorize('viewAny', Infographic::class);

        return view('admin.infographics.index', [
            'infographics' => Infographic::query()->with('media')->latest()->paginate(20),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Infographic::class);

        return view('admin.infographics.create', [
            'categories' => Infographic::CATEGORIES,
            'mediaAssets' => MediaAsset::query()->where('mime', 'like', 'image/%')->latest()->limit(50)->get(),
        ]);
    }

    public function store(StoreInfographicRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $targetStatus = ContentStatus::from($data['status']);

        $infographic = new Infographic([
            'title' => $data['title'],
            'slug' => $this->resolveUniqueSlug($data['slug'] ?? $data['title']),
            'category' => $data['category'] ?? null,
            'summary' => $data['summary'] ?? null,
            'media_id' => $data['media_id'] ?? null,
            'alt_text' => $data['alt_text'],
            'data_period' => $data['data_period'] ?? null,
            'source_name' => $data['source_name'] ?? null,
            'source_url' => $data['source_url'] ?? null,
            'methodology_note' => $data['methodology_note'] ?? null,
            'creator_credit' => $data['creator_credit'] ?? null,
        ]);

        $infographic->status = $targetStatus;
        $infographic->author_id = $request->user()->getKey();
        if ($targetStatus === ContentStatus::Published) {
            $infographic->published_at = now();
        }
        $infographic->save();

        $this->auditLogger->log('infographic.created', $request->user(), $infographic, [
            'slug' => $infographic->slug,
            'status' => $infographic->status->value,
        ]);

        return redirect()
            ->route('admin.infographics.edit', $infographic)
            ->with('status', 'Infografis berhasil disimpan.');
    }

    public function edit(Infographic $infographic): View
    {
        $this->authorize('update', $infographic);

        $infographic->load('media');

        return view('admin.infographics.edit', [
            'infographic' => $infographic,
            'categories' => Infographic::CATEGORIES,
            'mediaAssets' => MediaAsset::query()->where('mime', 'like', 'image/%')->latest()->limit(50)->get(),
        ]);
    }

    public function update(UpdateInfographicRequest $request, Infographic $infographic): RedirectResponse
    {
        $data = $request->validated();
        $oldSlug = $infographic->slug;
        $newSlug = $this->resolveUniqueSlug($data['slug'] ?? $data['title'], $infographic->getKey());
        $targetStatus = ContentStatus::from($data['status']);

        $infographic->fill([
            'title' => $data['title'],
            'slug' => $newSlug,
            'category' => $data['category'] ?? null,
            'summary' => $data['summary'] ?? null,
            'media_id' => $data['media_id'] ?? null,
            'alt_text' => $data['alt_text'],
            'data_period' => $data['data_period'] ?? null,
            'source_name' => $data['source_name'] ?? null,
            'source_url' => $data['source_url'] ?? null,
            'methodology_note' => $data['methodology_note'] ?? null,
            'creator_credit' => $data['creator_credit'] ?? null,
        ]);

        $infographic->status = $targetStatus;
        if ($targetStatus === ContentStatus::Published && $infographic->published_at === null) {
            $infographic->published_at = now();
        }
        $infographic->save();

        if ($oldSlug !== $newSlug) {
            Redirect::query()->where('to_path', "/infografis/{$oldSlug}")->update(['to_path' => "/infografis/{$newSlug}"]);
            Redirect::query()->updateOrCreate(
                ['from_path' => "/infografis/{$oldSlug}"],
                ['to_path' => "/infografis/{$newSlug}", 'status_code' => 301]
            );
        }

        $this->auditLogger->log('infographic.updated', $request->user(), $infographic, [
            'slug' => $infographic->slug,
            'status' => $infographic->status->value,
        ]);

        return redirect()
            ->route('admin.infographics.edit', $infographic)
            ->with('status', 'Infografis berhasil diperbarui.');
    }

    public function destroy(Request $request, Infographic $infographic): RedirectResponse
    {
        $this->authorize('delete', $infographic);

        $infographic->delete();
        $this->auditLogger->log('infographic.deleted', $request->user(), $infographic, ['slug' => $infographic->slug]);

        return redirect()
            ->route('admin.infographics.index')
            ->with('status', 'Infografis berhasil dihapus.');
    }

    private function resolveUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'infografis';
        $slug = $base;
        $counter = 2;

        while (Infographic::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
