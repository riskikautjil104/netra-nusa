<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use App\Models\Infographic;
use App\Models\Page;
use App\Models\Post;
use App\Models\Program;
use App\Models\Publication;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [
            ['loc' => route('home'), 'lastmod' => null],
            ['loc' => route('organization.index'), 'lastmod' => null],
            ['loc' => route('partners.index'), 'lastmod' => null],
            ['loc' => route('programs.index'), 'lastmod' => null],
            ['loc' => route('infographics.index'), 'lastmod' => null],
            ['loc' => route('publications.index'), 'lastmod' => null],
            ['loc' => route('posts.index'), 'lastmod' => null],
            ['loc' => route('gallery.index'), 'lastmod' => null],
            ['loc' => route('faq.index'), 'lastmod' => null],
            ['loc' => route('contact.create'), 'lastmod' => null],
            ['loc' => route('privacy'), 'lastmod' => null],
        ];

        foreach (AboutSection::publicSections() as $section) {
            $urls[] = ['loc' => route('about.show', $section->slug), 'lastmod' => $section->updated_at?->toAtomString()];
        }

        foreach (Program::publicPrograms() as $program) {
            $urls[] = ['loc' => route('programs.show', $program->slug), 'lastmod' => $program->updated_at?->toAtomString()];
        }

        foreach (Infographic::query()->visible()->get() as $infographic) {
            $urls[] = ['loc' => route('infographics.show', $infographic->slug), 'lastmod' => $infographic->updated_at?->toAtomString()];
        }

        foreach (Publication::query()->visible()->get() as $publication) {
            $urls[] = ['loc' => route('publications.show', $publication->slug), 'lastmod' => $publication->updated_at?->toAtomString()];
        }

        foreach (Post::query()->visible()->get() as $post) {
            $urls[] = ['loc' => route('posts.show', $post->slug), 'lastmod' => $post->updated_at?->toAtomString()];
        }

        foreach (Page::query()->visible()->get() as $page) {
            $urls[] = ['loc' => route('pages.show', $page->slug), 'lastmod' => $page->updated_at?->toAtomString()];
        }

        return response()
            ->view('public.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
