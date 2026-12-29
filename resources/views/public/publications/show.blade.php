@php
    $cover = $publication->coverMedia;
    $showCover = $cover && $cover->isImage() && $cover->consent_status->allowsPublicDisplay();
@endphp

<x-layouts.public :title="$publication->title" :description="$publication->summary">
    <article data-scroll-reveal class="public-page-content mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
        <div class="grid gap-8 md:grid-cols-12 items-start">
            <div class="{{ $showCover ? 'md:col-span-8' : 'md:col-span-12' }} space-y-6">
                <header class="space-y-3 border-b border-line pb-6">
                    <div class="flex flex-wrap items-center gap-3 text-sm text-muted">
                        <span class="font-semibold text-navy">{{ $publication->type }}</span>
                        <span>&middot;</span>
                        <span>Tahun {{ $publication->year }}</span>
                        <span>&middot;</span>
                        <span>{{ $publication->language }}</span>
                    </div>

                    <h1 class="text-3xl font-bold leading-tight text-navy sm:text-4xl">{{ $publication->title }}</h1>

                    @if ($publication->authors)
                        <p class="text-sm text-muted">Penerbit / Penulis: <strong class="text-ink">{{ $publication->authors }}</strong></p>
                    @endif
                </header>

                @if ($publication->summary)
                    <div class="max-w-[70ch] text-base leading-[1.65] text-ink sm:text-[18px]">
                        <p>{{ $publication->summary }}</p>
                    </div>
                @endif

                <dl class="grid gap-4 border-y border-line py-5 text-sm sm:grid-cols-2 max-w-[70ch]">
                    @if ($publication->identifier)
                        <div>
                            <dt class="font-semibold text-navy">DOI / ISBN</dt>
                            <dd class="text-muted">{{ $publication->identifier }}</dd>
                        </div>
                    @endif
                    @if ($publication->license)
                        <div>
                            <dt class="font-semibold text-navy">Lisensi</dt>
                            <dd class="text-muted">{{ $publication->license }}</dd>
                        </div>
                    @endif
                    @if ($publication->fileMedia)
                        <div>
                            <dt class="font-semibold text-navy">Format &amp; Ukuran</dt>
                            <dd class="text-muted">PDF ({{ $publication->fileMedia->formattedSize() }})</dd>
                        </div>
                    @endif
                </dl>

                @if ($publication->fileMedia)
                    <div>
                        <a href="{{ route('publications.download', $publication->slug) }}" class="inline-flex items-center rounded-[4px] bg-teal px-5 py-3 text-sm font-semibold text-white hover:bg-navy">
                            Unduh laporan (PDF, {{ $publication->fileMedia->formattedSize() }})
                        </a>
                    </div>
                @endif
            </div>

            @if ($showCover)
                <figure data-scroll-reveal class="public-card md:col-span-4 overflow-hidden p-3">
                    <div data-public-media-frame class="public-media-frame rounded-[4px] border border-line">
                        <img
                            src="{{ route('media.show', $cover) }}"
                            alt="{{ $cover->alt_text }}"
                            class="w-full object-cover"
                        >
                    </div>
                    <figcaption class="mt-2 text-xs text-muted">Sampul &middot; Kredit: {{ $cover->credit }}</figcaption>
                </figure>
            @endif
        </div>
    </article>
</x-layouts.public>
