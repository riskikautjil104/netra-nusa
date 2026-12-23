@php
    $siteName = \App\Models\Setting::getValue('site_name', 'NETRA NUSA');
    $siteLongName = \App\Models\Setting::getValue('site_long_name', 'Network Ekologi Lautra Nusa');
    $contactEmail = \App\Models\Setting::getValue('contact_email');
    $publishedPages = \Illuminate\Support\Facades\Schema::hasTable('pages')
        ? \App\Models\Page::query()->visible()->orderBy('title')->get()
        : collect();
@endphp

<footer class="border-t border-navy/20 bg-navy text-white">
    <div class="mx-auto max-w-[1180px] px-4 py-12 sm:px-6">
        <div class="grid gap-10 md:grid-cols-12">
            {{-- Identitas Lembaga --}}
            <div class="md:col-span-5 space-y-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <img
                        src="{{ asset('logo/logo.jpeg') }}"
                        alt="Logo {{ $siteName }}"
                        class="h-12 w-12 rounded-full bg-white p-0.5 object-cover"
                    >
                    <div>
                        <p class="font-heading text-lg font-bold tracking-tight text-white">{{ $siteName }}</p>
                        <p class="text-xs text-sand">{{ $siteLongName }}</p>
                    </div>
                </a>

                <p class="max-w-[44ch] text-sm leading-relaxed text-white/80">
                    Portal dokumentasi ekologi laut, pemantauan ekosistem pesisir, dan publikasi kajian berbasis data yang terbuka untuk masyarakat.
                </p>

                @if ($contactEmail)
                    <p class="text-sm text-sand">
                        Kontak resmi: <a href="mailto:{{ $contactEmail }}" class="font-semibold text-white hover:underline">{{ $contactEmail }}</a>
                    </p>
                @endif
            </div>

            {{-- Kolom Navigasi Lembaga --}}
            <div class="md:col-span-3 space-y-3">
                <h2 class="text-xs font-bold uppercase tracking-wider text-sand">Lembaga</h2>
                <nav aria-label="Navigasi lembaga footer" class="flex flex-col gap-2.5 text-sm">
                    <a href="{{ route('home') }}" class="text-white/85 hover:text-white hover:underline">Beranda</a>
                    <a href="{{ route('organization.index') }}" class="text-white/85 hover:text-white hover:underline">Struktur Organisasi</a>
                    <a href="{{ route('partners.index') }}" class="text-white/85 hover:text-white hover:underline">Mitra Kerja Sama</a>
                    <a href="{{ route('contact.create') }}" class="text-white/85 hover:text-white hover:underline">Kontak &amp; Kolaborasi</a>
                </nav>
            </div>

            {{-- Kolom Konten & Layanan --}}
            <div class="md:col-span-4 space-y-3">
                <h2 class="text-xs font-bold uppercase tracking-wider text-sand">Konten &amp; Informasi</h2>
                <nav aria-label="Navigasi konten footer" class="grid grid-cols-2 gap-2.5 text-sm">
                    <a href="{{ route('programs.index') }}" class="text-white/85 hover:text-white hover:underline">Program Kerja</a>
                    <a href="{{ route('infographics.index') }}" class="text-white/85 hover:text-white hover:underline">Infografis</a>
                    <a href="{{ route('publications.index') }}" class="text-white/85 hover:text-white hover:underline">Publikasi</a>
                    <a href="{{ route('posts.index') }}" class="text-white/85 hover:text-white hover:underline">Berita</a>
                    <a href="{{ route('search') }}" class="text-white/85 hover:text-white hover:underline">Pencarian</a>
                    <a href="{{ route('privacy') }}" class="text-white/85 hover:text-white hover:underline">Kebijakan Privasi</a>
                    @foreach ($publishedPages as $staticPage)
                        <a href="{{ route('pages.show', $staticPage->slug) }}" class="text-white/85 hover:text-white hover:underline">{{ $staticPage->title }}</a>
                    @endforeach
                </nav>
            </div>
        </div>

        <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-white/15 pt-6 text-xs text-white/75">
            <p>&copy; {{ date('Y') }} {{ $siteName }} ({{ $siteLongName }}). Hak cipta dilindungi.</p>
            <div class="flex items-center gap-5">
                <a href="{{ route('sitemap') }}" class="hover:text-white hover:underline">Sitemap</a>
                <a href="{{ route('login') }}" class="font-semibold text-sand hover:text-white hover:underline">Masuk Pengelola</a>
            </div>
        </div>
    </div>
</footer>
