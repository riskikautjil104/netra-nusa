<x-layouts.public title="Mitra Lembaga">
    <section class="mx-auto max-w-[1180px] px-4 py-10 sm:px-6 space-y-8">
        <div class="border-b border-line pb-6">
            <h1 class="text-3xl font-bold text-navy">Mitra Kerja Sama</h1>
            <p class="mt-2 max-w-[65ch] text-base text-muted">
                Lembaga, komunitas pesisir, dan institusi yang telah menyetujui pencantuman kerja sama bersama kami.
            </p>
        </div>

        @if ($partners->isEmpty())
            <p class="text-sm text-muted">Belum ada data mitra yang dipublikasikan.</p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($partners as $partner)
                    <article class="card-hover border border-line bg-white p-5 rounded-[4px] flex flex-col justify-between gap-4">
                        <div class="space-y-3">
                            @if ($partner->hasPublicLogo())
                                <div class="h-16 flex items-center">
                                    <img
                                        src="{{ route('media.show', $partner->logo) }}"
                                        alt="Logo {{ $partner->name }}"
                                        loading="lazy"
                                        class="max-h-14 w-auto object-contain"
                                    >
                                </div>
                            @endif
                            <h2 class="text-lg font-bold text-navy">{{ $partner->name }}</h2>
                            @if ($partner->description)
                                <p class="text-sm leading-relaxed text-ink">{{ $partner->description }}</p>
                            @endif
                        </div>

                        @if ($partner->website_url)
                            <p class="text-sm">
                                <a href="{{ $partner->website_url }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-teal hover:underline">
                                    Kunjungi situs mitra &rarr;
                                </a>
                            </p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.public>
