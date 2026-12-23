<x-layouts.public title="Infografis">
    <section class="w-full border-b border-line bg-white">
        <div class="mx-auto max-w-[1180px] px-4 py-10 sm:px-6 space-y-6">
            <header class="max-w-[70ch] space-y-2">
                <p class="text-xs font-bold uppercase tracking-wider text-teal">Visualisasi Data Terverifikasi</p>
                <h1 class="text-3xl font-bold text-navy sm:text-4xl">Infografis dan Data</h1>
                <p class="text-base leading-relaxed text-muted">
                    Ringkasan visual data ekologi laut dan pesisir yang dilengkapi sumber resmi, periode data, dan catatan metodologi.
                </p>
            </header>

            <nav aria-label="Saring kategori infografis" class="flex flex-wrap gap-2 text-sm">
                <a
                    href="{{ route('infographics.index') }}"
                    class="rounded-[4px] border px-3.5 py-1.5 font-semibold transition-colors {{ request('kategori') ? 'border-line bg-paper text-navy hover:border-navy' : 'border-navy bg-navy text-white' }}"
                >
                    Semua
                </a>
                @foreach ($categories as $category)
                    <a
                        href="{{ route('infographics.index', ['kategori' => $category]) }}"
                        class="rounded-[4px] border px-3.5 py-1.5 font-semibold transition-colors {{ request('kategori') === $category ? 'border-navy bg-navy text-white' : 'border-line bg-paper text-navy hover:border-navy' }}"
                    >
                        {{ $category }}
                    </a>
                @endforeach
            </nav>
        </div>
    </section>

    <section class="mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
        @if ($infographics->isEmpty())
            <div class="border border-line bg-white p-8 rounded-[4px]">
                <p class="text-sm text-muted">Belum ada infografis yang diterbitkan.</p>
            </div>
        @else
            <div class="grid gap-8 md:grid-cols-2">
                @foreach ($infographics as $item)
                    <article class="flex flex-col justify-between space-y-3">
                        <x-data-figure :infographic="$item" />
                        <div class="flex items-center justify-between px-1 text-sm">
                            <span class="text-xs font-medium text-muted">{{ $item->category ?? 'Umum' }}</span>
                            <a href="{{ route('infographics.show', $item->slug) }}" class="font-semibold text-teal hover:underline">
                                Buka detail &amp; deskripsi lengkap &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($infographics->hasPages())
                <div class="mt-8">{{ $infographics->links() }}</div>
            @endif
        @endif
    </section>
</x-layouts.public>
