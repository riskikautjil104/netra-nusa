@php
    $safeBody = app(\App\Support\HtmlSanitizer::class)->sanitize($section->body);
@endphp

<x-layouts.public :title="$section->title">
    <section class="w-full border-b border-line bg-white">
        <div class="mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
            <header class="max-w-[70ch] space-y-2">
                <p class="text-xs font-bold uppercase tracking-wider text-teal">Tentang Kami</p>
                <h1 class="text-3xl font-bold leading-tight text-navy sm:text-4xl">{{ $section->title }}</h1>
            </header>
        </div>
    </section>

    <section class="mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
        <div class="grid gap-8 md:grid-cols-12 items-start">
            <aside class="md:col-span-3 md:sticky md:top-24 border border-line bg-white p-4 rounded-[4px]">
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

            <article class="md:col-span-9 border border-line bg-white p-6 sm:p-10 rounded-[4px]">
                <div class="rte-content max-w-[70ch] text-base leading-[1.7] text-ink sm:text-[18px]">
                    {!! $safeBody !!}
                </div>
            </article>
        </div>
    </section>
</x-layouts.public>
