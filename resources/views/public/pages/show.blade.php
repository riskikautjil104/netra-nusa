@php
    $safeBody = app(\App\Support\HtmlSanitizer::class)->sanitize($page->body);
@endphp

<x-layouts.public :title="$page->seo_title ?: $page->title" :description="$page->seo_description">
    <section class="w-full border-b border-line bg-white">
        <div class="mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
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

            <header class="max-w-[70ch]">
                <h1 class="text-3xl font-bold leading-tight text-navy sm:text-4xl">{{ $page->title }}</h1>
            </header>
        </div>
    </section>

    <article class="mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
        <div class="border border-line bg-white p-6 sm:p-10 rounded-[4px]">
            <div class="rte-content max-w-[70ch] text-base leading-[1.7] text-ink sm:text-[18px]">
                {!! $safeBody !!}
            </div>
        </div>
    </article>
</x-layouts.public>
