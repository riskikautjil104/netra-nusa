<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\MediaAsset;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function show(Request $request, MediaAsset $media): StreamedResponse|Response
    {
        abort_unless($media->isImage() && $media->consent_status->allowsPublicDisplay(), 404);

        $disk = Storage::disk($media->disk);
        abort_unless($disk->exists($media->path), 404);

        $extension = pathinfo($media->path, PATHINFO_EXTENSION) ?: 'jpg';
        $lastModified = $media->updated_at ?? now();
        $etag = '"'.sha1($media->uuid.'|'.$lastModified->timestamp.'|'.$media->size_bytes).'"';

        $probe = response('', 200, [
            'ETag' => $etag,
            'Last-Modified' => $lastModified->toRfc7231String(),
            'Cache-Control' => 'public, max-age=604800',
        ]);

        if ($probe->isNotModified($request)) {
            return $probe;
        }

        return $disk->response($media->path, "{$media->uuid}.{$extension}", [
            'Content-Type' => $media->mime,
            'Content-Disposition' => "inline; filename=\"{$media->uuid}.{$extension}\"",
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'public, max-age=604800',
            'ETag' => $etag,
            'Last-Modified' => $lastModified->toRfc7231String(),
        ]);
    }
}
