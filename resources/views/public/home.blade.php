@php
    $siteName = \App\Models\Setting::getValue('site_name', 'NETRA NUSA');
    $siteLongName = \App\Models\Setting::getValue('site_long_name', 'Network Ekologi Lautra Nusa');
    $tz = \App\Models\Setting::getValue('timezone', 'Asia/Jayapura');
@endphp

<x-layouts.public>
    {{-- 1. Banner Awal (Full-Bleed dengan Teks Sambutan di Dalam Banner) --}}
    <section data-no-reveal class="relative w-full overflow-hidden border-b border-line bg-navy">
        <img
            src="{{ asset('maskot/banner.png') }}"
            alt="Ilustrasi hiu berjalan bertotol di dasar pasir laut dangkal — {{ $siteName }}"
            class="absolute inset-0 h-full w-full object-cover object-center"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-navy/90 via-navy/65 to-navy/20" aria-hidden="true"></div>

        <div class="relative mx-auto flex min-h-[340px] max-w-[1180px] items-center px-4 py-12 sm:min-h-[420px] sm:px-6 lg:min-h-[480px]">
            <div class="max-w-[56ch] space-y-4">
                <p class="text-sm font-semibold text-sand">Selamat Datang di Portal Resmi {{ $siteName }}</p>
                <h1 class="text-3xl font-bold leading-tight text-white sm:text-4xl lg:text-5xl">
                    {{ $siteLongName }}
                </h1>
                <p class="text-base leading-relaxed text-paper/95 sm:text-lg">
                    Pusat dokumentasi ekologi laut, pemantauan ekosistem pesisir, publikasi kajian, dan tata kelola lembaga yang terbuka dan dapat diverifikasi.
                </p>
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ route('programs.index') }}" class="btn-hover inline-flex items-center rounded-[4px] bg-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-white hover:text-navy">
                        Lihat Program
                    </a>
                    <a href="{{ route('contact.create') }}" class="btn-hover inline-flex items-center rounded-[4px] border border-white/60 bg-navy/40 px-4 py-2.5 text-sm font-semibold text-white hover:bg-white hover:text-navy">
                        Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Ringkasan Tentang Lembaga --}}
    @if ($aboutHistory || $aboutVisionMission)
        <section data-scroll-reveal class="scroll-reveal w-full border-b border-line bg-paper py-12">
            <div class="mx-auto max-w-[1180px] px-4 sm:px-6">
                <div class="grid gap-8 md:grid-cols-12 md:items-start">
                    <div class="md:col-span-4 space-y-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-teal">Tentang Kami</p>
                        <h2 class="text-2xl font-bold leading-tight text-navy sm:text-3xl">Mengenal NETRA NUSA</h2>
                        <p class="text-base leading-relaxed text-muted">
                            Sejarah singkat, visi, dan misi lembaga sebagai dasar kerja konservasi laut dan pemberdayaan masyarakat nelayan di Maluku Utara.
                        </p>
                    </div>

                    <div class="grid gap-6 border-l-0 border-line md:col-span-8 md:grid-cols-2 md:border-l md:pl-8">
                        @if ($aboutHistory)
                            <article class="space-y-3">
                                <h3 class="text-xl font-bold text-navy">Sejarah</h3>
                                <p class="text-base leading-relaxed text-ink">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($aboutHistory->body), 300) }}
                                </p>
                                <a href="{{ route('about.show', $aboutHistory->slug) }}" class="text-sm font-semibold text-teal hover:underline">
                                    Baca sejarah &rarr;
                                </a>
                            </article>
                        @endif

                        @if ($aboutVisionMission)
                            <article class="space-y-3">
                                <h3 class="text-xl font-bold text-navy">Visi, Misi, dan Nilai</h3>
                                <p class="text-base leading-relaxed text-ink">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($aboutVisionMission->body), 300) }}
                                </p>
                                <a href="{{ route('about.show', $aboutVisionMission->slug) }}" class="text-sm font-semibold text-teal hover:underline">
                                    Lihat visi dan misi &rarr;
                                </a>
                            </article>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 3. Ringkasan Berita & Program (Latar: Putih Bersih) --}}
    @if ($recentPosts->isNotEmpty() || $programs->isNotEmpty())
        <section data-scroll-reveal class="scroll-reveal w-full border-b border-line bg-white py-12">
            <div class="mx-auto max-w-[1180px] px-4 sm:px-6">
                <div class="grid gap-10 md:grid-cols-12 items-start">
                    @if ($recentPosts->isNotEmpty())
                        <div class="{{ $programs->isNotEmpty() ? 'md:col-span-7' : 'md:col-span-12' }} space-y-4">
                            <div class="flex items-baseline justify-between border-b border-line pb-3">
                                <h2 class="text-xl font-bold text-navy">Berita Terbaru</h2>
                                <a href="{{ route('posts.index') }}" class="text-sm font-semibold text-teal hover:underline">
                                    Semua berita &rarr;
                                </a>
                            </div>

                            <div class="divide-y divide-line">
                                @foreach ($recentPosts as $post)
                                    @php
                                        $postMedia = $post->featuredMedia;
                                        $showPostMedia = $postMedia && $postMedia->isImage() && $postMedia->consent_status->allowsPublicDisplay();
                                    @endphp
                                    <article class="py-4 flex items-start gap-4">
                                        @if ($showPostMedia)
                                            <a href="{{ route('posts.show', $post->slug) }}" class="shrink-0">
                                                <img
                                                    src="{{ route('media.show', $postMedia) }}"
                                                    alt="{{ $postMedia->alt_text }}"
                                                    loading="lazy"
                                                    class="h-20 w-28 rounded-[4px] border border-line object-cover"
                                                >
                                            </a>
                                        @endif
                                        <div class="min-w-0 space-y-1">
                                            <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                                                <span class="font-semibold text-navy">{{ $post->type->label() }}</span>
                                                <span>&middot;</span>
                                                <span>{{ $post->published_at?->setTimezone($tz)->format('d M Y') }}</span>
                                                @if ($post->category)
                                                    <span>&middot;</span>
                                                    <span>{{ $post->category->name }}</span>
                                                @endif
                                            </div>
                                            <h3 class="text-lg font-bold text-navy">
                                                <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-teal hover:underline">
                                                    {{ $post->title }}
                                                </a>
                                            </h3>
                                            @if ($post->excerpt)
                                                <p class="text-sm leading-relaxed text-ink max-w-[65ch]">{{ $post->excerpt }}</p>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($programs->isNotEmpty())
                        <div class="{{ $recentPosts->isNotEmpty() ? 'md:col-span-5' : 'md:col-span-12' }} space-y-4">
                            <div class="flex items-baseline justify-between border-b border-line pb-3">
                                <h2 class="text-xl font-bold text-navy">Program Kerja</h2>
                                <a href="{{ route('programs.index') }}" class="text-sm font-semibold text-teal hover:underline">
                                    Semua program &rarr;
                                </a>
                            </div>

                            <div class="divide-y divide-line">
                                @foreach ($programs as $program)
                                    @php
                                        $progMedia = $program->featuredMedia;
                                        $showProgMedia = $progMedia && $progMedia->isImage() && $progMedia->consent_status->allowsPublicDisplay();
                                    @endphp
                                    <article class="py-4 flex items-start gap-4">
                                        @if ($showProgMedia)
                                            <a href="{{ route('programs.show', $program->slug) }}" class="shrink-0">
                                                <img
                                                    src="{{ route('media.show', $progMedia) }}"
                                                    alt="{{ $progMedia->alt_text }}"
                                                    loading="lazy"
                                                    class="h-16 w-24 rounded-[4px] border border-line object-cover"
                                                >
                                            </a>
                                        @endif
                                        <div class="min-w-0 space-y-1">
                                            <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                                                <span class="font-semibold text-navy">{{ $program->isDefaultContent() ? 'Fokus Kerja' : $program->status->label() }}</span>
                                                @if ($program->location)
                                                    <span>&middot;</span>
                                                    <span>{{ $program->location }}</span>
                                                @endif
                                            </div>
                                            <h3 class="text-base font-bold text-navy">
                                                <a href="{{ route('programs.show', $program->slug) }}" class="hover:text-teal hover:underline">
                                                    {{ $program->title }}
                                                </a>
                                            </h3>
                                            <p class="text-sm leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit($program->summary, 110) }}</p>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- 3. Ringkasan Infografis Pilihan (Latar: Biru Laut Lembut / Sand) --}}
    @if ($infographics->isNotEmpty())
        <section data-scroll-reveal class="scroll-reveal w-full border-b border-line bg-sand/60 py-12">
            <div class="mx-auto max-w-[1180px] px-4 sm:px-6 space-y-6">
                <div class="flex items-baseline justify-between border-b border-navy/15 pb-3">
                    <h2 class="text-xl font-bold text-navy">Infografis Pilihan</h2>
                    <a href="{{ route('infographics.index') }}" class="text-sm font-semibold text-teal hover:underline">
                        Semua infografis &rarr;
                    </a>
                </div>

                <div class="grid gap-6 md:grid-cols-3">
                    @foreach ($infographics as $item)
                        <article class="space-y-3">
                            <x-data-figure :infographic="$item" />
                            <p class="text-sm">
                                <a href="{{ route('infographics.show', $item->slug) }}" class="font-semibold text-teal hover:underline">
                                    Lihat detail &rarr;
                                </a>
                            </p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 4. Ringkasan Publikasi Terbaru (Latar: Sea-Foam Paper) --}}
    @if ($publications->isNotEmpty())
        <section data-scroll-reveal class="scroll-reveal w-full border-b border-line bg-paper py-12">
            <div class="mx-auto max-w-[1180px] px-4 sm:px-6 space-y-6">
                <div class="flex items-baseline justify-between border-b border-line pb-3">
                    <h2 class="text-xl font-bold text-navy">Publikasi Terbaru</h2>
                    <a href="{{ route('publications.index') }}" class="text-sm font-semibold text-teal hover:underline">
                        Semua publikasi &rarr;
                    </a>
                </div>

                <div class="grid gap-6 md:grid-cols-3">
                    @foreach ($publications as $item)
                        @php
                            $pubCover = $item->coverMedia;
                            $showPubCover = $pubCover && $pubCover->isImage() && $pubCover->consent_status->allowsPublicDisplay();
                        @endphp
                        <article class="card-hover group border border-line bg-white p-5 rounded-[4px] flex flex-col justify-between gap-4">
                            <div class="space-y-3">
                                @if ($showPubCover)
                                    <a href="{{ route('publications.show', $item->slug) }}" class="block overflow-hidden rounded-[4px] border border-line">
                                        <img
                                            src="{{ route('media.show', $pubCover) }}"
                                            alt="{{ $pubCover->alt_text }}"
                                            loading="lazy"
                                            class="h-36 w-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.04]"
                                        >
                                    </a>
                                @endif
                                <p class="text-xs text-muted">
                                    <span class="font-semibold text-navy">{{ $item->type }}</span> &middot; {{ $item->year }}
                                </p>
                                <h3 class="text-base font-bold text-navy">
                                    <a href="{{ route('publications.show', $item->slug) }}" class="hover:text-teal hover:underline">
                                        {{ $item->title }}
                                    </a>
                                </h3>
                                @if ($item->summary)
                                    <p class="text-sm text-muted">{{ \Illuminate\Support\Str::limit($item->summary, 110) }}</p>
                                @endif
                            </div>

                            @if ($item->fileMedia)
                                <p class="text-xs border-t border-line pt-3">
                                    <a href="{{ route('publications.download', $item->slug) }}" class="font-semibold text-teal hover:underline">
                                        Unduh PDF ({{ $item->fileMedia->formattedSize() }})
                                    </a>
                                </p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 5. Tim & Pengurus Lembaga — Carousel Otomatis (Latar: Putih Bersih) --}}
    @if ($teamMembers->isNotEmpty())
        <section data-scroll-reveal data-team-carousel class="scroll-reveal w-full border-b border-line bg-white py-12">
            <div class="mx-auto max-w-[1180px] px-4 sm:px-6 space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-3">
                    <div>
                        <h2 class="text-xl font-bold text-navy">Tim &amp; Pengurus Lembaga</h2>
                        @if ($currentPeriod)
                            <p class="mt-0.5 text-xs text-muted">Periode {{ $currentPeriod->name }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" data-team-prev aria-label="Pengurus sebelumnya" class="rounded-[4px] border border-line bg-paper px-3 py-1.5 text-xs font-semibold text-navy hover:border-navy">
                            &larr;
                        </button>
                        <button type="button" data-team-next aria-label="Pengurus berikutnya" class="rounded-[4px] border border-line bg-paper px-3 py-1.5 text-xs font-semibold text-navy hover:border-navy">
                            &rarr;
                        </button>
                        <button type="button" data-team-pause aria-pressed="false" class="rounded-[4px] border border-line bg-paper px-3 py-1.5 text-xs font-semibold text-muted hover:border-navy hover:text-navy">
                            Jeda
                        </button>
                        <a href="{{ route('organization.index') }}" class="ml-2 text-sm font-semibold text-teal hover:underline">
                            Struktur lengkap &rarr;
                        </a>
                    </div>
                </div>

                <div
                    data-team-track
                    role="region"
                    aria-label="Daftar pengurus lembaga"
                    tabindex="0"
                    class="flex gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-2"
                >
                    @foreach ($teamMembers as $member)
                        <article
                            data-team-card
                            class="card-hover group snap-start shrink-0 w-[260px] sm:w-[280px] border border-line bg-paper rounded-[4px] overflow-hidden flex flex-col"
                        >
                            <div class="aspect-[4/3] w-full bg-sand/50 border-b border-line overflow-hidden">
                                @if ($member->person->hasPublicPhoto())
                                    <img
                                        src="{{ route('media.show', $member->person->photo) }}"
                                        alt="Foto {{ $member->person->name }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover object-center transition-transform duration-300 ease-out group-hover:scale-[1.04]"
                                    >
                                @else
                                    <div class="flex h-full w-full items-center justify-center bg-sand text-2xl font-bold text-navy" aria-hidden="true">
                                        {{ mb_strtoupper(mb_substr($member->person->name, 0, 2)) }}
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1 p-5 flex flex-col justify-between gap-3 bg-white">
                                <div class="space-y-1.5">
                                    <p class="text-xs font-semibold text-teal">{{ $member->position->name }}</p>
                                    <h3 class="text-lg font-bold leading-snug text-navy">{{ $member->person->name }}</h3>
                                    @if ($member->person->hasPublicConsent() && $member->person->bio)
                                        <p class="text-xs leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit($member->person->bio, 95) }}</p>
                                    @endif
                                </div>

                                <p class="border-t border-line pt-2.5 text-xs font-medium text-ink">
                                    {{ $member->unit?->name ?? 'Pimpinan Lembaga' }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 6. Mitra Kerja Sama (Latar: Biru Laut Lembut / Sand) --}}
    @if ($partners->isNotEmpty())
        <section data-scroll-reveal class="scroll-reveal w-full border-b border-line bg-sand/45 py-12">
            <div class="mx-auto max-w-[1180px] px-4 sm:px-6 space-y-5">
                <div class="flex items-baseline justify-between border-b border-navy/15 pb-3">
                    <h2 class="text-xl font-bold text-navy">Mitra Kerja Sama</h2>
                    <a href="{{ route('partners.index') }}" class="text-sm font-semibold text-teal hover:underline">
                        Semua mitra &rarr;
                    </a>
                </div>

                <div class="grid gap-5 sm:grid-cols-3">
                    @foreach ($partners as $partner)
                        <div class="card-hover border border-line bg-white p-5 rounded-[4px] flex items-center gap-4">
                            @if ($partner->hasPublicLogo())
                                <img
                                    src="{{ route('media.show', $partner->logo) }}"
                                    alt="Logo {{ $partner->name }}"
                                    loading="lazy"
                                    class="h-12 w-16 shrink-0 object-contain"
                                >
                            @endif
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-navy">{{ $partner->name }}</p>
                                @if ($partner->description)
                                    <p class="mt-0.5 text-xs text-muted">{{ \Illuminate\Support\Str::limit($partner->description, 75) }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 7. Maskot Edukasi Pesisir & CTA Kolaborasi (Latar: Sea-Foam Paper) --}}
    <section data-scroll-reveal class="scroll-reveal w-full bg-paper py-12">
        <div class="mx-auto max-w-[1180px] px-4 sm:px-6">
            <div class="grid gap-8 border border-line bg-white p-6 sm:p-8 rounded-[4px] md:grid-cols-12 items-center">
                <div class="md:col-span-5 space-y-4">
                    <h2 class="text-2xl font-bold text-navy">Sahabat Pesisir dan Terumbu Karang</h2>
                    <p class="text-base leading-relaxed text-ink">
                        Hiu berjalan bintik hidup di perairan dangkal, lamun, dan terumbu karang Indonesia Timur. Keberadaannya bergantung pada pesisir yang bersih dari sampah plastik dan habitat karang yang tidak rusak.
                    </p>
                    <div class="pt-1">
                        <a href="{{ route('contact.create') }}" class="inline-flex items-center rounded-[4px] bg-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                            Hubungi &amp; Kolaborasi
                        </a>
                    </div>
                </div>

                <figure class="md:col-span-7">
                    <img
                        src="{{ asset('maskot/Lembar Pose Hiu Bintik Ceria.png') }}"
                        alt="Empat pose ilustrasi maskot hiu bintik {{ $siteName }}: berjalan di pasir, menyapa, berlindung di karang, dan memungut botol plastik"
                        loading="lazy"
                        class="w-full rounded-[4px] border border-line object-cover"
                    >
                    <figcaption class="mt-2 text-xs text-muted">
                        Lembar pose maskot edukasi {{ $siteName }}: menjaga habitat karang dan mengurangi sampah plastik di laut dangkal.
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>
</x-layouts.public>
