<?php

namespace App\Services;

use App\Enums\MediaConsentStatus;
use App\Models\MediaAsset;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class MediaService
{
    public const MAX_IMAGE_BYTES = 5 * 1024 * 1024; // 5 MB

    public const MAX_PDF_BYTES = 20 * 1024 * 1024; // 20 MB

    public const MAX_IMAGE_DIMENSION = 8000;

    /**
     * @var array<string, string>
     */
    private const MIME_TO_EXTENSION = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'application/pdf' => 'pdf',
    ];

    /**
     * @var array<string, list<string>>
     */
    private const MIME_ALLOWED_CLIENT_EXTENSIONS = [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png' => ['png'],
        'image/webp' => ['webp'],
        'application/pdf' => ['pdf'],
    ];

    /**
     * @var list<string>
     */
    private const DANGEROUS_SEGMENTS = [
        'php', 'phtml', 'phar', 'pl', 'py', 'rb', 'sh', 'cgi',
        'exe', 'js', 'mjs', 'html', 'htm', 'svg', 'svgz', 'asp', 'aspx', 'jsp',
    ];

    public function __construct(private readonly AuditLogger $auditLogger) {}

    /**
     * @param  array{alt_text: string, caption?: ?string, credit: string, source?: ?string, license?: ?string, consent_status: string, is_published?: bool|int|string|null}  $metadata
     */
    public function store(UploadedFile $file, array $metadata, User $uploader): MediaAsset
    {
        $originalName = $this->sanitizeOriginalName($file->getClientOriginalName());
        $clientExtension = strtolower($file->getClientOriginalExtension());

        $this->assertSafeFilename($originalName, $clientExtension);

        $realPath = $file->getRealPath();
        if (! $realPath || ! is_file($realPath)) {
            $this->failUpload('Berkas unggahan tidak dapat dibaca.');
        }

        $detectedMime = $this->detectMimeFromBytes($realPath);
        if (! isset(self::MIME_TO_EXTENSION[$detectedMime])) {
            $this->failUpload('Tipe berkas tidak diizinkan. Hanya JPG, PNG, WebP, dan PDF yang diterima.');
        }

        if (! in_array($clientExtension, self::MIME_ALLOWED_CLIENT_EXTENSIONS[$detectedMime], true)) {
            $this->failUpload('Ekstensi berkas tidak sesuai dengan isi berkas sebenarnya.');
        }

        $rawBytes = file_get_contents($realPath);
        if ($rawBytes === false || $rawBytes === '') {
            $this->failUpload('Berkas kosong atau gagal dibaca.');
        }

        $canonicalExtension = self::MIME_TO_EXTENSION[$detectedMime];
        $width = null;
        $height = null;

        if ($detectedMime === 'application/pdf') {
            if (strlen($rawBytes) > self::MAX_PDF_BYTES) {
                $this->failUpload('Ukuran PDF melebihi batas maksimal 20 MB.');
            }
            if (! str_starts_with(ltrim($rawBytes), '%PDF-')) {
                $this->failUpload('Berkas PDF tidak valid.');
            }
            $processedBytes = $rawBytes;
        } else {
            if (strlen($rawBytes) > self::MAX_IMAGE_BYTES) {
                $this->failUpload('Ukuran gambar melebihi batas maksimal 5 MB.');
            }
            [$processedBytes, $width, $height] = $this->reencodeImageAndStripExif($rawBytes, $detectedMime);
        }

        $uuid = (string) Str::uuid();
        $disk = 'local';
        $path = sprintf('media/%s/%s/%s.%s', now()->format('Y'), now()->format('m'), $uuid, $canonicalExtension);

        Storage::disk($disk)->put($path, $processedBytes);

        try {
            return DB::transaction(function () use (
                $uuid,
                $disk,
                $path,
                $originalName,
                $detectedMime,
                $processedBytes,
                $width,
                $height,
                $metadata,
                $uploader
            ): MediaAsset {
                $asset = new MediaAsset([
                    'alt_text' => $metadata['alt_text'],
                    'caption' => $metadata['caption'] ?? null,
                    'credit' => $metadata['credit'],
                    'source' => $metadata['source'] ?? null,
                    'license' => $metadata['license'] ?? null,
                    'consent_status' => MediaConsentStatus::from($metadata['consent_status']),
                ]);

                $asset->uuid = $uuid;
                $asset->disk = $disk;
                $asset->path = $path;
                $asset->original_name = $originalName;
                $asset->mime = $detectedMime;
                $asset->size = strlen($processedBytes);
                $asset->width = $width;
                $asset->height = $height;
                $asset->is_published = false;
                $asset->uploaded_by = $uploader->getKey();
                $asset->save();

                $this->auditLogger->log('media.uploaded', $uploader, $asset, [
                    'mime' => $asset->mime,
                    'size' => $asset->size,
                    'consent_status' => $asset->consent_status->value,
                ]);

                return $asset;
            });
        } catch (Throwable $e) {
            Storage::disk($disk)->delete($path);
            throw $e;
        }
    }

    /**
     * @param  array{alt_text: string, caption?: ?string, credit: string, source?: ?string, license?: ?string, consent_status: string, is_published?: bool|int|string|null}  $metadata
     */
    public function updateMetadata(MediaAsset $mediaAsset, array $metadata, User $actor): MediaAsset
    {
        $mediaAsset->fill([
            'alt_text' => $metadata['alt_text'],
            'caption' => $metadata['caption'] ?? null,
            'credit' => $metadata['credit'],
            'source' => $metadata['source'] ?? null,
            'license' => $metadata['license'] ?? null,
            'consent_status' => MediaConsentStatus::from($metadata['consent_status']),
            'is_published' => array_key_exists('is_published', $metadata)
                ? (bool) $metadata['is_published']
                : $mediaAsset->is_published,
        ]);
        $mediaAsset->save();

        $this->auditLogger->log('media.updated', $actor, $mediaAsset, [
            'consent_status' => $mediaAsset->consent_status->value,
            'is_published' => $mediaAsset->is_published,
        ]);

        return $mediaAsset;
    }

    public function delete(MediaAsset $mediaAsset, User $actor): void
    {
        DB::transaction(function () use ($mediaAsset, $actor): void {
            $mediaAsset->delete();

            $this->auditLogger->log('media.deleted', $actor, $mediaAsset, [
                'uuid' => $mediaAsset->uuid,
            ]);
        });
    }

    private function detectMimeFromBytes(string $realPath): string
    {
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($realPath);

        return is_string($mime) ? strtolower($mime) : '';
    }

    private function assertSafeFilename(string $originalName, string $clientExtension): void
    {
        if (! in_array($clientExtension, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)) {
            $this->failUpload('Ekstensi berkas tidak diizinkan. Gunakan JPG, PNG, WebP, atau PDF.');
        }

        $segments = explode('.', strtolower($originalName));
        if (count($segments) > 2) {
            foreach (array_slice($segments, 0, -1) as $segment) {
                if (in_array($segment, self::DANGEROUS_SEGMENTS, true)) {
                    $this->failUpload('Nama berkas mengandung ekstensi ganda yang tidak diizinkan.');
                }
            }
        }
    }

    private function sanitizeOriginalName(string $name): string
    {
        $base = basename($name);
        $clean = preg_replace('/[^\w.\-\s]/u', '_', $base) ?? 'upload';

        return mb_substr($clean, 0, 200);
    }

    /**
     * Re-encode image with GD to strip EXIF/GPS/XMP metadata and verify dimensions.
     *
     * @return array{0: string, 1: int, 2: int}
     */
    private function reencodeImageAndStripExif(string $rawBytes, string $mime): array
    {
        $info = @getimagesizefromstring($rawBytes);
        if ($info === false || empty($info[0]) || empty($info[1])) {
            $this->failUpload('Berkas gambar rusak atau tidak dapat diproses.');
        }

        $width = (int) $info[0];
        $height = (int) $info[1];

        if ($width < 1 || $height < 1 || $width > self::MAX_IMAGE_DIMENSION || $height > self::MAX_IMAGE_DIMENSION) {
            $this->failUpload('Dimensi gambar melebihi batas maksimal 8000x8000 piksel.');
        }

        $source = @imagecreatefromstring($rawBytes);
        if ($source === false) {
            $this->failUpload('Gagal memproses gambar. Pastikan format JPG, PNG, atau WebP valid.');
        }

        $canvas = imagecreatetruecolor($width, $height);
        if ($canvas === false) {
            imagedestroy($source);
            $this->failUpload('Gagal menyiapkan kanvas gambar.');
        }

        if (in_array($mime, ['image/png', 'image/webp'], true)) {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
            if ($transparent !== false) {
                imagefilledrectangle($canvas, 0, 0, $width, $height, $transparent);
            }
        }

        imagecopy($canvas, $source, 0, 0, 0, 0, $width, $height);
        imagedestroy($source);

        ob_start();
        $encoded = match ($mime) {
            'image/jpeg' => imagejpeg($canvas, null, 88),
            'image/png' => imagepng($canvas, null, 6),
            'image/webp' => imagewebp($canvas, null, 88),
            default => false,
        };
        $output = ob_get_clean();
        imagedestroy($canvas);

        if (! $encoded || ! is_string($output) || $output === '') {
            $this->failUpload('Gagal mengonversi ulang gambar.');
        }

        return [$output, $width, $height];
    }

    private function failUpload(string $message): never
    {
        throw ValidationException::withMessages([
            'file' => $message,
        ]);
    }
}
