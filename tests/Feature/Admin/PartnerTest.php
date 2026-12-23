<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartnerTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_superadmin_and_institution_admin_can_manage_partners(): void
    {
        $editor = User::factory()->editor()->create();
        $writer = User::factory()->withRole(UserRole::Writer)->create();
        $instAdmin = User::factory()->institutionAdmin()->create();

        $this->actingAs($editor)->get('/admin/partners')->assertForbidden();
        $this->actingAs($writer)->get('/admin/partners')->assertForbidden();
        $this->actingAs($instAdmin)->get('/admin/partners')->assertOk();
    }

    public function test_only_approved_partners_are_shown_on_public_page(): void
    {
        $admin = User::factory()->institutionAdmin()->create();

        $this->actingAs($admin)->post('/admin/partners', [
            'name' => 'Mitra Belum Disetujui',
            'is_approved' => '0',
        ])->assertRedirect();

        $this->actingAs($admin)->post('/admin/partners', [
            'name' => 'Mitra Resmi Pesisir',
            'website_url' => 'https://mitra.example.org',
            'description' => 'Kerja sama pemantauan ekosistem pesisir.',
            'is_approved' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('partners', ['name' => 'Mitra Belum Disetujui', 'approved_at' => null]);
        $this->assertNotNull(Partner::query()->where('name', 'Mitra Resmi Pesisir')->firstOrFail()->approved_at);

        $this->post('/logout');

        $this->get('/mitra')
            ->assertOk()
            ->assertSee('Mitra Resmi Pesisir')
            ->assertDontSee('Mitra Belum Disetujui');
    }
}
