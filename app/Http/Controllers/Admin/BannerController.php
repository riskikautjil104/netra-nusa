<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBannerRequest;
use App\Http\Requests\Admin\UpdateBannerRequest;
use App\Models\Banner;
use App\Models\MediaAsset;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function index(): View
    {
        $this->authorize('viewAny', Banner::class);

        return view('admin.banners.index', [
            'banners' => Banner::query()->with('media')->orderBy('sort_order')->orderByDesc('id')->paginate(20),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Banner::class);

        return view('admin.banners.create', [
            'mediaAssets' => MediaAsset::query()->where('mime', 'like', 'image/%')->latest()->limit(50)->get(),
        ]);
    }

    public function store(StoreBannerRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $banner = Banner::query()->create([
            'eyebrow' => $data['eyebrow'] ?? null,
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'media_id' => $data['media_id'] ?? null,
            'cta_label' => $data['cta_label'] ?? null,
            'cta_url' => $data['cta_url'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->auditLogger->log('banner.created', $request->user(), $banner, [
            'is_active' => $banner->is_active,
        ], $request);

        return redirect()
            ->route('admin.banners.edit', $banner)
            ->with('status', 'Banner beranda berhasil ditambahkan.');
    }

    public function edit(Banner $banner): View
    {
        $this->authorize('update', $banner);

        return view('admin.banners.edit', [
            'banner' => $banner->load('media'),
            'mediaAssets' => MediaAsset::query()->where('mime', 'like', 'image/%')->latest()->limit(50)->get(),
        ]);
    }

    public function update(UpdateBannerRequest $request, Banner $banner): RedirectResponse
    {
        $data = $request->validated();

        $banner->update([
            'eyebrow' => $data['eyebrow'] ?? null,
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'media_id' => $data['media_id'] ?? null,
            'cta_label' => $data['cta_label'] ?? null,
            'cta_url' => $data['cta_url'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->auditLogger->log('banner.updated', $request->user(), $banner, [
            'is_active' => $banner->is_active,
        ], $request);

        return redirect()
            ->route('admin.banners.edit', $banner)
            ->with('status', 'Banner beranda berhasil diperbarui.');
    }

    public function destroy(Request $request, Banner $banner): RedirectResponse
    {
        $this->authorize('delete', $banner);

        $banner->delete();
        $this->auditLogger->log('banner.deleted', $request->user(), $banner, [], $request);

        return redirect()
            ->route('admin.banners.index')
            ->with('status', 'Banner beranda berhasil dihapus.');
    }
}
