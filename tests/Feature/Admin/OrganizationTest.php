<?php

namespace Tests\Feature\Admin;

use App\Enums\MediaConsentStatus;
use App\Enums\UserRole;
use App\Models\MediaAsset;
use App\Models\OrganizationMembership;
use App\Models\OrganizationPeriod;
use App\Models\OrganizationUnit;
use App\Models\Person;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrganizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_superadmin_and_institution_admin_can_manage_organization(): void
    {
        $editor = User::factory()->editor()->create();
        $writer = User::factory()->withRole(UserRole::Writer)->create();
        $instAdmin = User::factory()->institutionAdmin()->create();

        $this->actingAs($editor)->get('/admin/organization')->assertForbidden();
        $this->actingAs($writer)->get('/admin/organization')->assertForbidden();
        $this->actingAs($editor)->post('/admin/organization/periods', [
            'name' => '2026-2029',
            'starts_on' => '2026-01-01',
        ])->assertForbidden();

        $this->actingAs($instAdmin)->get('/admin/organization')->assertOk();
    }

    public function test_switching_current_period_preserves_archived_memberships(): void
    {
        $admin = User::factory()->institutionAdmin()->create();

        $this->actingAs($admin)->post('/admin/organization/periods', [
            'name' => 'Periode 2023-2026',
            'starts_on' => '2023-01-01',
            'ends_on' => '2026-01-01',
            'is_current' => '1',
            'is_published' => '1',
        ])->assertRedirect();

        $period1 = OrganizationPeriod::query()->where('name', 'Periode 2023-2026')->firstOrFail();

        $unit = OrganizationUnit::query()->create(['name' => 'Divisi Riset', 'sort_order' => 1]);
        $position = Position::query()->create(['name' => 'Koordinator Riset', 'level' => 2]);
        $person = Person::query()->create(['name' => 'Pengurus Lama', 'consent_at' => now(), 'is_active' => true]);

        $this->actingAs($admin)->post('/admin/organization/memberships', [
            'period_id' => $period1->id,
            'unit_id' => $unit->id,
            'position_id' => $position->id,
            'person_id' => $person->id,
            'sort_order' => 1,
        ])->assertRedirect();

        $this->actingAs($admin)->post('/admin/organization/periods', [
            'name' => 'Periode 2026-2029',
            'starts_on' => '2026-01-02',
            'is_current' => '1',
            'is_published' => '1',
        ])->assertRedirect();

        $period2 = OrganizationPeriod::query()->where('name', 'Periode 2026-2029')->firstOrFail();

        $this->assertFalse($period1->fresh()->is_current);
        $this->assertTrue($period2->fresh()->is_current);
        $this->assertSame(1, OrganizationMembership::query()->where('period_id', $period1->id)->count());

        $this->post('/logout');

        $this->get('/tentang/struktur-organisasi?periode='.$period1->slug)
            ->assertOk()
            ->assertSee('Pengurus Lama')
            ->assertSee('Bagan Organisasi')
            ->assertSee('Daftar Pengurus (Tampilan Aksesibel)');
    }

    public function test_photo_without_consent_is_not_displayed_publicly(): void
    {
        Storage::fake('local');

        $admin = User::factory()->institutionAdmin()->create();
        $photo = UploadedFile::fake()->image('pengurus.jpg', 100, 100);

        $this->actingAs($admin)->post('/admin/media', [
            'file' => $photo,
            'alt_text' => 'Foto resmi pengurus',
            'credit' => 'Tim Dokumentasi',
            'consent_status' => MediaConsentStatus::Approved->value,
        ])->assertRedirect();

        $media = MediaAsset::query()->firstOrFail();

        $period = OrganizationPeriod::query()->create([
            'name' => 'Periode 2026-2029',
            'slug' => 'periode-2026-2029',
            'starts_on' => '2026-01-01',
            'is_current' => true,
            'is_published' => true,
        ]);

        $position = Position::query()->create(['name' => 'Ketua', 'level' => 1]);

        // Pengurus tanpa consent_at -> foto dan bio tidak boleh tampil
        $personWithoutConsent = Person::query()->create([
            'name' => 'Pengurus Tanpa Izin',
            'photo_media_id' => $media->id,
            'bio' => 'Biografi rahasia tanpa izin.',
            'consent_at' => null,
            'is_active' => true,
        ]);

        OrganizationMembership::query()->create([
            'period_id' => $period->id,
            'position_id' => $position->id,
            'person_id' => $personWithoutConsent->id,
            'sort_order' => 1,
        ]);

        $this->post('/logout');

        $this->get('/tentang/struktur-organisasi')
            ->assertOk()
            ->assertSee('Pengurus Tanpa Izin')
            ->assertDontSee(route('media.show', $media))
            ->assertDontSee('Biografi rahasia tanpa izin.');

        // Berikan persetujuan -> foto dan bio tampil
        $this->actingAs($admin)->post(route('admin.organization.people.consent', $personWithoutConsent))
            ->assertRedirect();

        $this->post('/logout');

        $this->get('/tentang/struktur-organisasi')
            ->assertOk()
            ->assertSee(route('media.show', $media))
            ->assertSee('Biografi rahasia tanpa izin.');
    }
}
