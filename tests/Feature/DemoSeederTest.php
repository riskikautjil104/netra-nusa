<?php

namespace Tests\Feature;

use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_populates_all_public_sections_and_pages_render_successfully(): void
    {
        Storage::fake('local');

        $this->seed(DemoSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Berita Terbaru')
            ->assertSee('Program Kerja')
            ->assertSee('Infografis Pilihan')
            ->assertSee('Publikasi Terbaru')
            ->assertSee('Mitra Kerja Sama');

        $this->get('/tentang/profil-lembaga')->assertOk();
        $this->get('/tentang/struktur-organisasi')->assertOk();
        $this->get('/mitra')->assertOk();
        $this->get('/program')->assertOk();
        $this->get('/infografis')->assertOk();
        $this->get('/publikasi')->assertOk();
        $this->get('/berita')->assertOk();
    }
}
