@php
    $tz = \App\Models\Setting::getValue('timezone', 'Asia/Jayapura');
    $safeBody = app(\App\Support\HtmlSanitizer::class)->sanitize($post->body);
    $shareUrl = route('posts.show', $post->slug);
    $whatsappText = rawurlencode($post->title.' — '.$shareUrl);
    $encodedUrl = rawurlencode($shareUrl);
    $encodedTitle = rawurlencode($post->title);
@endphp

<x-layouts.public :title="$post->seo_title ?: $post->title" :description="$post->seo_description ?: $post->excerpt">
    <article data-scroll-reveal class="public-page-content mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
        @if (! empty($isPreview))
            <div class="mb-6 rounded-[4px] border border-sea bg-sand px-4 py-3 text-sm font-semibold text-navy">
                Mode Pratinjau ({{ $post->status->label() }}) &mdash; Konten ini belum tentu tampil untuk publik.
            </div>
        @endif

        <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs font-medium text-muted">
            <a href="{{ route('home') }}" class="hover:text-teal hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('posts.index') }}" class="hover:text-teal hover:underline">Berita</a>
            <span aria-hidden="true">/</span>
            <span class="text-navy">{{ \Illuminate\Support\Str::limit($post->title, 50) }}</span>
        </nav>

        <div class="public-card public-detail-panel">
            <header class="max-w-[70ch] space-y-4 border-b border-line pb-6">
                <div class="flex flex-wrap items-center gap-3 text-sm text-muted">
                    <span class="rounded-[4px] bg-sand px-2.5 py-0.5 text-xs font-semibold text-navy">{{ $post->type->label() }}</span>
                    @if ($post->category)
                        <a href="{{ route('posts.index', ['kategori' => $post->category->slug]) }}" class="font-medium text-teal hover:underline">
                            {{ $post->category->name }}
                        </a>
                    @endif
                    @if ($post->published_at)
                        <span>&middot;</span>
                        <time datetime="{{ $post->published_at->toIso8601String() }}">
                            {{ $post->published_at->setTimezone($tz)->format('d M Y, H:i') }}
                        </time>
                    @endif
                    <span>&middot;</span>
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-muted">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <span>{{ number_format((int) $post->views_count) }} kali dilihat</span>
                    </span>
                </div>

                <h1 class="text-3xl font-bold leading-tight text-navy sm:text-4xl">{{ $post->title }}</h1>

                @if ($post->excerpt)
                    <p class="text-lg leading-relaxed text-muted">{{ $post->excerpt }}</p>
                @endif

                <p class="text-sm text-muted">
                    Penulis: <span class="font-semibold text-ink">{{ $post->author?->name }}</span>
                    @if ($post->editor)
                        &middot; Editor: <span class="font-semibold text-ink">{{ $post->editor->name }}</span>
                    @endif
                </p>
            </header>

            @php
                $featured = $post->featuredMedia;
                $canShowFeatured = $featured && $featured->isImage() && (! empty($isPreview) || $featured->consent_status->allowsPublicDisplay());
                $featuredUrl = $canShowFeatured
                    ? (! empty($isPreview) ? route('admin.media.file', $featured) : route('media.show', $featured))
                    : null;
            @endphp

            @if ($featuredUrl)
                <figure class="mt-8 max-w-[820px]">
                    <div data-public-media-frame class="public-media-frame rounded-[4px] border border-line">
                        <img
                            src="{{ $featuredUrl }}"
                            alt="{{ $featured->alt_text }}"
                            class="w-full max-h-[520px] object-cover"
                        >
                    </div>
                    <figcaption class="mt-2 text-sm text-muted">
                        @if ($featured->caption)
                            {{ $featured->caption }} &middot;
                        @endif
                        Kredit foto: {{ $featured->credit }}
                    </figcaption>
                </figure>
            @endif

            <div class="rte-content mt-8 max-w-[70ch] text-base leading-[1.7] text-ink sm:text-[18px]">
                {!! $safeBody !!}
            </div>

            @if ($post->tags->isNotEmpty())
                <div class="mt-10 flex flex-wrap gap-2 border-t border-line pt-6">
                    @foreach ($post->tags as $tag)
                        <a href="{{ route('posts.index', ['tag' => $tag->slug]) }}" class="rounded-[4px] border border-line bg-paper px-3 py-1 text-xs font-semibold text-navy hover:border-navy">
                            #{{ $tag->name }}
                        </a>
                    @endforeach
                </div>
            @endif

            @if (empty($isPreview))
                <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-6">
                    <p class="text-sm font-semibold text-navy">Bagikan berita ini:</p>
                    <div class="flex flex-wrap items-center gap-2.5 text-xs font-semibold">
                        <a
                            href="https://wa.me/?text={{ $whatsappText }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 rounded-[4px] border border-line bg-paper px-3.5 py-2 text-navy hover:border-teal hover:text-teal"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                            </svg>
                            <span>WhatsApp</span>
                        </a>
                        <a
                            href="https://twitter.com/intent/tweet?url={{ $encodedUrl }}&text={{ $encodedTitle }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 rounded-[4px] border border-line bg-paper px-3.5 py-2 text-navy hover:border-teal hover:text-teal"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 4l11.733 16h4.267l-11.733 -16z" />
                                <path d="M4 20l6.768 -6.768m2.46 -2.46l6.772 -6.772" />
                            </svg>
                            <span>X / Twitter</span>
                        </a>
                        <a
                            href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 rounded-[4px] border border-line bg-paper px-3.5 py-2 text-navy hover:border-teal hover:text-teal"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                            </svg>
                            <span>Facebook</span>
                        </a>
                        <button
                            type="button"
                            data-copy-url="{{ $shareUrl }}"
                            class="inline-flex items-center gap-1.5 rounded-[4px] bg-teal px-3.5 py-2 text-white hover:bg-navy"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="9" y="9" width="13" height="13" rx="2" ry="2" />
                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                            </svg>
                            <span data-copy-label>Salin Tautan</span>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </article>
</x-layouts.public>
