@php
    $safeBody = app(\App\Support\HtmlSanitizer::class)->sanitize($program->body);
    $featured = $program->featuredMedia;
    $showFeatured = $featured && $featured->isImage() && $featured->consent_status->allowsPublicDisplay();
@endphp

<x-layouts.public :title="$program->title" :description="$program->summary">
    <article data-scroll-reveal class="public-page-content mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
        <header class="max-w-[70ch] space-y-4 border-b border-line pb-6">
            <div class="flex flex-wrap items-center gap-3 text-sm text-muted">
                <span class="font-semibold text-navy">{{ $program->isDefaultContent() ? 'Fokus Kerja' : $program->status->label() }}</span>
                @if ($program->location)
                    <span>&middot;</span>
                    <span>{{ $program->location }}</span>
                @endif
                @if ($program->starts_on)
                    <span>&middot;</span>
                    <span>
                        {{ $program->starts_on->format('d M Y') }}
                        &ndash;
                        {{ $program->ends_on ? $program->ends_on->format('d M Y') : 'Berjalan' }}
                    </span>
                @endif
            </div>

            <h1 class="text-3xl font-bold leading-tight text-navy sm:text-4xl">{{ $program->title }}</h1>
            <p class="text-lg leading-relaxed text-muted">{{ $program->summary }}</p>
            </header>

        @if ($showFeatured)
            <figure class="mt-8 max-w-[880px]">
                <div data-public-media-frame class="public-media-frame rounded-[4px] border border-line">
                    <img
                        src="{{ route('media.show', $featured) }}"
                        alt="{{ $featured->alt_text }}"
                        class="w-full max-h-[520px] object-cover"
                    >
                </div>
                <figcaption class="mt-2 text-sm text-muted">
                    @if ($featured->caption)
                        {{ $featured->caption }} &middot;
                    @endif
                    Kredit foto: {{ $featured->credit }}
                </figcaption>
            </figure>
        @endif

        @if ($program->objectives)
            <section data-scroll-reveal class="mt-8 max-w-[70ch] border-l-2 border-sea pl-4 space-y-1">
                <h2 class="text-base font-bold text-navy">Tujuan Program</h2>
                <p class="text-base leading-relaxed text-ink whitespace-pre-line">{{ $program->objectives }}</p>
            </section>
        @endif

        <div class="rte-content mt-8 max-w-[70ch] text-base leading-[1.65] text-ink sm:text-[18px]">
            {!! $safeBody !!}
        </div>
    </article>
</x-layouts.public>
