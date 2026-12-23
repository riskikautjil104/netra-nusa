<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\MediaAsset;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function show(MediaAsset $media): StreamedResponse
    {
        abort_unless($media->isImage() && $media->consent_status->allowsPublicDisplay(), 404);

        $disk = Storage::disk($media->disk);
        abort_unless($disk->exists($media->path), 404);

        $extension = pathinfo($media->path, PATHINFO_EXTENSION) ?: 'jpg';

        return $disk->response($media->path, "{$media->uuid}.{$extension}", [
            'Content-Type' => $media->mime,
            'Content-Disposition' => "inline; filename=\"{$media->uuid}.{$extension}\"",
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
