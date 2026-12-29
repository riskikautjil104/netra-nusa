<x-layouts.public title="Galeri Dokumentasi" description="Dokumentasi kegiatan dan ekosistem laut serta pesisir NETRA NUSA.">
    <section class="public-page-band border-b border-line">
        <div class="public-page-header mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
            <header class="public-page-heading space-y-2">
                <p class="public-page-kicker">Dokumentasi Lapangan</p>
                <h1 class="public-page-title">Galeri</h1>
                <p class="public-page-description">
                    Kumpulan foto kegiatan, pemantauan ekosistem, dan kerja bersama masyarakat pesisir yang telah disetujui untuk ditampilkan kepada publik.
                </p>
            </header>
        </div>
    </section>

    <section class="public-page-content mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
        @if ($mediaAssets->isEmpty())
            <div class="border border-line bg-white p-8 rounded-[4px]">
                <p class="text-sm text-muted">Belum ada dokumentasi foto yang dipublikasikan.</p>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($mediaAssets as $media)
                    <figure data-scroll-reveal class="public-card overflow-hidden">
                        <button
                            type="button"
                            data-gallery-open
                            data-gallery-src="{{ route('media.show', $media) }}"
                            data-gallery-alt="{{ $media->alt_text }}"
                            data-gallery-caption="{{ $media->caption }}"
                            data-gallery-credit="{{ $media->credit }}"
                            aria-label="Buka foto {{ $media->alt_text }}"
                            data-public-media-frame
                            class="public-media-frame group block w-full cursor-zoom-in text-left aspect-[4/3] overflow-hidden bg-sand/40"
                        >
                            <img
                                src="{{ route('media.show', $media) }}"
                                alt="{{ $media->alt_text }}"
                                loading="lazy"
                                decoding="async"
                                class="h-full w-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.04]"
                            >
                        </button>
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

    <div data-gallery-modal class="gallery-modal" role="dialog" aria-modal="true" aria-labelledby="gallery-modal-title" hidden>
        <button type="button" data-gallery-backdrop class="gallery-modal__backdrop" aria-label="Tutup foto"></button>
        <div class="gallery-modal__panel">
            <div class="gallery-modal__toolbar">
                <p id="gallery-modal-title" class="gallery-modal__label">Pratinjau foto</p>
                <button type="button" data-gallery-close class="gallery-modal__close" aria-label="Tutup pratinjau foto">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6 6 18" />
                    </svg>
                </button>
            </div>
            <figure>
                <div class="gallery-modal__image-wrap">
                    <img data-gallery-image src="" alt="" class="gallery-modal__image">
                </div>
                <figcaption class="gallery-modal__caption">
                    <p data-gallery-caption></p>
                    <p data-gallery-credit></p>
                </figcaption>
            </figure>
        </div>
    </div>
</x-layouts.public>
