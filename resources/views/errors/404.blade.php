<x-layouts.public title="Halaman Tidak Ditemukan">
    <section class="mx-auto max-w-[1180px] px-4 py-16 sm:px-6">
        <div class="max-w-[60ch] space-y-4">
            <p class="text-sm font-semibold text-teal">404</p>
            <h1 class="text-3xl font-bold text-navy">Halaman tidak ditemukan</h1>
            <p class="text-base leading-relaxed text-ink">
                Alamat yang Anda buka tidak tersedia atau telah dipindahkan. Anda dapat kembali ke beranda atau menggunakan fitur pencarian.
            </p>
            <div class="flex flex-wrap gap-4 pt-2">
                <a href="{{ route('home') }}" class="inline-flex items-center rounded-[4px] bg-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                    Kembali ke Beranda
                </a>
                <a href="{{ route('search') }}" class="inline-flex items-center rounded-[4px] border border-line bg-white px-4 py-2.5 text-sm font-semibold text-navy hover:border-navy">
                    Cari Konten
                </a>
            </div>
        </div>
    </section>
</x-layouts.public>
