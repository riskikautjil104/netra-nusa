<?php

namespace Tests\Feature\Admin;

use App\Enums\ContentStatus;
use App\Enums\PostType;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityMatrixTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_all_admin_modules(): void
    {
        $routes = [
            '/admin',
            '/admin/posts',
            '/admin/pages',
            '/admin/categories',
            '/admin/tags',
            '/admin/media',
            '/admin/programs',
            '/admin/infographics',
            '/admin/publications',
            '/admin/organization',
            '/admin/partners',
            '/admin/about',
            '/admin/contact-messages',
            '/admin/audit-logs',
            '/admin/settings',
        ];

        foreach ($routes as $route) {
            $this->get($route)->assertRedirect('/login');
        }
    }

    public function test_media_manager_cannot_access_non_media_admin_modules(): void
    {
        $mediaManager = User::factory()->mediaManager()->create();

        $this->actingAs($mediaManager)->get('/admin/media')->assertOk();

        $forbiddenRoutes = [
            '/admin/posts',
            '/admin/pages',
            '/admin/programs',
            '/admin/infographics',
            '/admin/publications',
            '/admin/organization',
            '/admin/partners',
            '/admin/about',
            '/admin/contact-messages',
            '/admin/audit-logs',
            '/admin/settings',
        ];

        foreach ($forbiddenRoutes as $route) {
            $this->actingAs($mediaManager)->get($route)->assertForbidden();
        }
    }

    public function test_xss_payloads_in_title_excerpt_and_contact_message_are_escaped(): void
    {
        $editor = User::factory()->editor()->create();
        $xssPayload = '<script>window.__xss=1</script><img src=x onerror=alert(1)>';

        $this->actingAs($editor)->post('/admin/posts', [
            'type' => PostType::News->value,
            'title' => 'Judul '.$xssPayload,
            'slug' => 'uji-xss-judul',
            'excerpt' => 'Ringkasan '.$xssPayload,
            'body' => '<p>Isi aman '.$xssPayload.'</p>',
        ])->assertRedirect();

        $post = Post::query()->firstOrFail();

        $this->actingAs($editor)->post(route('admin.posts.transition', $post), [
            'status' => ContentStatus::Published->value,
        ])->assertRedirect();

        $this->post('/logout');

        $response = $this->get('/berita/uji-xss-judul');
        $response->assertOk();
        $response->assertDontSee('<script>window.__xss=1</script>', false);
        $response->assertDontSee('<img src=x onerror=alert(1)>', false);

        // XSS di form kontak tidak dieksekusi di halaman admin
        $instAdmin = User::factory()->institutionAdmin()->create();
        ContactMessage::query()->create([
            'name' => 'Pengirim '.$xssPayload,
            'email' => 'xss@example.org',
            'topic' => 'Pertanyaan Umum',
            'message' => 'Pesan '.$xssPayload,
            'consent_at' => now(),
        ]);

        $adminResponse = $this->actingAs($instAdmin)->get('/admin/contact-messages');
        $adminResponse->assertOk();
        $adminResponse->assertDontSee('<script>window.__xss=1</script>', false);
        $adminResponse->assertDontSee('<img src=x onerror=alert(1)>', false);
    }
}
