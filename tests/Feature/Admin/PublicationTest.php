<?php

namespace Tests\Feature\Admin;

use App\Enums\ContentStatus;
use App\Enums\MediaConsentStatus;
use App\Enums\UserRole;
use App\Models\MediaAsset;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_publication_cannot_be_published_without_pdf_file_and_writer_is_forbidden(): void
    {
        $writer = User::factory()->withRole(UserRole::Writer)->create();
        $editor = User::factory()->editor()->create();

        $this->actingAs($writer)->get('/admin/publications')->assertForbidden();

        $this->actingAs($editor)->post('/admin/publications', [
            'title' => 'Laporan Tahunan 2025',
            'type' => 'Laporan tahunan',
            'year' => 2025,
            'language' => 'Indonesia',
            'status' => ContentStatus::Published->value,
        ])->assertSessionHasErrors('file_media_id');
    }

    public function test_published_publication_can_be_viewed_and_downloaded_while_draft_is_hidden(): void
    {
        Storage::fake('local');

        $instAdmin = User::factory()->institutionAdmin()->create();
        $pdf = UploadedFile::fake()->createWithContent('laporan-2025.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF");

        $this->actingAs($instAdmin)->post('/admin/media', [
            'file' => $pdf,
            'alt_text' => 'Laporan tahunan ekologi laut 2025',
            'credit' => 'NETRA NUSA',
            'consent_status' => MediaConsentStatus::NotApplicable->value,
        ])->assertRedirect();

        $media = MediaAsset::query()->firstOrFail();

        $this->actingAs($instAdmin)->post('/admin/publications', [
            'title' => 'Laporan Tahunan NETRA NUSA 2025',
            'slug' => 'laporan-tahunan-2025',
            'type' => 'Laporan tahunan',
            'year' => 2025,
            'authors' => 'Tim Riset NETRA NUSA',
            'summary' => 'Ringkasan kegiatan pemantauan ekosistem laut sepanjang tahun 2025.',
            'language' => 'Indonesia',
            'file_media_id' => $media->id,
            'license' => 'CC BY-NC 4.0',
            'status' => ContentStatus::Draft->value,
        ])->assertRedirect();

        $publication = Publication::query()->firstOrFail();

        $this->post('/logout');

        // Draft -> tidak bisa diakses atau diunduh publik
        $this->get('/publikasi/laporan-tahunan-2025')->assertNotFound();
        $this->get('/publikasi/laporan-tahunan-2025/unduh')->assertNotFound();

        // Terbitkan
        $this->actingAs($instAdmin)->put(route('admin.publications.update', $publication), [
            'title' => 'Laporan Tahunan NETRA NUSA 2025',
            'slug' => 'laporan-tahunan-2025',
            'type' => 'Laporan tahunan',
            'year' => 2025,
            'authors' => 'Tim Riset NETRA NUSA',
            'summary' => 'Ringkasan kegiatan pemantauan ekosistem laut sepanjang tahun 2025.',
            'language' => 'Indonesia',
            'file_media_id' => $media->id,
            'license' => 'CC BY-NC 4.0',
            'status' => ContentStatus::Published->value,
        ])->assertRedirect();

        $this->post('/logout');

        $this->get('/publikasi')
            ->assertOk()
            ->assertSee('Laporan Tahunan NETRA NUSA 2025');

        $this->get('/publikasi/laporan-tahunan-2025')
            ->assertOk()
            ->assertSee('CC BY-NC 4.0');

        $download = $this->get('/publikasi/laporan-tahunan-2025/unduh');
        $download->assertOk();
        $download->assertHeader('Content-Type', 'application/pdf');
        $this->assertSame(1, $publication->fresh()->download_count);
    }
}
