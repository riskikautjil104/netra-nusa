<x-layouts.public title="Galeri Dokumentasi" description="Dokumentasi kegiatan dan ekosistem laut serta pesisir NETRA NUSA.">
    <section class="w-full border-b border-line bg-white">
        <div class="mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
            <header class="max-w-[70ch] space-y-2">
                <p class="text-xs font-bold uppercase tracking-wider text-teal">Dokumentasi Lapangan</p>
                <h1 class="text-3xl font-bold text-navy sm:text-4xl">Galeri</h1>
                <p class="text-base leading-relaxed text-muted">
                    Kumpulan foto kegiatan, pemantauan ekosistem, dan kerja bersama masyarakat pesisir yang telah disetujui untuk ditampilkan kepada publik.
                </p>
            </header>
        </div>
    </section>

    <section class="mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
        @if ($mediaAssets->isEmpty())
            <div class="border border-line bg-white p-8 rounded-[4px]">
                <p class="text-sm text-muted">Belum ada dokumentasi foto yang dipublikasikan.</p>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($mediaAssets as $media)
                    <figure class="overflow-hidden rounded-[4px] border border-line bg-white">
                        <a href="{{ route('media.show', $media) }}" target="_blank" rel="noopener" class="group block aspect-[4/3] overflow-hidden bg-sand/40">
                            <img
                                src="{{ route('media.show', $media) }}"
                                alt="{{ $media->alt_text }}"
                                loading="lazy"
                                decoding="async"
                                class="h-full w-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.04]"
                            >
                        </a>
                        <figcaption class="space-y-2 p-4">
                            @if ($media->caption)
                                <p class="text-sm leading-relaxed text-ink">{{ $media->caption }}</p>
                            @endif
                            <p class="text-xs text-muted">Kredit foto: {{ $media->credit }}</p>
                            @if ($media->source || $media->license)
                                <p class="text-xs text-muted">
                                    @if ($media->source) Sumber: {{ $media->source }} @endif
                                    @if ($media->source && $media->license) &middot; @endif
                                    @if ($media->license) Lisensi: {{ $media->license }} @endif
                                </p>
                            @endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>

            @if ($mediaAssets->hasPages())
                <div class="mt-8">{{ $mediaAssets->links() }}</div>
            @endif
        @endif
    </section>
</x-layouts.public>
