<?php

namespace Tests\Feature\Admin;

use App\Models\AboutSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutSectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_superadmin_and_institution_admin_can_manage_about_sections(): void
    {
        $editor = User::factory()->editor()->create();
        $instAdmin = User::factory()->institutionAdmin()->create();

        $this->actingAs($editor)->get('/admin/about')->assertForbidden();
        $this->actingAs($instAdmin)->get('/admin/about')->assertOk();
    }

    public function test_published_about_section_appears_in_public_dropdown_and_sanitizes_xss(): void
    {
        $admin = User::factory()->institutionAdmin()->create();

        $this->actingAs($admin)->post('/admin/about', [
            'title' => 'Draf Internal',
            'slug' => 'draf-internal',
            'body' => '<p>Belum terbit.</p>',
            'sort_order' => 1,
            'is_published' => '0',
        ])->assertRedirect();

        $this->actingAs($admin)->post('/admin/about', [
            'title' => 'Visi dan Misi',
            'slug' => 'visi-misi',
            'body' => '<p>Menjaga ekosistem laut.<script>alert(1)</script></p>',
            'sort_order' => 2,
            'is_published' => '1',
        ])->assertRedirect();

        $section = AboutSection::query()->where('slug', 'visi-misi')->firstOrFail();
        $this->assertStringNotContainsString('<script', $section->body);

        $this->post('/logout');

        // Draft tidak bisa diakses dan tidak muncul di dropdown
        $this->get('/tentang/draf-internal')->assertNotFound();

        $this->get('/')
            ->assertOk()
            ->assertSee('Tentang Kami')
            ->assertSee('Visi dan Misi')
            ->assertSee('/tentang/visi-misi')
            ->assertDontSee('Draf Internal');

        $this->get('/tentang/visi-misi')
            ->assertOk()
            ->assertSee('Visi dan Misi')
            ->assertSee('Menjaga ekosistem laut.')
            ->assertDontSee('<script', false);
    }
}
