@php
    $tz = \App\Models\Setting::getValue('timezone', 'Asia/Jayapura');
@endphp

<x-layouts.public :title="$infographic->title" :description="$infographic->summary">
    <article data-scroll-reveal class="public-page-content mx-auto max-w-[1180px] px-4 py-10 sm:px-6 space-y-8">
        <header class="max-w-[70ch] space-y-3 border-b border-line pb-6">
            <div class="flex flex-wrap items-center gap-3 text-sm text-muted">
                @if ($infographic->category)
                    <span class="font-semibold text-navy">{{ $infographic->category }}</span>
                    <span>&middot;</span>
                @endif
                <span>Terbit {{ $infographic->published_at?->setTimezone($tz)->format('d M Y') }}</span>
            </div>

            <h1 class="text-3xl font-bold leading-tight text-navy sm:text-4xl">{{ $infographic->title }}</h1>

            @if ($infographic->summary)
                <p class="text-lg leading-relaxed text-muted">{{ $infographic->summary }}</p>
            @endif
        </header>

        <div data-scroll-reveal class="public-card max-w-[920px] p-3 sm:p-5">
            <x-data-figure :infographic="$infographic" />
        </div>

        <section data-scroll-reveal class="max-w-[70ch] border-l-2 border-sea pl-4 space-y-1">
            <h2 class="text-base font-bold text-navy">Deskripsi Tekstual</h2>
            <p class="text-base leading-relaxed text-ink">{{ $infographic->alt_text }}</p>
        </section>
    </article>
</x-layouts.public>
