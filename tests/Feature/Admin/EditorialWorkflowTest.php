<?php

namespace Tests\Feature\Admin;

use App\Enums\ContentStatus;
use App\Enums\MediaConsentStatus;
use App\Enums\PostType;
use App\Enums\UserRole;
use App\Models\MediaAsset;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EditorialWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_draft_and_scheduled_posts_are_not_accessible_by_public(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post('/admin/posts', [
            'type' => PostType::News->value,
            'title' => 'Draf Pemantauan Terumbu',
            'slug' => 'draf-pemantauan-terumbu',
            'body' => '<p>Isi draf awal.</p>',
        ])->assertRedirect();

        $post = Post::query()->firstOrFail();

        $this->post('/logout');

        // Draft tidak boleh tampil di publik
        $this->get('/berita/draf-pemantauan-terumbu')->assertNotFound();
        $this->get('/berita')->assertDontSee('Draf Pemantauan Terumbu');

        // Dijadwalkan di masa depan juga belum boleh tampil di publik
        $this->actingAs($editor)->post(route('admin.posts.transition', $post), [
            'status' => ContentStatus::Scheduled->value,
            'published_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
        ])->assertRedirect();

        $this->post('/logout');
        $this->get('/berita/draf-pemantauan-terumbu')->assertNotFound();
    }

    public function test_writer_cannot_publish_or_edit_another_writers_post(): void
    {
        $writerA = User::factory()->withRole(UserRole::Writer)->create();
        $writerB = User::factory()->withRole(UserRole::Writer)->create();

        $this->actingAs($writerA)->post('/admin/posts', [
            'type' => PostType::FieldNote->value,
            'title' => 'Catatan Lapangan Pesisir',
            'slug' => 'catatan-lapangan-pesisir',
            'body' => '<p>Observasi awal.</p>',
        ])->assertRedirect();

        $post = Post::query()->firstOrFail();

        // Penulis boleh mengajukan review
        $this->actingAs($writerA)->post(route('admin.posts.transition', $post), [
            'status' => ContentStatus::InReview->value,
        ])->assertRedirect();
        $this->assertSame(ContentStatus::InReview, $post->fresh()->status);

        // Penulis TIDAK boleh menyetujui atau menerbitkan
        $this->actingAs($writerA)->post(route('admin.posts.transition', $post), [
            'status' => ContentStatus::Published->value,
        ])->assertForbidden();

        $this->assertSame(ContentStatus::InReview, $post->fresh()->status);

        // Penulis B tidak boleh melihat/mengedit tulisan Penulis A
        $this->actingAs($writerB)->get(route('admin.posts.edit', $post))->assertForbidden();
        $this->actingAs($writerB)->put(route('admin.posts.update', $post), [
            'type' => PostType::FieldNote->value,
            'title' => 'Dibajak',
            'body' => '<p>Dibajak</p>',
        ])->assertForbidden();
    }

    public function test_editor_can_publish_post_record_revisions_and_create_301_redirect_on_slug_change(): void
    {
        $writer = User::factory()->withRole(UserRole::Writer)->create();
        $editor = User::factory()->editor()->create();

        $this->actingAs($writer)->post('/admin/posts', [
            'type' => PostType::News->value,
            'title' => 'Ekspedisi Laut',
            'slug' => 'ekspedisi-laut-lama',
            'body' => '<p>Laporan <script>alert(1)</script>lapangan.</p>',
        ])->assertRedirect();

        $post = Post::query()->firstOrFail();
        $this->assertStringNotContainsString('<script', $post->body);

        $this->actingAs($writer)->post(route('admin.posts.transition', $post), [
            'status' => ContentStatus::InReview->value,
        ])->assertRedirect();

        $this->actingAs($editor)->post(route('admin.posts.transition', $post), [
            'status' => ContentStatus::Published->value,
            'note' => 'Disetujui untuk terbit',
        ])->assertRedirect();

        $this->post('/logout');

        $this->get('/berita/ekspedisi-laut-lama')
            ->assertOk()
            ->assertSee('Ekspedisi Laut')
            ->assertDontSee('<script', false);

        // Ubah slug oleh editor -> harus menyimpan redirect 301
        $this->actingAs($editor)->put(route('admin.posts.update', $post), [
            'type' => PostType::News->value,
            'title' => 'Ekspedisi Laut',
            'slug' => 'ekspedisi-laut-baru',
            'body' => '<p>Laporan lapangan diperbarui.</p>',
        ])->assertRedirect();

        $this->post('/logout');

        $this->get('/berita/ekspedisi-laut-lama')
            ->assertStatus(301)
            ->assertRedirect('/berita/ekspedisi-laut-baru');

        $this->get('/berita/ekspedisi-laut-baru')->assertOk();
        $this->assertGreaterThanOrEqual(3, $post->revisions()->count());
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'content.transitioned',
            'auditable_id' => $post->id,
        ]);
    }

    public function test_public_post_view_increments_views_count_and_displays_share_links(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post('/admin/posts', [
            'type' => PostType::News->value,
            'title' => 'Berita Dengan Statistik Lihat',
            'slug' => 'berita-statistik-lihat',
            'body' => '<p>Konten berita.</p>',
        ])->assertRedirect();

        $post = Post::query()->where('slug', 'berita-statistik-lihat')->firstOrFail();

        $this->actingAs($editor)->post(route('admin.posts.transition', $post), [
            'status' => ContentStatus::Published->value,
        ])->assertRedirect();

        $this->post('/logout');

        $this->get('/berita/berita-statistik-lihat')
            ->assertOk()
            ->assertSee('1 kali dilihat')
            ->assertSee('https://wa.me/?text=')
            ->assertSee('Salin Tautan');

        $this->assertSame(1, $post->fresh()->views_count);

        // Refresh dari sesi yang sama tidak menggandakan hitungan
        $this->get('/berita/berita-statistik-lihat')->assertOk();
        $this->assertSame(1, $post->fresh()->views_count);
    }

    public function test_draft_page_is_hidden_from_public_and_writer_cannot_access_pages(): void
    {
        $writer = User::factory()->withRole(UserRole::Writer)->create();
        $editor = User::factory()->editor()->create();

        $this->actingAs($writer)->get('/admin/pages')->assertForbidden();

        $this->actingAs($editor)->post('/admin/pages', [
            'title' => 'Profil Lembaga',
            'slug' => 'profil-lembaga',
            'body' => '<p>Profil resmi lembaga.</p>',
        ])->assertRedirect();

        $page = Page::query()->firstOrFail();

        $this->post('/logout');
        $this->get('/halaman/profil-lembaga')->assertNotFound();

        $this->actingAs($editor)->post(route('admin.pages.transition', $page), [
            'status' => ContentStatus::Published->value,
        ])->assertRedirect();

        $this->post('/logout');
        $this->get('/halaman/profil-lembaga')
            ->assertOk()
            ->assertSee('Profil Lembaga');
    }

    public function test_sensitive_content_fields_are_not_mass_assignable(): void
    {
        $post = new Post([
            'title' => 'Uji',
            'slug' => 'uji',
            'body' => '<p>Uji</p>',
            'status' => ContentStatus::Published,
            'author_id' => 999,
            'editor_id' => 999,
            'published_at' => now(),
        ]);

        $this->assertNull($post->status);
        $this->assertNull($post->author_id);
        $this->assertNull($post->editor_id);
        $this->assertNull($post->published_at);
    }

    public function test_featured_image_is_displayed_on_public_post_only_when_consent_allows(): void
    {
        Storage::fake('local');

        $editor = User::factory()->editor()->create();
        $approvedFile = UploadedFile::fake()->image('terumbu.jpg', 120, 80);

        $this->actingAs($editor)->post('/admin/media', [
            'file' => $approvedFile,
            'alt_text' => 'Foto terumbu karang',
            'credit' => 'Tim Lapangan',
            'consent_status' => MediaConsentStatus::Approved->value,
        ])->assertRedirect();

        $media = MediaAsset::query()->firstOrFail();

        $this->actingAs($editor)->post('/admin/posts', [
            'type' => PostType::News->value,
            'title' => 'Berita Bergambar',
            'slug' => 'berita-bergambar',
            'featured_media_id' => $media->id,
            'body' => '<p>Isi berita dengan gambar.</p>',
        ])->assertRedirect();

        $post = Post::query()->firstOrFail();

        $this->actingAs($editor)->post(route('admin.posts.transition', $post), [
            'status' => ContentStatus::Published->value,
        ])->assertRedirect();

        $this->post('/logout');

        $this->get('/berita/berita-bergambar')
            ->assertOk()
            ->assertSee(route('media.show', $media))
            ->assertSee('Kredit foto: Tim Lapangan');

        $this->get(route('media.show', $media))->assertOk();

        // Jika status izin diubah ke pending, gambar publik disembunyikan (404)
        $media->consent_status = MediaConsentStatus::Pending;
        $media->save();

        $this->get(route('media.show', $media))->assertNotFound();
        $this->get('/berita/berita-bergambar')
            ->assertOk()
            ->assertDontSee(route('media.show', $media));
    }
}
