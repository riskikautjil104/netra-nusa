<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAboutSectionRequest;
use App\Http\Requests\Admin\UpdateAboutSectionRequest;
use App\Models\AboutSection;
use App\Models\Redirect;
use App\Services\AuditLogger;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AboutSectionController extends Controller
{
    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly AuditLogger $auditLogger,
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', AboutSection::class);

        return view('admin.about.index', [
            'sections' => AboutSection::query()->orderBy('sort_order')->orderBy('title')->paginate(25),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', AboutSection::class);

        return view('admin.about.create');
    }

    public function store(StoreAboutSectionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $section = AboutSection::query()->create([
            'title' => $data['title'],
            'slug' => $this->resolveUniqueSlug($data['slug'] ?? $data['title']),
            'body' => $this->sanitizer->sanitize($data['body']),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ]);

        $this->auditLogger->log('about_section.created', $request->user(), $section, [
            'slug' => $section->slug,
            'is_published' => $section->is_published,
        ]);

        return redirect()
            ->route('admin.about.edit', $section)
            ->with('status', 'Bagian Tentang Lembaga berhasil ditambahkan.');
    }

    public function edit(AboutSection $about): View
    {
        $this->authorize('update', $about);

        return view('admin.about.edit', [
            'section' => $about,
        ]);
    }

    public function update(UpdateAboutSectionRequest $request, AboutSection $about): RedirectResponse
    {
        $data = $request->validated();
        $oldSlug = $about->slug;
        $newSlug = $this->resolveUniqueSlug($data['slug'] ?? $data['title'], $about->getKey());

        $about->update([
            'title' => $data['title'],
            'slug' => $newSlug,
            'body' => $this->sanitizer->sanitize($data['body']),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ]);

        if ($oldSlug !== $newSlug) {
            Redirect::query()->where('to_path', "/tentang/{$oldSlug}")->update(['to_path' => "/tentang/{$newSlug}"]);
            Redirect::query()->updateOrCreate(
                ['from_path' => "/tentang/{$oldSlug}"],
                ['to_path' => "/tentang/{$newSlug}", 'status_code' => 301]
            );
        }

        $this->auditLogger->log('about_section.updated', $request->user(), $about, [
            'slug' => $about->slug,
            'is_published' => $about->is_published,
        ]);

        return redirect()
            ->route('admin.about.edit', $about)
            ->with('status', 'Bagian Tentang Lembaga berhasil diperbarui.');
    }

    public function destroy(Request $request, AboutSection $about): RedirectResponse
    {
        $this->authorize('delete', $about);

        $about->delete();
        $this->auditLogger->log('about_section.deleted', $request->user(), $about, ['slug' => $about->slug]);

        return redirect()
            ->route('admin.about.index')
            ->with('status', 'Bagian Tentang Lembaga berhasil dihapus.');
    }

    private function resolveUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'tentang';
        $slug = $base;
        $counter = 2;

        while (AboutSection::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
