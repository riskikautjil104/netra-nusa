<?php

namespace Tests\Feature;

use App\Models\AboutSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DefaultAboutContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_about_sections_are_available_before_cms_content_is_entered(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Profil Lembaga')
            ->assertSee('/tentang/profil-lembaga')
            ->assertSee('Sejarah')
            ->assertSee('Inisiatif tersebut')
            ->assertSee('Terwujudnya ekosistem perairan');

        $this->get('/tentang/profil-lembaga')
            ->assertOk()
            ->assertSee('Network Ekologi Lautra Nusa')
            ->assertSee('Jl. Soa Puncak');

        $this->get('/tentang/sejarah')
            ->assertOk()
            ->assertSee('2023')
            ->assertSee('13 November 2024');

        $this->get('/pencarian?q=visi')
            ->assertOk()
            ->assertSee('Visi, Misi, dan Nilai')
            ->assertSee('/tentang/visi-misi');
    }

    public function test_published_cms_section_overrides_only_the_matching_default_section(): void
    {
        AboutSection::query()->create([
            'title' => 'Profil Lembaga Terbaru',
            'slug' => 'profil-lembaga',
            'body' => '<p>Profil resmi yang sudah diisi melalui CMS.</p>',
            'sort_order' => 1,
            'is_published' => true,
        ]);

        $this->get('/tentang/profil-lembaga')
            ->assertOk()
            ->assertSee('Profil Lembaga Terbaru')
            ->assertSee('Profil resmi yang sudah diisi melalui CMS.')
            ->assertDontSee('Jl. Soa Puncak');

        $this->get('/tentang/sejarah')
            ->assertOk()
            ->assertSee('13 November 2024');
    }
}
