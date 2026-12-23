<?php

namespace Tests\Feature;

use App\Enums\ProgramStatus;
use App\Models\OrganizationMembership;
use App\Models\OrganizationPeriod;
use App\Models\Person;
use App\Models\Position;
use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DefaultProgramAndOrganizationContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_programs_and_organization_are_available_without_cms_input(): void
    {
        $this->get('/program')
            ->assertOk()
            ->assertSee('Konservasi Laut')
            ->assertSee('Pengelolaan Perikanan')
            ->assertSee('Penerapan Regulasi Berbasis Kearifan Lokal')
            ->assertSee('Pemberdayaan Masyarakat Nelayan')
            ->assertSee('Fokus Kerja');

        $this->get('/program/konservasi-laut')
            ->assertOk()
            ->assertSee('pemulihan habitat laut')
            ->assertSee('Maluku Utara');

        $this->get('/tentang/struktur-organisasi')
            ->assertOk()
            ->assertSee('Hamka Karepesina')
            ->assertSee('Direktur')
            ->assertSee('Sitti Rokiah Tuankotta')
            ->assertSee('Program Manager')
            ->assertSee('Tim Program');
    }

    public function test_published_cms_program_and_organization_replace_their_defaults(): void
    {
        Program::query()->create([
            'title' => 'Konservasi CMS',
            'slug' => 'konservasi-laut',
            'status' => ProgramStatus::Ongoing,
            'summary' => 'Program konservasi yang telah diisi melalui CMS.',
            'body' => '<p>Isi resmi dari CMS.</p>',
            'is_published' => true,
        ]);

        $period = OrganizationPeriod::query()->create([
            'name' => 'Periode Resmi 2025–2028',
            'slug' => 'periode-resmi-2025-2028',
            'starts_on' => '2025-01-01',
            'ends_on' => '2028-12-31',
            'is_current' => true,
            'is_published' => true,
        ]);
        $position = Position::query()->create(['name' => 'Ketua Resmi', 'level' => 1]);
        $person = Person::query()->create(['name' => 'Nama Resmi', 'is_active' => true]);
        OrganizationMembership::query()->create([
            'period_id' => $period->id,
            'position_id' => $position->id,
            'person_id' => $person->id,
            'sort_order' => 1,
        ]);

        $this->get('/program/konservasi-laut')
            ->assertOk()
            ->assertSee('Konservasi CMS')
            ->assertSee('Isi resmi dari CMS.')
            ->assertDontSee('pemulihan habitat laut');

        $this->get('/tentang/struktur-organisasi')
            ->assertOk()
            ->assertSee('Periode Resmi 2025–2028')
            ->assertSee('Nama Resmi')
            ->assertDontSee('Hamka Karepesina');

        $this->get('/program/pengelolaan-perikanan')
            ->assertOk()
            ->assertSee('Pengelolaan Perikanan');
    }
}
