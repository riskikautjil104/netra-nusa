<?php

namespace Tests\Feature\Admin;

use App\Enums\MediaConsentStatus;
use App\Enums\UserRole;
use App\Models\MediaAsset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaAssetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_valid_image_upload_is_stored_with_uuid_on_private_disk_and_audited(): void
    {
        $mediaManager = User::factory()->mediaManager()->create();
        $file = UploadedFile::fake()->image('kegiatan-pesisir.jpg', 120, 80);

        $response = $this->actingAs($mediaManager)->post('/admin/media', [
            'file' => $file,
            'alt_text' => 'Kegiatan pemantauan lamun di pesisir',
            'credit' => 'Dokumentasi Tim Lapangan',
            'consent_status' => MediaConsentStatus::Approved->value,
        ]);

        $asset = MediaAsset::query()->first();
        $this->assertNotNull($asset);
        $response->assertRedirect(route('admin.media.edit', $asset));

        $this->assertSame('local', $asset->disk);
        $this->assertSame('kegiatan-pesisir.jpg', $asset->original_name);
        $this->assertStringContainsString($asset->uuid.'.jpg', $asset->path);
        $this->assertSame('image/jpeg', $asset->mime);
        $this->assertSame(120, $asset->width);
        $this->assertSame(80, $asset->height);
        Storage::disk('local')->assertExists($asset->path);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $mediaManager->id,
            'action' => 'media.uploaded',
            'auditable_id' => $asset->id,
        ]);
    }

    public function test_valid_pdf_upload_succeeds(): void
    {
        $editor = User::factory()->editor()->create();
        $pdf = UploadedFile::fake()->createWithContent('laporan.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF");

        $this->actingAs($editor)->post('/admin/media', [
            'file' => $pdf,
            'alt_text' => 'Laporan tahunan ekologi laut',
            'credit' => 'NETRA NUSA',
            'consent_status' => MediaConsentStatus::NotApplicable->value,
        ])->assertRedirect();

        $asset = MediaAsset::query()->first();
        $this->assertNotNull($asset);
        $this->assertSame('application/pdf', $asset->mime);
        Storage::disk('local')->assertExists($asset->path);
    }

    public function test_dangerous_files_php_svg_double_extension_and_fake_mime_are_rejected(): void
    {
        $user = User::factory()->mediaManager()->create();

        $phpFile = UploadedFile::fake()->createWithContent('shell.php', '<?php echo "pwn"; ?>');
        $this->actingAs($user)->post('/admin/media', [
            'file' => $phpFile,
            'alt_text' => 'Test',
            'credit' => 'Test',
            'consent_status' => MediaConsentStatus::Pending->value,
        ])->assertSessionHasErrors('file');

        $svgFile = UploadedFile::fake()->createWithContent('vektor.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');
        $this->actingAs($user)->post('/admin/media', [
            'file' => $svgFile,
            'alt_text' => 'Test',
            'credit' => 'Test',
            'consent_status' => MediaConsentStatus::Pending->value,
        ])->assertSessionHasErrors('file');

        $doubleExt = UploadedFile::fake()->image('shell.php.jpg', 50, 50);
        $this->actingAs($user)->post('/admin/media', [
            'file' => $doubleExt,
            'alt_text' => 'Test',
            'credit' => 'Test',
            'consent_status' => MediaConsentStatus::Pending->value,
        ])->assertSessionHasErrors('file');

        $fakeJpg = UploadedFile::fake()->createWithContent('palsu.jpg', '<?php phpinfo(); ?>');
        $this->actingAs($user)->post('/admin/media', [
            'file' => $fakeJpg,
            'alt_text' => 'Test',
            'credit' => 'Test',
            'consent_status' => MediaConsentStatus::Pending->value,
        ])->assertSessionHasErrors('file');

        $this->assertSame(0, MediaAsset::query()->count());
    }

    public function test_oversized_image_and_pdf_are_rejected(): void
    {
        $user = User::factory()->mediaManager()->create();

        // Image > 5 MB (5120 KB)
        $oversizedImage = UploadedFile::fake()->create('besar.jpg', 5200, 'image/jpeg');
        $this->actingAs($user)->post('/admin/media', [
            'file' => $oversizedImage,
            'alt_text' => 'Foto besar',
            'credit' => 'Tim',
            'consent_status' => MediaConsentStatus::Pending->value,
        ])->assertSessionHasErrors('file');

        // PDF > 20 MB (20480 KB)
        $oversizedPdf = UploadedFile::fake()->create('besar.pdf', 21000, 'application/pdf');
        $this->actingAs($user)->post('/admin/media', [
            'file' => $oversizedPdf,
            'alt_text' => 'PDF besar',
            'credit' => 'Tim',
            'consent_status' => MediaConsentStatus::NotApplicable->value,
        ])->assertSessionHasErrors('file');

        $this->assertSame(0, MediaAsset::query()->count());
    }

    public function test_metadata_alt_text_credit_and_consent_status_are_required(): void
    {
        $user = User::factory()->mediaManager()->create();
        $file = UploadedFile::fake()->image('foto.png', 40, 40);

        $this->actingAs($user)->post('/admin/media', [
            'file' => $file,
            'alt_text' => '',
            'credit' => '',
            'consent_status' => '',
        ])->assertSessionHasErrors(['alt_text', 'credit', 'consent_status']);
    }

    public function test_writer_can_only_access_own_media_and_guests_are_blocked(): void
    {
        $writerA = User::factory()->withRole(UserRole::Writer)->create();
        $writerB = User::factory()->withRole(UserRole::Writer)->create();
        $file = UploadedFile::fake()->image('milik-a.png', 40, 40);

        $this->actingAs($writerA)->post('/admin/media', [
            'file' => $file,
            'alt_text' => 'Foto milik penulis A',
            'credit' => 'Penulis A',
            'consent_status' => MediaConsentStatus::Pending->value,
        ])->assertRedirect();

        $asset = MediaAsset::query()->firstOrFail();

        $this->post('/logout');
        $this->get(route('admin.media.file', $asset))->assertRedirect('/login');

        $this->actingAs($writerA)->get(route('admin.media.file', $asset))->assertOk();
        $this->actingAs($writerA)->get(route('admin.media.edit', $asset))->assertOk();
        $this->actingAs($writerA)->put(route('admin.media.update', $asset), [
            'alt_text' => 'Foto milik penulis A diperbarui',
            'credit' => 'Penulis A',
            'consent_status' => MediaConsentStatus::Approved->value,
        ])->assertRedirect(route('admin.media.edit', $asset));
        $this->actingAs($writerB)->get(route('admin.media.file', $asset))->assertForbidden();
        $this->actingAs($writerB)->get(route('admin.media.edit', $asset))->assertForbidden();
        $this->actingAs($writerB)->delete(route('admin.media.destroy', $asset))->assertForbidden();
    }
}
