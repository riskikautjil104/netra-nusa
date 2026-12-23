<?php

namespace Tests\Feature;

use App\Enums\MediaConsentStatus;
use App\Models\MediaAsset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_gallery_only_shows_published_images_with_public_consent(): void
    {
        $mediaManager = User::factory()->mediaManager()->create();
        $published = $this->uploadMedia($mediaManager, 'foto-publik.jpg', MediaConsentStatus::Approved->value);
        $pending = $this->uploadMedia($mediaManager, 'foto-pending.jpg', MediaConsentStatus::Pending->value);
        $private = $this->uploadMedia($mediaManager, 'foto-privat.jpg', MediaConsentStatus::Approved->value);

        $this->publishInGallery($mediaManager, $published);

        $this->actingAs($mediaManager)->put(route('admin.media.update', $pending), [
            'alt_text' => $pending->alt_text,
            'credit' => $pending->credit,
            'consent_status' => $pending->consent_status->value,
            'is_published' => '1',
        ])->assertRedirect(route('admin.media.edit', $pending));

        $this->post('/logout');

        $this->get(route('gallery.index'))
            ->assertOk()
            ->assertSee('foto-publik.jpg')
            ->assertSee(route('media.show', $published))
            ->assertDontSee('foto-pending.jpg')
            ->assertDontSee('foto-privat.jpg')
            ->assertDontSee(route('media.show', $pending));

        $this->assertTrue($published->fresh()->is_published);
        $this->assertTrue($pending->fresh()->is_published);
        $this->assertFalse($private->fresh()->is_published);
    }

    public function test_public_footer_hides_sitemap_and_manager_login_links_but_gallery_is_linked(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Galeri')
            ->assertDontSee('Sitemap')
            ->assertDontSee('Masuk Pengelola');

        $this->get(route('sitemap'))->assertOk();
        $this->get(route('login'))->assertOk();
    }

    private function uploadMedia(User $user, string $name, string $consentStatus): MediaAsset
    {
        $this->actingAs($user)->post(route('admin.media.store'), [
            'file' => UploadedFile::fake()->image($name, 120, 80),
            'alt_text' => 'Dokumentasi '.$name,
            'credit' => 'Tim NETRA NUSA',
            'consent_status' => $consentStatus,
        ])->assertRedirect();

        return MediaAsset::query()->latest('id')->firstOrFail();
    }

    private function publishInGallery(User $user, MediaAsset $media): void
    {
        $this->actingAs($user)->put(route('admin.media.update', $media), [
            'alt_text' => $media->alt_text,
            'credit' => $media->credit,
            'consent_status' => $media->consent_status->value,
            'is_published' => '1',
        ])->assertRedirect(route('admin.media.edit', $media));
    }
}
