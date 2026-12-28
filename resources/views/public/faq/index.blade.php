@php
    $sanitizer = app(\App\Support\HtmlSanitizer::class);
@endphp

<x-layouts.public title="Pertanyaan Umum (FAQ)" description="Jawaban atas pertanyaan yang sering diajukan mengenai NETRA NUSA, program, data, dan kolaborasi.">
    <section class="public-page-band border-b border-line">
        <div class="public-page-header mx-auto max-w-[1180px] px-4 py-10 sm:px-6 space-y-6">
            <header class="public-page-heading space-y-2">
                <p class="public-page-kicker">Pusat Informasi</p>
                <h1 class="public-page-title">Pertanyaan yang Sering Diajukan (FAQ)</h1>
                <p class="public-page-description">
                    Penjelasan ringkas mengenai peran lembaga, akses publikasi dan data, serta cara berkolaborasi.
                </p>
            </header>

            @if ($categories->isNotEmpty())
            <nav aria-label="Saring kategori FAQ" class="public-filter text-sm">
                    <a
                        href="{{ route('faq.index') }}"
                        class="rounded-[4px] border px-3.5 py-1.5 font-semibold transition-colors {{ request('kategori') ? 'border-line bg-paper text-navy hover:border-navy' : 'border-navy bg-navy text-white' }}"
                    >
                        Semua
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('faq.index', ['kategori' => $category]) }}"
                            class="rounded-[4px] border px-3.5 py-1.5 font-semibold transition-colors {{ request('kategori') === $category ? 'border-navy bg-navy text-white' : 'border-line bg-paper text-navy hover:border-navy' }}"
                        >
                            {{ $category }}
                        </a>
                    @endforeach
                </nav>
            @endif
        </div>
    </section>

    <section class="public-page-content mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
        <div class="grid gap-10 md:grid-cols-12 items-start">
            <div class="md:col-span-8 space-y-3">
                @forelse ($faqs as $faq)
                    <details data-scroll-reveal class="public-card card-hover group" @if ($loop->first) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 text-left font-bold text-navy hover:text-teal">
                            <div class="space-y-1">
                                @if ($faq->category)
                                    <span class="inline-block rounded-[4px] bg-sand px-2 py-0.5 text-[11px] font-semibold text-navy">
                                        {{ $faq->category }}
                                    </span>
                                @endif
                                <span class="block text-base">{{ $faq->question }}</span>
                            </div>
                            <svg class="h-4 w-4 shrink-0 text-muted transition-transform duration-200 group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </summary>
                        <div class="rte-content border-t border-line px-5 py-4 text-sm leading-[1.7] text-ink sm:text-base">
                            {!! $sanitizer->sanitize($faq->answer) !!}
                        </div>
                    </details>
                @empty
                    <div class="border border-line bg-white p-8 rounded-[4px]">
                        <p class="text-sm text-muted">Belum ada pertanyaan yang dipublikasikan.</p>
                    </div>
                @endforelse
            </div>

            <aside data-scroll-reveal class="public-card md:col-span-4 p-6 space-y-4">
                <h2 class="text-lg font-bold text-navy">Masih Ada Pertanyaan?</h2>
                <p class="text-sm leading-relaxed text-ink">
                    Jika pertanyaan Anda belum terjawab di halaman ini, silakan kirim pesan atau ajukan permintaan data melalui formulir kontak resmi.
                </p>
                <a href="{{ route('contact.create') }}" class="btn-hover inline-flex w-full items-center justify-center rounded-[4px] bg-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                    Hubungi Kami
                </a>
            </aside>
        </div>
    </section>
</x-layouts.public>
