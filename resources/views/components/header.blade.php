@php
    $siteName = \App\Models\Setting::getValue('site_name', 'NETRA NUSA');
    $aboutSections = \App\Models\AboutSection::publicSections();
    $publishedPages = \Illuminate\Support\Facades\Schema::hasTable('pages')
        ? \App\Models\Page::query()->visible()->orderBy('title')->get()
        : collect();
    $isAboutActive = request()->routeIs('about.*', 'organization.*', 'partners.*', 'pages.*');
@endphp

<header class="sticky top-0 z-40 border-b border-line bg-white">
    <div class="mx-auto flex max-w-[1180px] items-center justify-between gap-4 px-4 py-3 sm:px-6">
        {{-- Brand --}}
        <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
            <img
                src="{{ asset('logo/logo.jpeg') }}"
                alt="Logo {{ $siteName }}"
                class="h-10 w-10 rounded-full border border-line bg-white object-cover transition-transform duration-200 group-hover:scale-105"
            >
            <div class="leading-tight">
                <span class="block font-heading text-base font-bold tracking-tight text-navy group-hover:text-teal">
                    {{ $siteName }}
                </span>
                <span class="hidden sm:block text-[11px] font-medium text-muted">
                    Ekologi Laut &amp; Pesisir
                </span>
            </div>
        </a>

        {{-- Desktop Navigation --}}
        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-1 text-sm font-semibold">
            <a
                href="{{ route('home') }}"
                data-active="{{ request()->routeIs('home') ? 'true' : 'false' }}"
                class="nav-underline rounded-[4px] px-3 py-2 transition-colors {{ request()->routeIs('home') ? 'bg-sand text-navy' : 'text-ink hover:bg-paper hover:text-teal' }}"
            >
                Beranda
            </a>

            <details data-nav-dropdown class="relative">
                <summary data-active="{{ $isAboutActive ? 'true' : 'false' }}" class="nav-underline cursor-pointer list-none inline-flex items-center gap-1.5 rounded-[4px] px-3 py-2 transition-colors {{ $isAboutActive ? 'bg-sand text-navy' : 'text-ink hover:bg-paper hover:text-teal' }}">
                    <span>Tentang Kami</span>
                    <svg class="h-3.5 w-3.5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="6 9 12 15 18 9" />
                    </svg>
                </summary>
                <div class="absolute left-0 z-50 mt-2 w-60 rounded-[4px] border border-line bg-white py-1.5 text-sm">
                    @foreach ($aboutSections as $section)
                        <a
                            href="{{ route('about.show', $section->slug) }}"
                            class="block px-4 py-2 font-medium text-navy hover:bg-paper hover:text-teal {{ request()->is('tentang/'.$section->slug) ? 'bg-sand/60 text-teal' : '' }}"
                        >
                            {{ $section->title }}
                        </a>
                    @endforeach
                    @if ($aboutSections->isNotEmpty())
                        <div class="my-1 border-t border-line"></div>
                    @endif
                    <a
                        href="{{ route('organization.index') }}"
                        class="block px-4 py-2 font-medium text-navy hover:bg-paper hover:text-teal {{ request()->routeIs('organization.*') ? 'bg-sand/60 text-teal' : '' }}"
                    >
                        Struktur Organisasi
                    </a>
                    <a
                        href="{{ route('partners.index') }}"
                        class="block px-4 py-2 font-medium text-navy hover:bg-paper hover:text-teal {{ request()->routeIs('partners.*') ? 'bg-sand/60 text-teal' : '' }}"
                    >
                        Mitra Kerja Sama
                    </a>
                    @if ($publishedPages->isNotEmpty())
                        <div class="my-1 border-t border-line"></div>
                        @foreach ($publishedPages as $staticPage)
                            <a
                                href="{{ route('pages.show', $staticPage->slug) }}"
                                class="block px-4 py-2 font-medium text-navy hover:bg-paper hover:text-teal {{ request()->is('halaman/'.$staticPage->slug) ? 'bg-sand/60 text-teal' : '' }}"
                            >
                                {{ $staticPage->title }}
                            </a>
                        @endforeach
                    @endif
                </div>
            </details>

            <a
                href="{{ route('programs.index') }}"
                data-active="{{ request()->routeIs('programs.*') ? 'true' : 'false' }}"
                class="nav-underline rounded-[4px] px-3 py-2 transition-colors {{ request()->routeIs('programs.*') ? 'bg-sand text-navy' : 'text-ink hover:bg-paper hover:text-teal' }}"
            >
                Program
            </a>
            <a
                href="{{ route('infographics.index') }}"
                data-active="{{ request()->routeIs('infographics.*') ? 'true' : 'false' }}"
                class="nav-underline rounded-[4px] px-3 py-2 transition-colors {{ request()->routeIs('infographics.*') ? 'bg-sand text-navy' : 'text-ink hover:bg-paper hover:text-teal' }}"
            >
                Infografis
            </a>
            <a
                href="{{ route('publications.index') }}"
                data-active="{{ request()->routeIs('publications.*') ? 'true' : 'false' }}"
                class="nav-underline rounded-[4px] px-3 py-2 transition-colors {{ request()->routeIs('publications.*') ? 'bg-sand text-navy' : 'text-ink hover:bg-paper hover:text-teal' }}"
            >
                Publikasi
            </a>
            <a
                href="{{ route('posts.index') }}"
                data-active="{{ request()->routeIs('posts.*') ? 'true' : 'false' }}"
                class="nav-underline rounded-[4px] px-3 py-2 transition-colors {{ request()->routeIs('posts.*') ? 'bg-sand text-navy' : 'text-ink hover:bg-paper hover:text-teal' }}"
            >
                Berita
            </a>
            <a
                href="{{ route('gallery.index') }}"
                data-active="{{ request()->routeIs('gallery.*') ? 'true' : 'false' }}"
                class="nav-underline rounded-[4px] px-3 py-2 transition-colors {{ request()->routeIs('gallery.*') ? 'bg-sand text-navy' : 'text-ink hover:bg-paper hover:text-teal' }}"
            >
                Galeri
            </a>
        </nav>

        {{-- Desktop Actions --}}
        <div class="hidden lg:flex items-center gap-2.5 text-sm font-semibold">
            <a
                href="{{ route('search') }}"
                aria-label="Cari konten"
                class="inline-flex items-center gap-1.5 rounded-[4px] border border-line bg-paper px-3 py-2 text-navy hover:border-navy {{ request()->routeIs('search') ? 'border-navy bg-sand' : '' }}"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg>
                <span>Cari</span>
            </a>

            <a
                href="{{ route('contact.create') }}"
                class="btn-hover inline-flex items-center rounded-[4px] bg-teal px-3.5 py-2 text-white hover:bg-navy"
            >
                Kontak
            </a>

            @auth
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="btn-hover inline-flex items-center rounded-[4px] border border-navy bg-navy px-3 py-2 text-white hover:bg-teal hover:border-teal"
                >
                    CMS Admin
                </a>
            @endauth
        </div>

        {{-- Mobile Menu --}}
        <details data-nav-dropdown class="lg:hidden relative">
            <summary class="cursor-pointer list-none inline-flex items-center gap-2 rounded-[4px] border border-line bg-paper px-3 py-2 text-sm font-semibold text-navy">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6" />
                    <line x1="3" y1="12" x2="21" y2="12" />
                    <line x1="3" y1="18" x2="21" y2="18" />
                </svg>
                <span>Menu</span>
            </summary>

            <nav aria-label="Navigasi mobile" class="absolute right-0 z-50 mt-2 w-72 rounded-[4px] border border-line bg-white p-3 space-y-1 text-sm font-semibold">
                <a href="{{ route('home') }}" class="block rounded-[4px] px-3 py-2 text-navy hover:bg-paper">Beranda</a>

                <p class="px-3 pt-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-muted">Tentang Kami</p>
                @foreach ($aboutSections as $section)
                    <a href="{{ route('about.show', $section->slug) }}" class="block rounded-[4px] px-3 py-1.5 font-medium text-ink hover:bg-paper">{{ $section->title }}</a>
                @endforeach
                <a href="{{ route('organization.index') }}" class="block rounded-[4px] px-3 py-1.5 font-medium text-ink hover:bg-paper">Struktur Organisasi</a>
                <a href="{{ route('partners.index') }}" class="block rounded-[4px] px-3 py-1.5 font-medium text-ink hover:bg-paper">Mitra Kerja Sama</a>
                @foreach ($publishedPages as $staticPage)
                    <a href="{{ route('pages.show', $staticPage->slug) }}" class="block rounded-[4px] px-3 py-1.5 font-medium text-ink hover:bg-paper">{{ $staticPage->title }}</a>
                @endforeach

                <div class="my-1.5 border-t border-line"></div>
                <a href="{{ route('programs.index') }}" class="block rounded-[4px] px-3 py-2 text-navy hover:bg-paper">Program</a>
                <a href="{{ route('infographics.index') }}" class="block rounded-[4px] px-3 py-2 text-navy hover:bg-paper">Infografis</a>
                <a href="{{ route('publications.index') }}" class="block rounded-[4px] px-3 py-2 text-navy hover:bg-paper">Publikasi</a>
                <a href="{{ route('posts.index') }}" class="block rounded-[4px] px-3 py-2 text-navy hover:bg-paper">Berita</a>
                <a href="{{ route('gallery.index') }}" class="block rounded-[4px] px-3 py-2 text-navy hover:bg-paper">Galeri</a>
                <a href="{{ route('search') }}" class="block rounded-[4px] px-3 py-2 text-navy hover:bg-paper">Cari Konten</a>
                <a href="{{ route('contact.create') }}" class="block rounded-[4px] bg-teal px-3 py-2 text-center text-white hover:bg-navy">Kontak</a>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-[4px] bg-navy px-3 py-2 text-center text-white">CMS Admin</a>
                @endauth
            </nav>
        </details>
    </div>
</header>
