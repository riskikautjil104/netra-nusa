<nav
    aria-label="Navigasi cepat mobile"
    class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-white lg:hidden"
>
    <div class="mx-auto grid max-w-[640px] grid-cols-5 text-[11px] font-semibold">
        <a
            href="{{ route('home') }}"
            class="flex flex-col items-center justify-center gap-1 py-2.5 transition-colors {{ request()->routeIs('home') ? 'bg-sand/60 text-navy' : 'text-muted hover:text-teal' }}"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                <polyline points="9 22 9 12 15 12 15 22" />
            </svg>
            <span>Beranda</span>
        </a>

        <a
            href="{{ route('programs.index') }}"
            class="flex flex-col items-center justify-center gap-1 py-2.5 transition-colors {{ request()->routeIs('programs.*') ? 'bg-sand/60 text-navy' : 'text-muted hover:text-teal' }}"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" />
            </svg>
            <span>Program</span>
        </a>

        <a
            href="{{ route('posts.index') }}"
            class="flex flex-col items-center justify-center gap-1 py-2.5 transition-colors {{ request()->routeIs('posts.*') ? 'bg-sand/60 text-navy' : 'text-muted hover:text-teal' }}"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2" />
                <path d="M18 14h-8M15 18h-5M10 6h8v4h-8V6Z" />
            </svg>
            <span>Berita</span>
        </a>

        <a
            href="{{ route('search') }}"
            class="flex flex-col items-center justify-center gap-1 py-2.5 transition-colors {{ request()->routeIs('search') ? 'bg-sand/60 text-navy' : 'text-muted hover:text-teal' }}"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8" />
                <line x1="21" y1="21" x2="16.65" y2="16.65" />
            </svg>
            <span>Cari</span>
        </a>

        <a
            href="{{ route('contact.create') }}"
            class="flex flex-col items-center justify-center gap-1 py-2.5 transition-colors {{ request()->routeIs('contact.*') ? 'bg-sand/60 text-navy' : 'text-muted hover:text-teal' }}"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                <polyline points="22,6 12,13 2,6" />
            </svg>
            <span>Kontak</span>
        </a>
    </div>
</nav>
