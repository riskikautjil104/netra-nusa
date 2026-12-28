@php
    $safeBody = app(\App\Support\HtmlSanitizer::class)->sanitize($section->body);
@endphp

<x-layouts.public :title="$section->title">
    <section class="public-page-band border-b border-line">
        <div class="public-page-header mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
            <header class="public-page-heading space-y-2">
                <p class="public-page-kicker">Tentang Kami</p>
                <h1 class="public-page-title">{{ $section->title }}</h1>
            </header>
        </div>
    </section>

    <section class="public-page-content mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
        <div class="grid gap-8 md:grid-cols-12 items-start">
            <aside data-scroll-reveal class="public-card md:col-span-3 md:sticky md:top-24 p-4">
                <p class="px-2 pb-2 text-xs font-bold uppercase tracking-wide text-muted">Navigasi Tentang Kami</p>
                <nav aria-label="Navigasi Tentang Kami" class="space-y-1 text-sm">
                    @foreach ($allSections as $item)
                        <a
                            href="{{ route('about.show', $item->slug) }}"
                            class="block rounded-[4px] px-3 py-2 font-semibold transition-colors {{ $item->slug === $section->slug ? 'bg-navy text-white' : 'text-navy hover:bg-paper hover:text-teal' }}"
                        >
                            {{ $item->title }}
                        </a>
                    @endforeach
                    <div class="my-2 border-t border-line"></div>
                    <a href="{{ route('organization.index') }}" class="block rounded-[4px] px-3 py-2 font-semibold text-navy hover:bg-paper hover:text-teal">
                        Struktur Organisasi
                    </a>
                    <a href="{{ route('partners.index') }}" class="block rounded-[4px] px-3 py-2 font-semibold text-navy hover:bg-paper hover:text-teal">
                        Mitra Kerja Sama
                    </a>
                </nav>
            </aside>

            <article data-scroll-reveal class="public-card md:col-span-9 p-6 sm:p-10">
                <div class="rte-content max-w-[70ch] text-base leading-[1.7] text-ink sm:text-[18px]">
                    {!! $safeBody !!}
                </div>
            </article>
        </div>
    </section>
</x-layouts.public>
