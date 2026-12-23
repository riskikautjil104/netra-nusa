<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Enums\PostType;
use App\Models\AuditLog;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_only_returns_visible_published_content(): void
    {
        $editor = User::factory()->editor()->create();

        $draftPost = new Post([
            'type' => PostType::News,
            'title' => 'Terumbu Rahasia Draf',
            'slug' => 'terumbu-rahasia-draf',
            'body' => '<p>Draf</p>',
        ]);
        $draftPost->status = ContentStatus::Draft;
        $draftPost->author_id = $editor->id;
        $draftPost->save();

        $publishedPost = new Post([
            'type' => PostType::News,
            'title' => 'Terumbu Karang Terbit',
            'slug' => 'terumbu-karang-terbit',
            'body' => '<p>Terbit</p>',
        ]);
        $publishedPost->status = ContentStatus::Published;
        $publishedPost->published_at = now()->subMinute();
        $publishedPost->author_id = $editor->id;
        $publishedPost->save();

        $this->get('/pencarian?q=Terumbu')
            ->assertOk()
            ->assertSee('Terumbu Karang Terbit')
            ->assertDontSee('Terumbu Rahasia Draf');
    }

    public function test_contact_form_validates_honeypot_consent_rate_limit_and_privacy(): void
    {
        // Tanpa consent -> ditolak
        $this->post('/kontak', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.org',
            'topic' => 'Pertanyaan Umum',
            'message' => 'Halo, saya ingin menanyakan program pesisir.',
        ])->assertSessionHasErrors('consent');

        // Honeypot terisi -> ditolak
        $this->post('/kontak', [
            'name' => 'Bot Spam',
            'email' => 'bot@example.org',
            'topic' => 'Pertanyaan Umum',
            'message' => 'Pesan spam otomatis.',
            'consent' => '1',
            'website_hp' => 'http://spam.example',
        ])->assertSessionHasErrors('website_hp');

        // Pengiriman sah
        $this->post('/kontak', [
            'name' => 'Siti Aminah',
            'organization' => 'Komunitas Pesisir',
            'email' => 'siti@example.org',
            'topic' => 'Kolaborasi & Kemitraan',
            'message' => 'Kami ingin mengajak kolaborasi pemantauan lamun.',
            'consent' => '1',
        ])->assertRedirect('/kontak');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Siti Aminah',
            'topic' => 'Kolaborasi & Kemitraan',
        ]);

        // Audit log tidak boleh menyimpan isi pesan atau email
        $audit = AuditLog::query()->where('action', 'contact.submitted')->firstOrFail();
        $this->assertArrayNotHasKey('message', $audit->metadata ?? []);
        $this->assertArrayNotHasKey('email', $audit->metadata ?? []);

        // Rate limit (sudah 1 kali sukses + 4 kali lagi = 5 -> ke-6 ditolak)
        for ($i = 0; $i < 4; $i++) {
            $this->post('/kontak', [
                'name' => 'Pengirim '.$i,
                'email' => "p{$i}@example.org",
                'topic' => 'Pertanyaan Umum',
                'message' => 'Pesan pertanyaan yang valid dan cukup panjang.',
                'consent' => '1',
            ])->assertRedirect('/kontak');
        }

        $this->post('/kontak', [
            'name' => 'Pengirim Keenam',
            'email' => 'p6@example.org',
            'topic' => 'Pertanyaan Umum',
            'message' => 'Pesan keenam seharusnya kena rate limit.',
            'consent' => '1',
        ])->assertSessionHasErrors('message');
    }

    public function test_only_superadmin_and_institution_admin_can_read_contact_messages(): void
    {
        $message = ContactMessage::query()->create([
            'name' => 'Pengirim',
            'email' => 'pengirim@example.org',
            'topic' => 'Pertanyaan Umum',
            'message' => 'Isi pesan pribadi.',
            'consent_at' => now(),
        ]);

        $editor = User::factory()->editor()->create();
        $instAdmin = User::factory()->institutionAdmin()->create();

        $this->actingAs($editor)->get('/admin/contact-messages')->assertForbidden();
        $this->actingAs($instAdmin)->get('/admin/contact-messages')
            ->assertOk()
            ->assertSee('Isi pesan pribadi.');

        $this->actingAs($instAdmin)->post(route('admin.contact-messages.handle', $message))
            ->assertRedirect();
        $this->assertNotNull($message->fresh()->handled_at);
    }

    public function test_sitemap_includes_only_published_urls_and_404_renders_cleanly(): void
    {
        $editor = User::factory()->editor()->create();

        $draft = new Post([
            'type' => PostType::News,
            'title' => 'Draf Sitemap',
            'slug' => 'draf-sitemap',
            'body' => '<p>Draf</p>',
        ]);
        $draft->status = ContentStatus::Draft;
        $draft->author_id = $editor->id;
        $draft->save();

        $published = new Post([
            'type' => PostType::News,
            'title' => 'Terbit Sitemap',
            'slug' => 'terbit-sitemap',
            'body' => '<p>Terbit</p>',
        ]);
        $published->status = ContentStatus::Published;
        $published->published_at = now()->subMinute();
        $published->author_id = $editor->id;
        $published->save();

        Program::query()->create([
            'title' => 'Program Terbit',
            'slug' => 'program-terbit',
            'summary' => 'Ringkasan',
            'body' => '<p>Isi</p>',
            'is_published' => true,
        ]);

        $response = $this->get('/sitemap.xml');
        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('/berita/terbit-sitemap');
        $response->assertSee('/program/program-terbit');
        $response->assertDontSee('/berita/draf-sitemap');

        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan');
    }
}
