@php
    $siteName = \App\Models\Setting::getValue('site_name', 'NETRA NUSA');
    $aboutSections = \App\Models\AboutSection::publicSections();
    $publishedPages = \Illuminate\Support\Facades\Schema::hasTable('pages')
        ? \App\Models\Page::query()->visible()->orderBy('title')->get()
        : collect();
    $isAboutActive = request()->routeIs('about.*', 'organization.*', 'partners.*', 'pages.*', 'faq.*');
    $isKnowledgeActive = request()->routeIs('infographics.*', 'publications.*', 'gallery.*');
@endphp

<header class="public-header sticky top-0 z-40">
    <div class="public-header__utility bg-navy text-white">
        <div class="mx-auto flex max-w-[1240px] items-center justify-between gap-4 px-5 py-2 text-[10px] font-semibold uppercase tracking-[0.16em] sm:px-8">
            <span>{{ $siteName }}</span>
            <span class="hidden text-white/70 sm:block">Ekologi laut &amp; pesisir · Maluku Utara</span>
            <span class="text-sand">Portal terbuka</span>
        </div>
    </div>

    <div class="border-b border-line bg-paper/95 backdrop-blur">
        <div class="mx-auto flex max-w-[1240px] items-center justify-between gap-5 px-5 py-3.5 sm:px-8">
            <a href="{{ route('home') }}" class="group inline-flex min-w-0 items-center gap-3" aria-label="{{ $siteName }}, kembali ke beranda">
                <img src="{{ asset('logo/logo.jpeg') }}" alt="Logo {{ $siteName }}" class="h-11 w-11 shrink-0 rounded-full border border-line bg-white object-cover">
                <div class="min-w-0 leading-tight">
                    <span class="block truncate font-heading text-[17px] font-bold tracking-[-0.03em] text-navy group-hover:text-teal">{{ $siteName }}</span>
                    <span class="hidden text-[10px] font-semibold uppercase tracking-[0.12em] text-muted sm:block">Network Ekologi Lautra Nusa</span>
                </div>
            </a>

            <nav aria-label="Navigasi utama" class="hidden items-center gap-1 lg:flex text-[13px] font-semibold">
                <a href="{{ route('home') }}" data-active="{{ request()->routeIs('home') ? 'true' : 'false' }}" class="nav-underline rounded-[3px] px-3 py-2 transition-colors {{ request()->routeIs('home') ? 'bg-sand text-navy' : 'text-ink hover:bg-white hover:text-teal' }}">Beranda</a>

                <details data-nav-dropdown class="relative">
                    <summary data-active="{{ $isAboutActive ? 'true' : 'false' }}" class="nav-underline cursor-pointer list-none rounded-[3px] px-3 py-2 text-ink transition-colors hover:bg-white hover:text-teal {{ $isAboutActive ? 'bg-sand text-navy' : '' }}">
                        Tentang
                        <svg class="ml-1 inline h-3.5 w-3.5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9" /></svg>
                    </summary>
                    <div class="public-nav-menu absolute left-0 z-50 mt-3 w-64 border border-line bg-paper p-2 text-sm">
                        @foreach ($aboutSections as $section)
                            <a href="{{ route('about.show', $section->slug) }}" class="block px-3 py-2 font-medium text-navy hover:bg-sand hover:text-teal">{{ $section->title }}</a>
                        @endforeach
                        <div class="my-1 border-t border-line"></div>
                        <a href="{{ route('organization.index') }}" class="block px-3 py-2 font-medium text-navy hover:bg-sand hover:text-teal">Struktur organisasi</a>
                        <a href="{{ route('partners.index') }}" class="block px-3 py-2 font-medium text-navy hover:bg-sand hover:text-teal">Mitra kerja sama</a>
                        <a href="{{ route('faq.index') }}" class="block px-3 py-2 font-medium text-navy hover:bg-sand hover:text-teal">Pertanyaan umum</a>
                        @if ($publishedPages->isNotEmpty())
                            <div class="my-1 border-t border-line"></div>
                            @foreach ($publishedPages as $staticPage)
                                <a href="{{ route('pages.show', $staticPage->slug) }}" class="block px-3 py-2 font-medium text-navy hover:bg-sand hover:text-teal">{{ $staticPage->title }}</a>
                            @endforeach
                        @endif
                    </div>
                </details>

                <a href="{{ route('programs.index') }}" data-active="{{ request()->routeIs('programs.*') ? 'true' : 'false' }}" class="nav-underline rounded-[3px] px-3 py-2 transition-colors {{ request()->routeIs('programs.*') ? 'bg-sand text-navy' : 'text-ink hover:bg-white hover:text-teal' }}">Program</a>
                <a href="{{ route('posts.index') }}" data-active="{{ request()->routeIs('posts.*') ? 'true' : 'false' }}" class="nav-underline rounded-[3px] px-3 py-2 transition-colors {{ request()->routeIs('posts.*') ? 'bg-sand text-navy' : 'text-ink hover:bg-white hover:text-teal' }}">Warta</a>

                <details data-nav-dropdown class="relative">
                    <summary data-active="{{ $isKnowledgeActive ? 'true' : 'false' }}" class="nav-underline cursor-pointer list-none rounded-[3px] px-3 py-2 text-ink transition-colors hover:bg-white hover:text-teal {{ $isKnowledgeActive ? 'bg-sand text-navy' : '' }}">
                        Pengetahuan
                        <svg class="ml-1 inline h-3.5 w-3.5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9" /></svg>
                    </summary>
                    <div class="public-nav-menu absolute left-0 z-50 mt-3 w-56 border border-line bg-paper p-2 text-sm">
                        <a href="{{ route('infographics.index') }}" class="block px-3 py-2 font-medium text-navy hover:bg-sand hover:text-teal">Infografis</a>
                        <a href="{{ route('publications.index') }}" class="block px-3 py-2 font-medium text-navy hover:bg-sand hover:text-teal">Publikasi</a>
                        <a href="{{ route('gallery.index') }}" class="block px-3 py-2 font-medium text-navy hover:bg-sand hover:text-teal">Galeri</a>
                    </div>
                </details>
            </nav>

            <div class="hidden items-center gap-2 lg:flex text-sm font-semibold">
                <a href="{{ route('search') }}" aria-label="Cari konten" class="inline-flex items-center gap-2 border border-line bg-white px-3 py-2 text-navy transition-colors hover:border-teal hover:text-teal {{ request()->routeIs('search') ? 'border-teal text-teal' : '' }}">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="8" /><line x1="21" y1="21" x2="16.65" y2="16.65" /></svg>
                    <span>Cari</span>
                </a>
                <a href="{{ route('contact.create') }}" class="btn-hover inline-flex items-center gap-2 bg-teal px-3.5 py-2 text-white hover:bg-navy">Mari berkolaborasi <span aria-hidden="true">↗</span></a>
            </div>

            <details data-nav-dropdown class="relative lg:hidden">
                <summary class="cursor-pointer list-none border border-line bg-white px-3 py-2 text-sm font-semibold text-navy">
                    <svg class="mr-1 inline h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6" /><line x1="3" y1="12" x2="21" y2="12" /><line x1="3" y1="18" x2="21" y2="18" /></svg>
                    Menu
                </summary>
                <nav aria-label="Navigasi mobile" class="public-nav-menu absolute right-0 z-50 mt-3 w-[min(20rem,calc(100vw-2.5rem))] border border-line bg-paper p-3 text-sm font-semibold">
                    <a href="{{ route('home') }}" class="block px-3 py-2.5 text-navy hover:bg-sand">Beranda</a>
                    <p class="px-3 pb-1 pt-3 text-[10px] font-bold uppercase tracking-[0.16em] text-muted">Tentang</p>
                    @foreach ($aboutSections as $section)
                        <a href="{{ route('about.show', $section->slug) }}" class="block px-3 py-2 font-medium text-ink hover:bg-sand">{{ $section->title }}</a>
                    @endforeach
                    <a href="{{ route('organization.index') }}" class="block px-3 py-2 font-medium text-ink hover:bg-sand">Struktur organisasi</a>
                    <a href="{{ route('partners.index') }}" class="block px-3 py-2 font-medium text-ink hover:bg-sand">Mitra kerja sama</a>
                    <a href="{{ route('faq.index') }}" class="block px-3 py-2 font-medium text-ink hover:bg-sand">Pertanyaan umum</a>
                    <div class="my-2 border-t border-line"></div>
                    <a href="{{ route('programs.index') }}" class="block px-3 py-2 text-navy hover:bg-sand">Program</a>
                    <a href="{{ route('posts.index') }}" class="block px-3 py-2 text-navy hover:bg-sand">Warta</a>
                    <a href="{{ route('infographics.index') }}" class="block px-3 py-2 text-navy hover:bg-sand">Infografis</a>
                    <a href="{{ route('publications.index') }}" class="block px-3 py-2 text-navy hover:bg-sand">Publikasi</a>
                    <a href="{{ route('gallery.index') }}" class="block px-3 py-2 text-navy hover:bg-sand">Galeri</a>
                    <a href="{{ route('search') }}" class="block px-3 py-2 text-navy hover:bg-sand">Cari konten</a>
                    <a href="{{ route('contact.create') }}" class="mt-2 block bg-teal px-3 py-2.5 text-center text-white hover:bg-navy">Mari berkolaborasi</a>
                </nav>
            </details>
        </div>
    </div>
</header>
