@php
    $siteName = \App\Models\Setting::getValue('site_name', 'NETRA NUSA');
    $siteLongName = \App\Models\Setting::getValue('site_long_name', 'Network Ekologi Lautra Nusa');
    $contactEmail = \App\Models\Setting::getValue('contact_email');
    $publishedPages = \Illuminate\Support\Facades\Schema::hasTable('pages')
        ? \App\Models\Page::query()->visible()->orderBy('title')->get()
        : collect();
@endphp

<footer class="public-footer bg-navy text-white">
    <div class="mx-auto max-w-[1240px] px-5 py-14 sm:px-8 lg:py-16">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-6">
                <div class="public-footer__mark mb-5 flex items-start gap-3">
                    <img src="{{ asset('logo/logo.jpeg') }}" alt="Logo {{ $siteName }}" class="h-12 w-12 rounded-full bg-white object-cover p-0.5">
                    <div>
                        <p class="font-heading text-xl font-bold tracking-[-0.03em] text-white">{{ $siteName }}</p>
                        <p class="mt-1 max-w-[30ch] text-xs leading-relaxed text-sand">{{ $siteLongName }}</p>
                    </div>
                </div>
                <p class="max-w-[46ch] text-[15px] leading-relaxed text-white/75">
                    Kerja ekologi laut yang berpijak pada data, pengetahuan lokal, dan hubungan jangka panjang dengan masyarakat pesisir.
                </p>
                @if ($contactEmail)
                    <a href="mailto:{{ $contactEmail }}" class="mt-5 inline-flex items-center gap-2 border-b border-sand/60 pb-1 text-sm font-semibold text-sand hover:border-white hover:text-white">{{ $contactEmail }} <span aria-hidden="true">↗</span></a>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-8 text-sm sm:grid-cols-3 lg:col-span-6">
                <div>
                    <h2 class="mb-4 text-[10px] font-bold uppercase tracking-[0.18em] text-sand">Lembaga</h2>
                    <nav aria-label="Navigasi lembaga footer" class="flex flex-col gap-3">
                        <a href="{{ route('about.show', 'profil-lembaga') }}" class="text-white/75 hover:text-white">Profil lembaga</a>
                        <a href="{{ route('organization.index') }}" class="text-white/75 hover:text-white">Struktur organisasi</a>
                        <a href="{{ route('partners.index') }}" class="text-white/75 hover:text-white">Mitra kerja sama</a>
                        <a href="{{ route('contact.create') }}" class="text-white/75 hover:text-white">Kontak</a>
                    </nav>
                </div>
                <div>
                    <h2 class="mb-4 text-[10px] font-bold uppercase tracking-[0.18em] text-sand">Pengetahuan</h2>
                    <nav aria-label="Navigasi pengetahuan footer" class="flex flex-col gap-3">
                        <a href="{{ route('programs.index') }}" class="text-white/75 hover:text-white">Program kerja</a>
                        <a href="{{ route('posts.index') }}" class="text-white/75 hover:text-white">Warta</a>
                        <a href="{{ route('infographics.index') }}" class="text-white/75 hover:text-white">Infografis</a>
                        <a href="{{ route('publications.index') }}" class="text-white/75 hover:text-white">Publikasi</a>
                    </nav>
                </div>
                <div>
                    <h2 class="mb-4 text-[10px] font-bold uppercase tracking-[0.18em] text-sand">Lainnya</h2>
                    <nav aria-label="Navigasi tambahan footer" class="flex flex-col gap-3">
                        <a href="{{ route('gallery.index') }}" class="text-white/75 hover:text-white">Galeri</a>
                        <a href="{{ route('faq.index') }}" class="text-white/75 hover:text-white">FAQ</a>
                        <a href="{{ route('search') }}" class="text-white/75 hover:text-white">Pencarian</a>
                        <a href="{{ route('privacy') }}" class="text-white/75 hover:text-white">Privasi</a>
                        @foreach ($publishedPages as $staticPage)
                            <a href="{{ route('pages.show', $staticPage->slug) }}" class="text-white/75 hover:text-white">{{ $staticPage->title }}</a>
                        @endforeach
                    </nav>
                </div>
            </div>
        </div>

        <div class="mt-14 flex flex-col gap-3 border-t border-white/15 pt-5 text-xs text-white/55 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ $siteName }}. Semua hak dilindungi.</p>
            <p>Ekologi laut · Pesisir · Pengetahuan terbuka</p>
        </div>
    </div>
</footer>
