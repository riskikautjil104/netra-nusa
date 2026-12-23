<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MediaConsentStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMediaAssetRequest;
use App\Http\Requests\Admin\UpdateMediaAssetRequest;
use App\Models\MediaAsset;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaAssetController extends Controller
{
    public function __construct(private readonly MediaService $mediaService) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', MediaAsset::class);

        $user = $request->user();
        $query = MediaAsset::query()->with('uploader')->latest();

        if ($user->hasRole(UserRole::Writer) && ! $user->hasRole(UserRole::Superadmin, UserRole::InstitutionAdmin, UserRole::Editor, UserRole::MediaManager)) {
            $query->where('uploaded_by', $user->getKey());
        }

        if ($request->filled('consent_status') && MediaConsentStatus::tryFrom($request->string('consent_status')->toString())) {
            $query->where('consent_status', $request->string('consent_status')->toString());
        }

        return view('admin.media.index', [
            'mediaAssets' => $query->paginate(20)->withQueryString(),
            'consentStatuses' => MediaConsentStatus::cases(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', MediaAsset::class);

        return view('admin.media.create', [
            'consentStatuses' => MediaConsentStatus::cases(),
        ]);
    }

    public function store(StoreMediaAssetRequest $request): RedirectResponse
    {
        $mediaAsset = $this->mediaService->store(
            $request->file('file'),
            $request->safe()->except('file'),
            $request->user()
        );

        return redirect()
            ->route('admin.media.edit', $mediaAsset)
            ->with('status', 'Berkas media berhasil diunggah dan diproses secara aman.');
    }

    public function edit(MediaAsset $media): View
    {
        $this->authorize('update', $media);

        return view('admin.media.edit', [
            'mediaAsset' => $media,
            'consentStatuses' => MediaConsentStatus::cases(),
        ]);
    }

    public function update(UpdateMediaAssetRequest $request, MediaAsset $media): RedirectResponse
    {
        $this->mediaService->updateMetadata($media, $request->validated(), $request->user());

        return redirect()
            ->route('admin.media.edit', $media)
            ->with('status', 'Metadata media dan visibilitas galeri berhasil diperbarui.');
    }

    public function file(MediaAsset $media): StreamedResponse
    {
        $this->authorize('view', $media);

        $disk = Storage::disk($media->disk);
        abort_unless($disk->exists($media->path), 404);

        $disposition = $media->isImage() ? 'inline' : 'attachment';

        return $disk->response($media->path, $media->original_name, [
            'Content-Type' => $media->mime,
            'Content-Disposition' => "{$disposition}; filename=\"{$media->uuid}.".(pathinfo($media->path, PATHINFO_EXTENSION) ?: 'bin').'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroy(Request $request, MediaAsset $media): RedirectResponse
    {
        $this->authorize('delete', $media);

        $this->mediaService->delete($media, $request->user());

        return redirect()
            ->route('admin.media.index')
            ->with('status', 'Berkas media berhasil dihapus dari daftar.');
    }
}
