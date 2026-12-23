<?php

namespace App\Http\Controllers\Public;

use App\Enums\MediaConsentStatus;
use App\Http\Controllers\Controller;
use App\Models\MediaAsset;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $mediaAssets = MediaAsset::query()
            ->where('is_published', true)
            ->where('mime', 'like', 'image/%')
            ->whereIn('consent_status', [
                MediaConsentStatus::Approved->value,
                MediaConsentStatus::NotApplicable->value,
            ])
            ->latest()
            ->paginate(18);

        return view('public.gallery.index', [
            'mediaAssets' => $mediaAssets,
        ]);
    }
}
