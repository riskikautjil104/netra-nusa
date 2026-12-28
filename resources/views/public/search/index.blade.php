<x-layouts.public title="Pencarian Konten">
    <section class="public-page-content mx-auto max-w-[1180px] px-4 py-10 sm:px-6 space-y-8">
        <header data-scroll-reveal class="public-page-heading border-b border-line pb-6 space-y-4">
            <p class="public-page-kicker">Arsip Pengetahuan</p>
            <h1 class="public-page-title">Pencarian Konten</h1>
            <form method="GET" action="{{ route('search') }}" class="flex flex-wrap gap-3 max-w-[600px]">
                <label for="q" class="sr-only">Kata kunci pencarian</label>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $q }}"
                    placeholder="Cari berita, program, infografis, atau publikasi..."
                    class="flex-1 min-w-[220px] rounded-[4px] border border-line bg-white px-3.5 py-2 text-base text-ink focus:border-teal focus:outline-none"
                >
                <x-button type="submit">Cari</x-button>
            </form>
        </header>

        @if ($q === '')
            <p class="text-sm text-muted">Masukkan kata kunci minimal 2 karakter untuk mencari konten publik.</p>
        @elseif ($totalResults === 0)
            <p class="text-sm text-muted">Tidak ditemukan konten publik untuk kata kunci &ldquo;{{ $q }}&rdquo;.</p>
        @else
            <p class="text-sm text-muted">Ditemukan {{ $totalResults }} hasil untuk &ldquo;<strong class="text-navy">{{ $q }}</strong>&rdquo;.</p>

            <div class="space-y-8">
                @if ($posts->isNotEmpty())
                    <section data-scroll-reveal class="space-y-3">
                        <h2 class="public-section-title text-xl font-bold text-navy">Berita dan Artikel</h2>
                        <ul class="divide-y divide-line border-y border-line">
                            @foreach ($posts as $post)
                                <li class="public-list-row py-3">
                                    <a href="{{ route('posts.show', $post->slug) }}" class="font-semibold text-navy hover:text-teal hover:underline">{{ $post->title }}</a>
                                    @if ($post->excerpt)
                                        <p class="mt-1 text-sm text-muted">{{ $post->excerpt }}</p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($programs->isNotEmpty())
                    <section data-scroll-reveal class="space-y-3">
                        <h2 class="public-section-title text-xl font-bold text-navy">Program Kerja</h2>
                        <ul class="divide-y divide-line border-y border-line">
                            @foreach ($programs as $program)
                                <li class="public-list-row py-3">
                                    <a href="{{ route('programs.show', $program->slug) }}" class="font-semibold text-navy hover:text-teal hover:underline">{{ $program->title }}</a>
                                    <p class="mt-1 text-sm text-muted">{{ $program->summary }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($infographics->isNotEmpty())
                    <section data-scroll-reveal class="space-y-3">
                        <h2 class="public-section-title text-xl font-bold text-navy">Infografis</h2>
                        <ul class="divide-y divide-line border-y border-line">
                            @foreach ($infographics as $item)
                                <li class="public-list-row py-3">
                                    <a href="{{ route('infographics.show', $item->slug) }}" class="font-semibold text-navy hover:text-teal hover:underline">{{ $item->title }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($publications->isNotEmpty())
                    <section data-scroll-reveal class="space-y-3">
                        <h2 class="public-section-title text-xl font-bold text-navy">Publikasi</h2>
                        <ul class="divide-y divide-line border-y border-line">
                            @foreach ($publications as $item)
                                <li class="public-list-row py-3">
                                    <a href="{{ route('publications.show', $item->slug) }}" class="font-semibold text-navy hover:text-teal hover:underline">{{ $item->title }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($aboutSections->isNotEmpty())
                    <section data-scroll-reveal class="space-y-3">
                        <h2 class="public-section-title text-xl font-bold text-navy">Tentang Lembaga</h2>
                        <ul class="divide-y divide-line border-y border-line">
                            @foreach ($aboutSections as $section)
                                <li class="public-list-row py-3">
                                    <a href="{{ route('about.show', $section->slug) }}" class="font-semibold text-navy hover:text-teal hover:underline">{{ $section->title }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($faqs->isNotEmpty())
                    <section data-scroll-reveal class="space-y-3">
                        <h2 class="public-section-title text-xl font-bold text-navy">Pertanyaan Umum (FAQ)</h2>
                        <ul class="divide-y divide-line border-y border-line">
                            @foreach ($faqs as $faq)
                                <li class="public-list-row py-3">
                                    <a href="{{ route('faq.index') }}" class="font-semibold text-navy hover:text-teal hover:underline">{{ $faq->question }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>
        @endif
    </section>
</x-layouts.public>
