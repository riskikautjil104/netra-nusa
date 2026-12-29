@php
    $tz = \App\Models\Setting::getValue('timezone', 'Asia/Jayapura');
@endphp

<x-layouts.public title="Berita dan Artikel">
    <section class="public-page-band border-b border-line">
        <div class="public-page-header mx-auto max-w-[1180px] px-4 py-10 sm:px-6 space-y-6">
            <header class="public-page-heading space-y-2">
                <p class="public-page-kicker">Warta &amp; Catatan Lapangan</p>
                <h1 class="public-page-title">Berita dan Artikel</h1>
                <p class="public-page-description">
                    Liputan kegiatan, catatan lapangan, siaran pers, dan artikel edukasi ekologi laut.
                </p>
            </header>

            @if ($categories->isNotEmpty())
                <nav aria-label="Saring kategori" class="public-filter text-sm">
                    <a
                        href="{{ route('posts.index') }}"
                        class="rounded-[4px] border px-3.5 py-1.5 font-semibold transition-colors {{ request('kategori') ? 'border-line bg-paper text-navy hover:border-navy' : 'border-navy bg-navy text-white' }}"
                    >
                        Semua
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('posts.index', ['kategori' => $category->slug]) }}"
                            class="rounded-[4px] border px-3.5 py-1.5 font-semibold transition-colors {{ request('kategori') === $category->slug ? 'border-navy bg-navy text-white' : 'border-line bg-paper text-navy hover:border-navy' }}"
                        >
                            {{ $category->name }}
                        </a>
                    @endforeach
                </nav>
            @endif
        </div>
    </section>

    <section class="public-page-content mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
        @if ($posts->isEmpty())
            <div class="border border-line bg-white p-8 rounded-[4px]">
                <p class="text-sm text-muted">Belum ada berita yang diterbitkan.</p>
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    @php
                        $featured = $post->featuredMedia;
                        $showFeatured = $featured && $featured->isImage() && $featured->consent_status->allowsPublicDisplay();
                    @endphp
                    <article data-scroll-reveal class="public-card card-hover group overflow-hidden flex flex-col justify-between">
                        <div>
                            <a href="{{ route('posts.show', $post->slug) }}" data-public-media-frame class="public-media-frame block aspect-[16/10] w-full border-b border-line bg-sand/40 overflow-hidden">
                                @if ($showFeatured)
                                    <img
                                        src="{{ route('media.show', $featured) }}"
                                        alt="{{ $featured->alt_text }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.04]"
                                    >
                                @else
                                    <div class="flex h-full w-full items-center justify-center bg-sand/60 p-4 text-center">
                                        <span class="rounded-[4px] border border-navy/20 bg-white px-3 py-1 text-xs font-bold text-navy">
                                            {{ $post->type->label() }}
                                        </span>
                                    </div>
                                @endif
                            </a>

                            <div class="p-5 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <span class="rounded-[4px] bg-sand px-2.5 py-0.5 font-semibold text-navy">{{ $post->type->label() }}</span>
                                    <span class="text-muted">{{ $post->published_at?->setTimezone($tz)->format('d M Y') }}</span>
                                </div>

                                <h2 class="text-lg font-bold leading-snug text-navy">
                                    <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-teal hover:underline">
                                        {{ $post->title }}
                                    </a>
                                </h2>

                                @if ($post->excerpt)
                                    <p class="text-sm leading-relaxed text-ink">{{ \Illuminate\Support\Str::limit($post->excerpt, 130) }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="border-t border-line bg-paper/60 px-5 py-3 flex items-center justify-between gap-3 text-xs">
                            <span class="text-muted">
                                @if ($post->category)
                                    {{ $post->category->name }}
                                @else
                                    {{ $post->author?->name }}
                                @endif
                            </span>
                            <a href="{{ route('posts.show', $post->slug) }}" class="font-semibold text-teal hover:underline">
                                Baca liputan &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($posts->hasPages())
                <div class="mt-8">{{ $posts->links() }}</div>
            @endif
        @endif
    </section>
</x-layouts.public>
