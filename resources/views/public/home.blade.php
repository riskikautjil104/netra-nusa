@php
    $siteName = \App\Models\Setting::getValue('site_name', 'NETRA NUSA');
    $siteLongName = \App\Models\Setting::getValue('site_long_name', 'Network Ekologi Lautra Nusa');
    $tz = \App\Models\Setting::getValue('timezone', 'Asia/Jayapura');

    $usesCustomBanner = $banner && $banner->hasPublicImage();
    $bannerImageUrl = $usesCustomBanner
        ? route('media.show', $banner->media)
        : asset('maskot/banner.png');
    $bannerWebpUrl = $usesCustomBanner
        ? null
        : asset('maskot/banner.webp');
    $bannerAlt = $usesCustomBanner
        ? $banner->media->alt_text
        : '';
@endphp

<x-layouts.public>
    <section data-no-reveal class="home-hero home-hero--banner border-b border-line">
        <picture>
            @if ($bannerWebpUrl)
                <source srcset="{{ $bannerWebpUrl }}" type="image/webp">
            @endif
            <img src="{{ $bannerImageUrl }}" alt="{{ $bannerAlt }}" @if ($bannerAlt === '') aria-hidden="true" @endif fetchpriority="high" decoding="async" class="home-hero__background">
        </picture>
        <div class="home-hero__overlay" aria-hidden="true"></div>

        <div class="home-shell relative grid min-h-[510px] items-center py-14 sm:min-h-[580px] sm:py-16 lg:min-h-[640px] lg:py-20">
            <div class="home-hero__copy">
                @if ($banner?->eyebrow)
                    <p class="public-eyebrow">{{ $banner->eyebrow }}</p>
                @else
                    <p class="public-eyebrow">{{ $siteLongName }} <span aria-hidden="true">·</span> Ternate, Maluku Utara</p>
                @endif

                <h1 class="mt-5 max-w-[12ch] font-heading text-[clamp(2.75rem,6vw,5.5rem)] font-bold leading-[0.94] tracking-[-0.065em] text-navy">
                    @if ($banner?->title)
                        {{ $banner->title }}
                    @else
                        Menjaga laut,<br><em class="font-normal text-teal">menguatkan pesisir.</em>
                    @endif
                </h1>
                <p class="mt-6 max-w-[48ch] text-[17px] leading-[1.7] text-ink sm:text-lg">
                    {{ $banner?->subtitle ?: 'Kami bekerja di antara ekosistem laut, pengetahuan lokal, dan kebutuhan masyarakat pesisir—dengan dokumentasi yang bisa dibaca, diperiksa, dan dipakai bersama.' }}
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-x-5 gap-y-3">
                    <a href="{{ $banner?->cta_url ?: route('programs.index') }}" class="btn-hover inline-flex items-center gap-3 bg-teal px-4 py-3 text-sm font-bold text-white hover:bg-navy">
                        {{ $banner?->cta_label ?: 'Lihat kerja kami' }} <span aria-hidden="true">↗</span>
                    </a>
                    <a href="{{ route('posts.index') }}" class="home-hero__secondary-link inline-flex items-center gap-2 border-b border-navy/40 pb-1 text-sm font-bold text-navy hover:border-teal hover:text-teal">
                        Baca warta lapangan <span aria-hidden="true">→</span>
                    </a>
                </div>

                <dl class="mt-12 grid max-w-[36rem] grid-cols-3 gap-4 border-t border-line pt-4 text-xs">
                    <div>
                        <dt class="font-bold uppercase tracking-[0.14em] text-muted">Berpijak di</dt>
                        <dd class="mt-1.5 font-heading text-base font-bold text-navy">Maluku Utara</dd>
                    </div>
                    <div>
                        <dt class="font-bold uppercase tracking-[0.14em] text-muted">Fokus kerja</dt>
                        <dd class="mt-1.5 font-heading text-base font-bold text-navy">Laut &amp; pesisir</dd>
                    </div>
                    <div>
                        <dt class="font-bold uppercase tracking-[0.14em] text-muted">Cara kerja</dt>
                        <dd class="mt-1.5 font-heading text-base font-bold text-navy">Terbuka &amp; kolaboratif</dd>
                    </div>
                </dl>
            </div>

            <div class="home-hero__banner-note" aria-hidden="true">
                <span>FIELD NOTE</span>
                <strong>01 / 04</strong>
                <small>Hiu bintik · ekosistem pesisir</small>
            </div>
        </div>
    </section>

    <section data-scroll-reveal class="home-signal border-b border-line bg-navy text-white">
        <div class="home-shell grid gap-0 md:grid-cols-3">
            <div data-scroll-reveal class="home-signal__item" style="--reveal-delay: 0ms">
                <span class="home-signal__index">01</span>
                <div><h2>Ekosistem</h2><p>Terumbu karang, lamun, mangrove, dan perairan yang saling terhubung.</p></div>
            </div>
            <div data-scroll-reveal class="home-signal__item" style="--reveal-delay: 80ms">
                <span class="home-signal__index">02</span>
                <div><h2>Masyarakat</h2><p>Nelayan dan komunitas pesisir sebagai bagian penting dari solusi.</p></div>
            </div>
            <div data-scroll-reveal class="home-signal__item" style="--reveal-delay: 160ms">
                <span class="home-signal__index">03</span>
                <div><h2>Pengetahuan</h2><p>Data, cerita, dan pembelajaran yang dibagikan untuk kerja yang lebih baik.</p></div>
            </div>
        </div>
    </section>

    @if ($aboutHistory || $aboutVisionMission)
        <section data-scroll-reveal class="public-section home-about bg-paper">
            <div class="home-shell">
                <div class="public-section__heading">
                    <span class="public-section__number">01</span>
                    <div>
                        <p class="public-eyebrow">Tentang Kami</p>
                        <h2>Kerja yang dimulai dari tempat kita berpijak.</h2>
                    </div>
                </div>

                <div class="mt-10 grid gap-10 lg:grid-cols-[0.72fr_1.28fr] lg:gap-16">
                    <div class="home-section-intro">
                        <p>NETRA NUSA hadir untuk merawat hubungan antara laut yang sehat, penghidupan pesisir, dan keputusan yang dibuat dengan pengetahuan yang cukup.</p>
                        <a href="{{ route('about.show', 'profil-lembaga') }}" class="public-arrow-link mt-6">Kenali lembaga <span aria-hidden="true">↗</span></a>
                    </div>
                    <div class="grid gap-8 sm:grid-cols-2">
                        @if ($aboutHistory)
                            <article data-scroll-reveal class="home-note-block" style="--reveal-delay: 0ms">
                                <span class="home-note-block__label">Catatan 01</span>
                                <h3>Sejarah</h3>
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($aboutHistory->body), 300) }}</p>
                                <a href="{{ route('about.show', $aboutHistory->slug) }}" class="public-arrow-link">Baca sejarah <span aria-hidden="true">→</span></a>
                            </article>
                        @endif
                        @if ($aboutVisionMission)
                            <article data-scroll-reveal class="home-note-block" style="--reveal-delay: 90ms">
                                <span class="home-note-block__label">Catatan 02</span>
                                <h3>Visi, misi, dan nilai</h3>
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($aboutVisionMission->body), 300) }}</p>
                                <a href="{{ route('about.show', $aboutVisionMission->slug) }}" class="public-arrow-link">Lihat arah kerja <span aria-hidden="true">→</span></a>
                            </article>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($recentPosts->isNotEmpty() || $programs->isNotEmpty())
        <section data-scroll-reveal class="public-section home-work bg-white">
            <div class="home-shell">
                <div class="public-section__heading">
                    <span class="public-section__number">02</span>
                    <div>
                        <p class="public-eyebrow">Kerja &amp; warta</p>
                        <h2>Apa yang sedang kami kerjakan.</h2>
                    </div>
                    <p class="public-section__aside">Dokumentasi terbaru dari program, riset, dan percakapan yang berlangsung di lapangan.</p>
                </div>

                <div class="mt-10 grid gap-12 lg:grid-cols-[1.2fr_0.8fr] lg:gap-16">
                    @if ($recentPosts->isNotEmpty())
                        @php
                            $featuredPost = $recentPosts->first();
                            $featuredMedia = $featuredPost->featuredMedia;
                            $showFeaturedMedia = $featuredMedia && $featuredMedia->isImage() && $featuredMedia->consent_status->allowsPublicDisplay();
                        @endphp
                        <div>
                            <div class="mb-5 flex items-baseline justify-between border-b border-line pb-3">
                                <h3 class="font-heading text-2xl font-bold tracking-[-0.03em] text-navy">Berita Terbaru</h3>
                                <a href="{{ route('posts.index') }}" class="public-arrow-link">Semua warta <span aria-hidden="true">↗</span></a>
                            </div>
                            <article data-scroll-reveal class="home-featured-story group" style="--reveal-delay: 0ms">
                                <a href="{{ route('posts.show', $featuredPost->slug) }}" data-public-media-frame class="public-media-frame home-featured-story__media">
                                    @if ($showFeaturedMedia)
                                        <img src="{{ route('media.show', $featuredMedia) }}" alt="{{ $featuredMedia->alt_text }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]">
                                    @else
                                        <div class="flex h-full items-end bg-sand p-5"><span class="public-eyebrow">{{ $featuredPost->type->label() }}</span></div>
                                    @endif
                                </a>
                                <div class="mt-5 max-w-[58ch]">
                                    <div class="public-meta"><span>{{ $featuredPost->type->label() }}</span><span>·</span><span>{{ $featuredPost->published_at?->setTimezone($tz)->format('d M Y') }}</span></div>
                                    <h4 class="mt-2 font-heading text-3xl font-bold leading-[1.08] tracking-[-0.04em] text-navy sm:text-4xl"><a href="{{ route('posts.show', $featuredPost->slug) }}" class="hover:text-teal">{{ $featuredPost->title }}</a></h4>
                                    @if ($featuredPost->excerpt)<p class="mt-3 text-[15px] leading-relaxed text-muted">{{ $featuredPost->excerpt }}</p>@endif
                                    <a href="{{ route('posts.show', $featuredPost->slug) }}" class="public-arrow-link mt-5">Baca liputan <span aria-hidden="true">→</span></a>
                                </div>
                            </article>

                            @foreach ($recentPosts->skip(1) as $post)
                                <article data-scroll-reveal class="home-story-row" style="--reveal-delay: {{ ($loop->index + 1) * 80 }}ms">
                                    <div class="public-meta"><span>{{ $post->type->label() }}</span><span>·</span><span>{{ $post->published_at?->setTimezone($tz)->format('d M Y') }}</span></div>
                                    <div><h4 class="font-heading text-xl font-bold leading-tight text-navy"><a href="{{ route('posts.show', $post->slug) }}" class="hover:text-teal">{{ $post->title }}</a></h4>@if ($post->excerpt)<p class="mt-1.5 text-sm leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit($post->excerpt, 120) }}</p>@endif</div>
                                    <a href="{{ route('posts.show', $post->slug) }}" aria-label="Baca {{ $post->title }}" class="text-xl text-teal hover:text-navy">↗</a>
                                </article>
                            @endforeach
                        </div>
                    @endif

                    @if ($programs->isNotEmpty())
                        <div>
                            <div class="mb-5 flex items-baseline justify-between border-b border-line pb-3">
                                <h3 class="font-heading text-2xl font-bold tracking-[-0.03em] text-navy">Program Kerja</h3>
                                <a href="{{ route('programs.index') }}" class="public-arrow-link">Lihat semua <span aria-hidden="true">↗</span></a>
                            </div>
                            <div class="home-program-list">
                                @foreach ($programs as $program)
                                    <article data-scroll-reveal class="home-program-row" style="--reveal-delay: {{ $loop->index * 80 }}ms">
                                        <span class="home-program-row__number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        <div>
                                            <div class="public-meta"><span>{{ $program->location ?? 'Maluku Utara' }}</span></div>
                                            <h4 class="mt-1 font-heading text-xl font-bold leading-tight text-navy"><a href="{{ route('programs.show', $program->slug) }}" class="hover:text-teal">{{ $program->title }}</a></h4>
                                            <p class="mt-1.5 text-sm leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit($program->summary, 125) }}</p>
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

    @if ($infographics->isNotEmpty() || $publications->isNotEmpty())
        <section data-scroll-reveal class="public-section home-knowledge bg-sand/50">
            <div class="home-shell">
                <div class="public-section__heading">
                    <span class="public-section__number">03</span>
                    <div>
                        <p class="public-eyebrow">Pengetahuan terbuka</p>
                        <h2>Data yang bisa dibawa pulang.</h2>
                    </div>
                    <p class="public-section__aside">Infografis dan publikasi untuk membantu membaca perubahan di laut dan pesisir.</p>
                </div>

                @if ($infographics->isNotEmpty())
                        <div class="mt-10">
                            <h3 class="mb-5 font-heading text-2xl font-bold tracking-[-0.03em] text-navy">Infografis Pilihan</h3>
                            <div class="grid gap-6 md:grid-cols-3">
                            @foreach ($infographics as $item)
                                <article data-scroll-reveal class="home-figure group" style="--reveal-delay: {{ $loop->index * 80 }}ms">
                                    <x-data-figure :infographic="$item" />
                                    <a href="{{ route('infographics.show', $item->slug) }}" class="public-arrow-link mt-3">Lihat infografis <span aria-hidden="true">↗</span></a>
                                </article>
                            @endforeach
                            </div>
                        </div>
                @endif

                @if ($publications->isNotEmpty())
                    <div class="mt-14 border-t border-navy/20 pt-8">
                        <div class="mb-5 flex items-baseline justify-between">
                            <h3 class="font-heading text-2xl font-bold tracking-[-0.03em] text-navy">Publikasi Terbaru</h3>
                            <a href="{{ route('publications.index') }}" class="public-arrow-link">Semua publikasi <span aria-hidden="true">↗</span></a>
                        </div>
                        <div class="grid gap-4 md:grid-cols-3">
                            @foreach ($publications as $item)
                                <article data-scroll-reveal class="home-publication-row" style="--reveal-delay: {{ $loop->index * 80 }}ms">
                                    <span class="home-publication-row__year">{{ $item->year }}</span>
                                    <div><p class="public-meta">{{ $item->type }}</p><h4 class="mt-1.5 font-heading text-lg font-bold leading-tight text-navy"><a href="{{ route('publications.show', $item->slug) }}" class="hover:text-teal">{{ $item->title }}</a></h4></div>
                                    @if ($item->fileMedia)<a href="{{ route('publications.download', $item->slug) }}" class="text-xs font-bold text-teal hover:text-navy" aria-label="Unduh {{ $item->title }}">PDF ↗</a>@endif
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endif

    <section data-scroll-reveal data-team-carousel class="public-section home-team bg-paper">
        <div class="home-shell">
            <div class="public-section__heading">
                <span class="public-section__number">04</span>
                <div><p class="public-eyebrow">Orang-orang di balik kerja</p><h2>Tim yang merawat proses.</h2></div>
                <div class="flex items-center gap-2 lg:justify-self-end">
                    @if ($teamMembers->isNotEmpty())
                        <button type="button" data-team-prev aria-label="Pengurus sebelumnya" class="home-carousel-button">←</button>
                        <button type="button" data-team-next aria-label="Pengurus berikutnya" class="home-carousel-button">→</button>
                    @endif
                    <a href="{{ route('organization.index') }}" class="public-arrow-link ml-2">Struktur lengkap <span aria-hidden="true">↗</span></a>
                </div>
            </div>
            @if ($currentPeriod)<p class="mt-2 pl-0 text-xs text-muted sm:pl-[4.5rem]">Periode {{ $currentPeriod->name }}</p>@endif

            @if ($teamMembers->isNotEmpty())
                <div data-team-track role="region" aria-label="Daftar pengurus lembaga" tabindex="0" class="mt-8 flex gap-5 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-3">
                    @foreach ($teamMembers as $member)
                        <article data-scroll-reveal data-team-card class="home-person-card group snap-start shrink-0" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                            <div data-public-media-frame class="public-media-frame home-person-card__portrait">
                                @if ($member->person->hasPublicPhoto())
                                    <img src="{{ route('media.show', $member->person->photo) }}" alt="Foto {{ $member->person->name }}" loading="lazy" class="h-full w-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-[1.03]">
                                @else
                                    <span aria-hidden="true">{{ mb_strtoupper(mb_substr($member->person->name, 0, 2)) }}</span>
                                @endif
                            </div>
                            <div class="pt-4"><p class="public-meta text-teal">{{ $member->position->name }}</p><h3 class="mt-1 font-heading text-xl font-bold leading-tight text-navy">{{ $member->person->name }}</h3><p class="mt-3 border-t border-line pt-3 text-xs text-muted">{{ $member->unit?->name ?? 'Pimpinan lembaga' }}</p></div>
                        </article>
                    @endforeach
                </div>
            @else
                <div data-scroll-reveal class="home-team__empty public-card mt-8 max-w-[42rem] p-6 sm:p-8">
                    <p class="public-eyebrow">Pembaruan struktur</p>
                    <h3 class="mt-2 font-heading text-2xl font-bold text-navy">Data tim sedang disiapkan.</h3>
                    <p class="mt-3 max-w-[52ch] text-sm leading-relaxed text-muted">Susunan pengurus publik belum tersedia di beranda. Lihat halaman struktur organisasi untuk informasi terbaru.</p>
                    <a href="{{ route('organization.index') }}" class="public-arrow-link mt-5">Buka struktur organisasi <span aria-hidden="true">↗</span></a>
                </div>
            @endif
        </div>
    </section>

    @if ($partners->isNotEmpty())
        <section data-scroll-reveal class="home-partners border-y border-line bg-white">
            <div class="home-shell flex flex-col gap-6 py-8 lg:flex-row lg:items-center lg:justify-between">
                <div><p class="public-eyebrow">Dikerjakan bersama</p><h2 class="mt-1 font-heading text-2xl font-bold tracking-[-0.03em] text-navy">Mitra Kerja Sama</h2></div>
                <div class="grid flex-1 gap-3 sm:grid-cols-3 lg:ml-14">
                    @foreach ($partners as $partner)
                        <a data-scroll-reveal href="{{ $partner->website_url ?: route('partners.index') }}" @if ($partner->website_url) target="_blank" rel="noopener noreferrer" @endif class="home-partner-mark group" style="--reveal-delay: {{ $loop->index * 80 }}ms">
                            @if ($partner->hasPublicLogo())
                                <span data-public-media-frame class="public-media-frame public-media-frame--compact inline-grid h-9 w-12 shrink-0 place-items-center">
                                    <img src="{{ route('media.show', $partner->logo) }}" alt="Logo {{ $partner->name }}" loading="lazy" class="h-full w-full object-contain grayscale transition duration-300 group-hover:grayscale-0">
                                </span>
                            @endif
                            <span>{{ $partner->name }}</span>
                        </a>
                    @endforeach
                </div>
                <a href="{{ route('partners.index') }}" class="public-arrow-link shrink-0">Semua mitra <span aria-hidden="true">↗</span></a>
            </div>
        </section>
    @endif

    <section data-scroll-reveal class="home-cta bg-paper">
        <div class="home-shell grid items-center gap-8 py-14 lg:grid-cols-[0.82fr_1.18fr] lg:py-20">
            <div><p class="public-eyebrow">Sahabat pesisir</p><h2 class="mt-3 max-w-[14ch] font-heading text-4xl font-bold leading-[0.98] tracking-[-0.05em] text-navy sm:text-5xl">Mari bikin kerja ini berarti.</h2><p class="mt-5 max-w-[42ch] leading-relaxed text-muted">Punya pertanyaan, data, cerita lapangan, atau ide kolaborasi? Kami terbuka untuk memulai percakapan.</p><a href="{{ route('contact.create') }}" class="btn-hover mt-7 inline-flex items-center gap-3 bg-teal px-4 py-3 text-sm font-bold text-white hover:bg-navy">Hubungi kami <span aria-hidden="true">↗</span></a></div>
            <figure>
                <picture>
                    <source srcset="{{ asset('maskot/Lembar Pose Hiu Bintik Ceria.webp') }}" type="image/webp">
                    <img src="{{ asset('maskot/Lembar Pose Hiu Bintik Ceria.png') }}" alt="Empat pose ilustrasi maskot hiu bintik {{ $siteName }}" loading="lazy" decoding="async" class="w-full border border-line bg-[#f2ede2] object-cover">
                </picture>
                <figcaption class="mt-2 text-[11px] text-muted">Maskot edukasi {{ $siteName }}: menjaga habitat karang dan mengurangi sampah plastik di laut dangkal.</figcaption>
            </figure>
        </div>
    </section>
</x-layouts.public>
