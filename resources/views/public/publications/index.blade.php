<x-layouts.public title="Publikasi dan Dokumen">
    <section class="public-page-band border-b border-line">
        <div class="public-page-header mx-auto max-w-[1180px] px-4 py-10 sm:px-6 space-y-6">
            <header class="public-page-heading space-y-2">
                <p class="public-page-kicker">Pusat Dokumen Terbuka</p>
                <h1 class="public-page-title">Publikasi dan Dokumen</h1>
                <p class="public-page-description">
                    Laporan kegiatan, hasil kajian, policy brief, dan panduan lapangan yang dapat diunduh secara terbuka untuk riset dan edukasi.
                </p>
            </header>

            <nav aria-label="Saring jenis publikasi" class="public-filter text-sm">
                <a
                    href="{{ route('publications.index') }}"
                    class="rounded-[4px] border px-3.5 py-1.5 font-semibold transition-colors {{ request('jenis') ? 'border-line bg-paper text-navy hover:border-navy' : 'border-navy bg-navy text-white' }}"
                >
                    Semua
                </a>
                @foreach ($types as $type)
                    <a
                        href="{{ route('publications.index', ['jenis' => $type]) }}"
                        class="rounded-[4px] border px-3.5 py-1.5 font-semibold transition-colors {{ request('jenis') === $type ? 'border-navy bg-navy text-white' : 'border-line bg-paper text-navy hover:border-navy' }}"
                    >
                        {{ $type }}
                    </a>
                @endforeach
            </nav>
        </div>
    </section>

    <section class="public-page-content mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
        @if ($publications->isEmpty())
            <div class="border border-line bg-white p-8 rounded-[4px]">
                <p class="text-sm text-muted">Belum ada publikasi pada kategori ini.</p>
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($publications as $item)
                    @php
                        $cover = $item->coverMedia;
                        $showCover = $cover && $cover->isImage() && $cover->consent_status->allowsPublicDisplay();
                    @endphp
                    <article data-scroll-reveal class="public-card card-hover group overflow-hidden flex flex-col justify-between">
                        <div>
                            <a href="{{ route('publications.show', $item->slug) }}" data-public-media-frame class="public-media-frame block aspect-[16/10] w-full border-b border-line bg-sand/40 overflow-hidden">
                                @if ($showCover)
                                    <img
                                        src="{{ route('media.show', $cover) }}"
                                        alt="{{ $cover->alt_text }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.04]"
                                    >
                                @else
                                    <div class="flex h-full w-full flex-col items-center justify-center gap-1 bg-sand/60 p-4 text-center">
                                        <span class="rounded-[4px] border border-navy/20 bg-white px-2.5 py-1 text-xs font-bold text-navy">PDF</span>
                                        <span class="text-xs font-medium text-muted">{{ $item->type }} &middot; {{ $item->year }}</span>
                                    </div>
                                @endif
                            </a>

                            <div class="p-5 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <span class="rounded-[4px] bg-sand px-2.5 py-0.5 font-semibold text-navy">{{ $item->type }}</span>
                                    <span class="font-medium text-muted">{{ $item->year }} &middot; {{ $item->language }}</span>
                                </div>

                                <h2 class="text-lg font-bold leading-snug text-navy">
                                    <a href="{{ route('publications.show', $item->slug) }}" class="hover:text-teal hover:underline">
                                        {{ $item->title }}
                                    </a>
                                </h2>

                                @if ($item->authors)
                                    <p class="text-xs font-medium text-muted">{{ $item->authors }}</p>
                                @endif

                                @if ($item->summary)
                                    <p class="text-sm leading-relaxed text-ink">{{ \Illuminate\Support\Str::limit($item->summary, 130) }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="border-t border-line bg-paper/60 px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 text-xs">
                            @if ($item->fileMedia)
                                <a
                                    href="{{ route('publications.download', $item->slug) }}"
                                    class="inline-flex items-center gap-1.5 rounded-[4px] bg-teal px-3 py-1.5 font-semibold text-white hover:bg-navy"
                                >
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                        <polyline points="7 10 12 15 17 10" />
                                        <line x1="12" y1="15" x2="12" y2="3" />
                                    </svg>
                                    <span>Unduh ({{ $item->fileMedia->formattedSize() }})</span>
                                </a>
                            @endif

                            <a href="{{ route('publications.show', $item->slug) }}" class="font-semibold text-navy hover:text-teal hover:underline">
                                Detail &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($publications->hasPages())
                <div class="mt-8">{{ $publications->links() }}</div>
            @endif
        @endif
    </section>
</x-layouts.public>
