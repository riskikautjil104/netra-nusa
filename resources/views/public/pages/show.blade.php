@php
    $safeBody = app(\App\Support\HtmlSanitizer::class)->sanitize($page->body);
@endphp

<x-layouts.public :title="$page->seo_title ?: $page->title" :description="$page->seo_description">
    <section class="public-page-band border-b border-line">
        <div class="public-page-header mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
            <nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-2 text-xs font-medium text-muted">
                <a href="{{ route('home') }}" class="hover:text-teal hover:underline">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-navy">{{ $page->title }}</span>
            </nav>

            @if (! empty($isPreview))
                <div class="mb-4 rounded-[4px] border border-sea bg-sand px-4 py-3 text-sm font-semibold text-navy">
                    Mode Pratinjau Halaman ({{ $page->status->label() }}) &mdash; Konten ini belum tentu tampil untuk publik.
                </div>
            @endif

            <header class="public-page-heading">
                <p class="public-page-kicker">Pengetahuan Terbuka</p>
                <h1 class="public-page-title">{{ $page->title }}</h1>
            </header>
        </div>
    </section>

    <article data-scroll-reveal class="public-page-content mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
        <div class="public-card p-6 sm:p-10">
            <div class="rte-content max-w-[70ch] text-base leading-[1.7] text-ink sm:text-[18px]">
                {!! $safeBody !!}
            </div>
        </div>
    </article>
</x-layouts.public>
