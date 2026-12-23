<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProgramStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProgramRequest;
use App\Http\Requests\Admin\UpdateProgramRequest;
use App\Models\MediaAsset;
use App\Models\Program;
use App\Models\Redirect;
use App\Services\AuditLogger;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly AuditLogger $auditLogger,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Program::class);

        $query = Program::query()->latest();

        if ($request->filled('status') && ProgramStatus::tryFrom($request->string('status')->toString())) {
            $query->where('status', $request->string('status')->toString());
        }

        return view('admin.programs.index', [
            'programs' => $query->paginate(20)->withQueryString(),
            'statuses' => ProgramStatus::cases(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Program::class);

        return view('admin.programs.create', [
            'statuses' => ProgramStatus::cases(),
            'mediaAssets' => MediaAsset::query()->where('mime', 'like', 'image/%')->latest()->limit(50)->get(),
        ]);
    }

    public function store(StoreProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $program = Program::query()->create([
            'title' => $data['title'],
            'slug' => $this->resolveUniqueSlug($data['slug'] ?? $data['title']),
            'status' => ProgramStatus::from($data['status']),
            'location' => $data['location'] ?? null,
            'starts_on' => $data['starts_on'] ?? null,
            'ends_on' => $data['ends_on'] ?? null,
            'summary' => $data['summary'],
            'body' => $this->sanitizer->sanitize($data['body']),
            'objectives' => $data['objectives'] ?? null,
            'featured_media_id' => $data['featured_media_id'] ?? null,
            'is_published' => (bool) ($data['is_published'] ?? false),
        ]);

        $this->auditLogger->log('program.created', $request->user(), $program, [
            'slug' => $program->slug,
            'status' => $program->status->value,
        ]);

        return redirect()
            ->route('admin.programs.edit', $program)
            ->with('status', 'Program berhasil ditambahkan.');
    }

    public function edit(Program $program): View
    {
        $this->authorize('update', $program);

        $program->load('featuredMedia');

        return view('admin.programs.edit', [
            'program' => $program,
            'statuses' => ProgramStatus::cases(),
            'mediaAssets' => MediaAsset::query()->where('mime', 'like', 'image/%')->latest()->limit(50)->get(),
        ]);
    }

    public function update(UpdateProgramRequest $request, Program $program): RedirectResponse
    {
        $data = $request->validated();
        $oldSlug = $program->slug;
        $newSlug = $this->resolveUniqueSlug($data['slug'] ?? $data['title'], $program->getKey());

        $program->update([
            'title' => $data['title'],
            'slug' => $newSlug,
            'status' => ProgramStatus::from($data['status']),
            'location' => $data['location'] ?? null,
            'starts_on' => $data['starts_on'] ?? null,
            'ends_on' => $data['ends_on'] ?? null,
            'summary' => $data['summary'],
            'body' => $this->sanitizer->sanitize($data['body']),
            'objectives' => $data['objectives'] ?? null,
            'featured_media_id' => $data['featured_media_id'] ?? null,
            'is_published' => (bool) ($data['is_published'] ?? false),
        ]);

        if ($oldSlug !== $newSlug) {
            Redirect::query()->where('to_path', "/program/{$oldSlug}")->update(['to_path' => "/program/{$newSlug}"]);
            Redirect::query()->updateOrCreate(
                ['from_path' => "/program/{$oldSlug}"],
                ['to_path' => "/program/{$newSlug}", 'status_code' => 301]
            );
        }

        $this->auditLogger->log('program.updated', $request->user(), $program, [
            'slug' => $program->slug,
            'is_published' => $program->is_published,
        ]);

        return redirect()
            ->route('admin.programs.edit', $program)
            ->with('status', 'Program berhasil diperbarui.');
    }

    public function destroy(Request $request, Program $program): RedirectResponse
    {
        $this->authorize('delete', $program);

        $program->delete();
        $this->auditLogger->log('program.deleted', $request->user(), $program, ['slug' => $program->slug]);

        return redirect()
            ->route('admin.programs.index')
            ->with('status', 'Program berhasil dihapus.');
    }

    private function resolveUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'program';
        $slug = $base;
        $counter = 2;

        while (Program::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
