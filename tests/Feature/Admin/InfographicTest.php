<?php

namespace Tests\Feature\Admin;

use App\Enums\ContentStatus;
use App\Enums\MediaConsentStatus;
use App\Enums\UserRole;
use App\Models\Infographic;
use App\Models\MediaAsset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InfographicTest extends TestCase
{
    use RefreshDatabase;

    public function test_infographic_cannot_be_published_without_media_source_data_period_or_alt_text(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post('/admin/infographics', [
            'title' => 'Kondisi Terumbu Karang',
            'alt_text' => 'Grafik tutupan karang',
            'status' => ContentStatus::Published->value,
        ])->assertSessionHasErrors(['media_id', 'data_period', 'source_name']);

        $this->assertSame(0, Infographic::query()->count());
    }

    public function test_writer_cannot_manage_infographics(): void
    {
        $writer = User::factory()->withRole(UserRole::Writer)->create();

        $this->actingAs($writer)->get('/admin/infographics')->assertForbidden();
        $this->actingAs($writer)->post('/admin/infographics', [
            'title' => 'Uji',
            'alt_text' => 'Uji',
            'status' => ContentStatus::Draft->value,
        ])->assertForbidden();
    }

    public function test_complete_infographic_can_be_published_and_viewed_publicly(): void
    {
        Storage::fake('local');

        $editor = User::factory()->editor()->create();
        $image = UploadedFile::fake()->image('grafik-lamun.png', 200, 120);

        $this->actingAs($editor)->post('/admin/media', [
            'file' => $image,
            'alt_text' => 'Grafik luas padang lamun 2025',
            'credit' => 'Tim Data NETRA NUSA',
            'consent_status' => MediaConsentStatus::Approved->value,
        ])->assertRedirect();

        $media = MediaAsset::query()->firstOrFail();

        $this->actingAs($editor)->post('/admin/infographics', [
            'title' => 'Luas Padang Lamun 2025',
            'slug' => 'luas-padang-lamun-2025',
            'category' => 'Ekosistem laut dan pesisir',
            'summary' => 'Perbandingan luas padang lamun pada tiga wilayah pantauan.',
            'media_id' => $media->id,
            'alt_text' => 'Diagram batang luas padang lamun periode 2025',
            'data_period' => 'Jan–Des 2025',
            'source_name' => 'Survei Lapangan NETRA NUSA',
            'source_url' => 'https://netranusa.org/kajian',
            'methodology_note' => 'Pemetaan transek kuadrat 50x50 cm.',
            'creator_credit' => 'Tim Data',
            'status' => ContentStatus::Published->value,
        ])->assertRedirect();

        $this->post('/logout');

        $this->get('/infografis')
            ->assertOk()
            ->assertSee('Luas Padang Lamun 2025')
            ->assertSee('Survei Lapangan NETRA NUSA')
            ->assertSee('Jan–Des 2025');

        $this->get('/infografis/luas-padang-lamun-2025')
            ->assertOk()
            ->assertSee('Pemetaan transek kuadrat 50x50 cm.')
            ->assertSee(route('media.show', $media));
    }
}
