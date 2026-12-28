<?php

namespace Tests\Feature\Admin;

use App\Enums\MediaConsentStatus;
use App\Models\Banner;
use App\Models\MediaAsset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_superadmin_can_manage_banners(): void
    {
        $instAdmin = User::factory()->institutionAdmin()->create();
        $editor = User::factory()->editor()->create();
        $superadmin = User::factory()->superadmin()->create();

        $this->actingAs($instAdmin)->get('/admin/banners')->assertForbidden();
        $this->actingAs($editor)->get('/admin/banners')->assertForbidden();
        $this->actingAs($instAdmin)->post('/admin/banners', [
            'title' => 'Ilegal',
        ])->assertForbidden();

        $this->actingAs($superadmin)->get('/admin/banners')->assertOk();
    }

    public function test_superadmin_can_create_active_banner_and_it_renders_on_homepage(): void
    {
        Storage::fake('local');

        $superadmin = User::factory()->superadmin()->create();
        $file = UploadedFile::fake()->image('banner-baru.jpg', 320, 180);

        $this->actingAs($superadmin)->post('/admin/media', [
            'file' => $file,
            'alt_text' => 'Foto pesisir baru',
            'credit' => 'Tim Dokumentasi',
            'consent_status' => MediaConsentStatus::Approved->value,
        ])->assertRedirect();

        $media = MediaAsset::query()->firstOrFail();

        // Tolak URL javascript:
        $this->actingAs($superadmin)->post('/admin/banners', [
            'title' => 'Banner Berbahaya',
            'cta_url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors('cta_url');

        // Buat banner aktif
        $this->actingAs($superadmin)->post('/admin/banners', [
            'eyebrow' => 'Portal Resmi',
            'title' => 'Jaga Pesisir Nusantara',
            'subtitle' => 'Dokumentasi riset laut dan pesisir.',
            'media_id' => $media->id,
            'cta_label' => 'Jelajahi Program',
            'cta_url' => '/program',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect();

        $banner = Banner::query()->firstOrFail();
        $this->post('/logout');

        $this->get('/')
            ->assertOk()
            ->assertSee('Jaga Pesisir Nusantara')
            ->assertSee('Jelajahi Program')
            ->assertSee(route('media.show', $media));

        // Nonaktifkan banner -> kembali ke gambar bawaan
        $this->actingAs($superadmin)->put(route('admin.banners.update', $banner), [
            'title' => 'Jaga Pesisir Nusantara',
            'is_active' => '0',
        ])->assertRedirect();

        $this->post('/logout');

        $this->get('/')
            ->assertOk()
            ->assertSee('maskot/banner.png')
            ->assertDontSee('Jaga Pesisir Nusantara');
    }
}
