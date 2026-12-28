<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Faq;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqTest extends TestCase
{
    use RefreshDatabase;

    public function test_writer_cannot_manage_faqs_while_editor_and_admin_can(): void
    {
        $writer = User::factory()->withRole(UserRole::Writer)->create();
        $editor = User::factory()->editor()->create();

        $this->actingAs($writer)->get('/admin/faqs')->assertForbidden();
        $this->actingAs($editor)->get('/admin/faqs')->assertOk();
    }

    public function test_only_published_faqs_are_shown_on_public_page_and_xss_is_sanitized(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post('/admin/faqs', [
            'question' => 'Pertanyaan Draf Privat',
            'answer' => '<p>Belum boleh tampil.</p>',
            'category' => 'Umum',
            'sort_order' => 1,
            'is_published' => '0',
        ])->assertRedirect();

        $this->actingAs($editor)->post('/admin/faqs', [
            'question' => 'Bagaimana cara mengunduh publikasi?',
            'answer' => '<p>Buka halaman Publikasi lalu pilih unduh PDF.<script>alert(1)</script></p>',
            'category' => 'Publikasi',
            'sort_order' => 2,
            'is_published' => '1',
        ])->assertRedirect();

        $faq = Faq::query()->where('question', 'Bagaimana cara mengunduh publikasi?')->firstOrFail();
        $this->assertStringNotContainsString('<script', $faq->answer);

        $this->post('/logout');

        $this->get('/faq')
            ->assertOk()
            ->assertSee('Bagaimana cara mengunduh publikasi?')
            ->assertSee('Buka halaman Publikasi lalu pilih unduh PDF.')
            ->assertDontSee('Pertanyaan Draf Privat')
            ->assertDontSee('<script', false);
    }
}
