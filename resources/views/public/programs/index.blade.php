<x-layouts.public title="Program Kerja">
    <section class="public-page-band border-b border-line">
        <div class="public-page-header mx-auto max-w-[1180px] px-4 py-10 sm:px-6 space-y-6">
            <header class="public-page-heading space-y-2">
                <p class="public-page-kicker">Mandat &amp; Ruang Lingkup</p>
                <h1 class="public-page-title">Program Kerja</h1>
                <p class="public-page-description">
                    Dokumentasi program riset, pemantauan ekosistem laut, dan pendampingan masyarakat pesisir beserta status pelaksanaannya.
                </p>
            </header>

            <nav aria-label="Saring status program" class="public-filter text-sm">
                <a
                    href="{{ route('programs.index') }}"
                    class="rounded-[4px] border px-3.5 py-1.5 font-semibold transition-colors {{ request('status') ? 'border-line bg-paper text-navy hover:border-navy' : 'border-navy bg-navy text-white' }}"
                >
                    Semua
                </a>
                @foreach ($statuses as $status)
                    <a
                        href="{{ route('programs.index', ['status' => $status->value]) }}"
                        class="rounded-[4px] border px-3.5 py-1.5 font-semibold transition-colors {{ request('status') === $status->value ? 'border-navy bg-navy text-white' : 'border-line bg-paper text-navy hover:border-navy' }}"
                    >
                        {{ $status->label() }}
                    </a>
                @endforeach
            </nav>
        </div>
    </section>

    <section class="public-page-content mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
        @if ($programs->isEmpty())
            <div class="border border-line bg-white p-8 rounded-[4px]">
                <p class="text-sm text-muted">Belum ada program kerja yang dipublikasikan.</p>
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($programs as $program)
                    @php
                        $featured = $program->featuredMedia;
                        $showFeatured = $featured && $featured->isImage() && $featured->consent_status->allowsPublicDisplay();
                    @endphp
                    <article data-scroll-reveal class="public-card card-hover group overflow-hidden flex flex-col justify-between">
                        <div>
                            <a href="{{ route('programs.show', $program->slug) }}" data-public-media-frame class="public-media-frame block aspect-[16/10] w-full border-b border-line bg-sand/40 overflow-hidden">
                                @if ($showFeatured)
                                    <img
                                        src="{{ route('media.show', $featured) }}"
                                        alt="{{ $featured->alt_text }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.04]"
                                    >
                                @else
                                    <div class="flex h-full w-full items-center justify-center bg-sand/60 p-4 text-center">
                                        <span class="rounded-[4px] border border-navy/20 bg-white px-3 py-1 text-xs font-bold text-navy">
                                            {{ $program->isDefaultContent() ? 'Fokus Kerja' : $program->status->label() }}
                                        </span>
                                    </div>
                                @endif
                            </a>

                            <div class="p-5 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <span class="rounded-[4px] bg-sand px-2.5 py-0.5 font-semibold text-navy">{{ $program->isDefaultContent() ? 'Fokus Kerja' : $program->status->label() }}</span>
                                    @if ($program->starts_on)
                                        <span class="text-muted">
                                            {{ $program->starts_on->format('M Y') }} &ndash; {{ $program->ends_on ? $program->ends_on->format('M Y') : 'Berjalan' }}
                                        </span>
                                    @endif
                                </div>

                                <h2 class="text-lg font-bold leading-snug text-navy">
                                    <a href="{{ route('programs.show', $program->slug) }}" class="hover:text-teal hover:underline">
                                        {{ $program->title }}
                                    </a>
                                </h2>

                                <p class="text-sm leading-relaxed text-ink">{{ \Illuminate\Support\Str::limit($program->summary, 130) }}</p>
                            </div>
                        </div>

                        <div class="border-t border-line bg-paper/60 px-5 py-3 flex items-center justify-between gap-3 text-xs">
                            <span class="text-muted">{{ $program->location ?? 'Wilayah kerja lembaga' }}</span>
                            <a href="{{ route('programs.show', $program->slug) }}" class="font-semibold text-teal hover:underline">
                                Rincian program &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($programs->hasPages())
                <div class="mt-8">{{ $programs->links() }}</div>
            @endif
        @endif
    </section>
</x-layouts.public>
