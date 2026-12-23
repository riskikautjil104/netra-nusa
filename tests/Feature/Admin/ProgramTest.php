<?php

namespace Tests\Feature\Admin;

use App\Enums\ProgramStatus;
use App\Enums\UserRole;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_superadmin_and_institution_admin_can_manage_programs(): void
    {
        $editor = User::factory()->editor()->create();
        $writer = User::factory()->withRole(UserRole::Writer)->create();
        $instAdmin = User::factory()->institutionAdmin()->create();

        $this->actingAs($editor)->get('/admin/programs')->assertForbidden();
        $this->actingAs($writer)->get('/admin/programs')->assertForbidden();
        $this->actingAs($editor)->post('/admin/programs', [
            'title' => 'Pemantauan Lamun',
            'status' => ProgramStatus::Planned->value,
            'summary' => 'Ringkasan',
            'body' => '<p>Isi</p>',
        ])->assertForbidden();

        $this->actingAs($instAdmin)->get('/admin/programs')->assertOk();
    }

    public function test_unpublished_program_is_hidden_and_published_program_is_visible_with_301_redirect_on_slug_change(): void
    {
        $admin = User::factory()->institutionAdmin()->create();

        $this->actingAs($admin)->post('/admin/programs', [
            'title' => 'Restorasi Mangrove',
            'slug' => 'restorasi-mangrove-lama',
            'status' => ProgramStatus::Ongoing->value,
            'location' => 'Pesisir Timur',
            'summary' => 'Pendampingan rehabilitasi mangrove bersama masyarakat pesisir.',
            'body' => '<p>Rincian <script>alert(1)</script>kegiatan program.</p>',
            'is_published' => '0',
        ])->assertRedirect();

        $program = Program::query()->firstOrFail();
        $this->assertStringNotContainsString('<script', $program->body);

        $this->post('/logout');

        // Belum dipublikasikan -> 404
        $this->get('/program/restorasi-mangrove-lama')->assertNotFound();
        $this->get('/program')->assertDontSee('Restorasi Mangrove');

        // Publikasikan & ubah slug
        $this->actingAs($admin)->put(route('admin.programs.update', $program), [
            'title' => 'Restorasi Mangrove',
            'slug' => 'restorasi-mangrove-baru',
            'status' => ProgramStatus::Ongoing->value,
            'location' => 'Pesisir Timur',
            'summary' => 'Pendampingan rehabilitasi mangrove bersama masyarakat pesisir.',
            'body' => '<p>Rincian kegiatan program.</p>',
            'is_published' => '1',
        ])->assertRedirect();

        $this->post('/logout');

        $this->get('/program/restorasi-mangrove-lama')
            ->assertStatus(301)
            ->assertRedirect('/program/restorasi-mangrove-baru');

        $this->get('/program/restorasi-mangrove-baru')
            ->assertOk()
            ->assertSee('Restorasi Mangrove')
            ->assertSee('Berjalan');

        $this->get('/program')
            ->assertOk()
            ->assertSee('Restorasi Mangrove');
    }
}
