<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePartnerRequest;
use App\Http\Requests\Admin\UpdatePartnerRequest;
use App\Models\MediaAsset;
use App\Models\Partner;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function index(): View
    {
        $this->authorize('viewAny', Partner::class);

        return view('admin.partners.index', [
            'partners' => Partner::query()->with('logo')->orderBy('sort_order')->orderBy('name')->paginate(25),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Partner::class);

        return view('admin.partners.create', [
            'mediaAssets' => MediaAsset::query()->where('mime', 'like', 'image/%')->latest()->limit(50)->get(),
        ]);
    }

    public function store(StorePartnerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $approved = $request->boolean('is_approved');

        $partner = Partner::query()->create([
            'name' => $data['name'],
            'slug' => $this->resolveUniqueSlug($data['name']),
            'logo_media_id' => $data['logo_media_id'] ?? null,
            'website_url' => $data['website_url'] ?? null,
            'description' => $data['description'] ?? null,
            'approved_at' => $approved ? now() : null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        $this->auditLogger->log('partner.created', $request->user(), $partner, [
            'approved' => $approved,
        ]);

        return redirect()
            ->route('admin.partners.edit', $partner)
            ->with('status', 'Data mitra berhasil ditambahkan.');
    }

    public function edit(Partner $partner): View
    {
        $this->authorize('update', $partner);

        return view('admin.partners.edit', [
            'partner' => $partner->load('logo'),
            'mediaAssets' => MediaAsset::query()->where('mime', 'like', 'image/%')->latest()->limit(50)->get(),
        ]);
    }

    public function update(UpdatePartnerRequest $request, Partner $partner): RedirectResponse
    {
        $data = $request->validated();
        $approved = $request->boolean('is_approved');

        $partner->update([
            'name' => $data['name'],
            'slug' => $this->resolveUniqueSlug($data['name'], $partner->getKey()),
            'logo_media_id' => $data['logo_media_id'] ?? null,
            'website_url' => $data['website_url'] ?? null,
            'description' => $data['description'] ?? null,
            'approved_at' => $approved ? ($partner->approved_at ?? now()) : null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        $this->auditLogger->log('partner.updated', $request->user(), $partner, [
            'approved' => $approved,
        ]);

        return redirect()
            ->route('admin.partners.edit', $partner)
            ->with('status', 'Data mitra berhasil diperbarui.');
    }

    public function destroy(Request $request, Partner $partner): RedirectResponse
    {
        $this->authorize('delete', $partner);

        $partner->delete();
        $this->auditLogger->log('partner.deleted', $request->user(), $partner, ['name' => $partner->name]);

        return redirect()
            ->route('admin.partners.index')
            ->with('status', 'Data mitra berhasil dihapus.');
    }

    private function resolveUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'mitra';
        $slug = $base;
        $counter = 2;

        while (Partner::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
