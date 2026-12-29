@props([
    'title' => 'Dashboard',
])

@php
    $siteName = \App\Models\Setting::getValue('site_name', 'NETRA NUSA');
    $user = auth()->user();

    $navGroups = [
        'Utama' => [
            ['label' => 'Ringkasan', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard'), 'show' => true],
        ],
        'Editorial & Media' => [
            ['label' => 'Berita & Artikel', 'icon' => 'posts', 'route' => 'admin.posts.index', 'active' => request()->routeIs('admin.posts.*'), 'show' => $user?->can('viewAny', \App\Models\Post::class)],
            ['label' => 'Halaman Statis', 'icon' => 'pages', 'route' => 'admin.pages.index', 'active' => request()->routeIs('admin.pages.*'), 'show' => $user?->can('viewAny', \App\Models\Page::class)],
            ['label' => 'Kategori', 'icon' => 'categories', 'route' => 'admin.categories.index', 'active' => request()->routeIs('admin.categories.*'), 'show' => $user?->can('viewAny', \App\Models\Category::class)],
            ['label' => 'Tag', 'icon' => 'tags', 'route' => 'admin.tags.index', 'active' => request()->routeIs('admin.tags.*'), 'show' => $user?->can('viewAny', \App\Models\Tag::class)],
            ['label' => 'Pustaka Media', 'icon' => 'media', 'route' => 'admin.media.index', 'active' => request()->routeIs('admin.media.*'), 'show' => $user?->can('viewAny', \App\Models\MediaAsset::class)],
        ],
        'Program & Data' => [
            ['label' => 'Program Kerja', 'icon' => 'programs', 'route' => 'admin.programs.index', 'active' => request()->routeIs('admin.programs.*'), 'show' => $user?->can('viewAny', \App\Models\Program::class)],
            ['label' => 'Infografis', 'icon' => 'infographics', 'route' => 'admin.infographics.index', 'active' => request()->routeIs('admin.infographics.*'), 'show' => $user?->can('viewAny', \App\Models\Infographic::class)],
            ['label' => 'Publikasi', 'icon' => 'publications', 'route' => 'admin.publications.index', 'active' => request()->routeIs('admin.publications.*'), 'show' => $user?->can('viewAny', \App\Models\Publication::class)],
        ],
        'Kelembagaan' => [
            ['label' => 'Tentang Lembaga', 'icon' => 'about', 'route' => 'admin.about.index', 'active' => request()->routeIs('admin.about.*'), 'show' => $user?->can('viewAny', \App\Models\AboutSection::class)],
            ['label' => 'Struktur Organisasi', 'icon' => 'organization', 'route' => 'admin.organization.index', 'active' => request()->routeIs('admin.organization.*'), 'show' => $user?->can('viewAny', \App\Models\OrganizationPeriod::class)],
            ['label' => 'Mitra', 'icon' => 'partners', 'route' => 'admin.partners.index', 'active' => request()->routeIs('admin.partners.*'), 'show' => $user?->can('viewAny', \App\Models\Partner::class)],
            ['label' => 'FAQ', 'icon' => 'faq', 'route' => 'admin.faqs.index', 'active' => request()->routeIs('admin.faqs.*'), 'show' => $user?->can('viewAny', \App\Models\Faq::class)],
            ['label' => 'Pesan Kontak', 'icon' => 'contact', 'route' => 'admin.contact-messages.index', 'active' => request()->routeIs('admin.contact-messages.*'), 'show' => $user?->can('viewAny', \App\Models\ContactMessage::class)],
        ],
        'Sistem' => [
            ['label' => 'Banner Beranda', 'icon' => 'media', 'route' => 'admin.banners.index', 'active' => request()->routeIs('admin.banners.*'), 'show' => $user?->can('viewAny', \App\Models\Banner::class)],
            ['label' => 'Pengelola Akun', 'icon' => 'partners', 'route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*'), 'show' => $user?->can('viewAny', \App\Models\User::class)],
            ['label' => 'Log Audit', 'icon' => 'audit', 'route' => 'admin.audit-logs.index', 'active' => request()->routeIs('admin.audit-logs.*'), 'show' => $user?->can('viewAny', \App\Models\AuditLog::class)],
            ['label' => 'Pengaturan', 'icon' => 'settings', 'route' => 'admin.settings.edit', 'active' => request()->routeIs('admin.settings.*'), 'show' => $user?->can('viewAny', \App\Models\Setting::class)],
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — Admin {{ $siteName }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('logo/logo.jpeg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/admin.js'])
</head>
<body class="min-h-screen bg-paper text-ink antialiased">
    <div class="min-h-screen lg:flex">
        {{-- Sidebar Desktop --}}
        <aside class="hidden lg:sticky lg:top-0 lg:flex lg:h-screen lg:w-64 lg:shrink-0 lg:flex-col border-r border-line bg-navy text-paper">
            <div class="shrink-0 border-b border-white/10 px-5 py-4">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-3">
                    <img
                        src="{{ asset('logo/logo.jpeg') }}"
                        alt="Logo {{ $siteName }}"
                        class="h-9 w-9 rounded-full bg-white p-0.5 object-cover"
                    >
                    <div>
                        <span class="block font-heading text-base font-bold text-white">{{ $siteName }}</span>
                        <span class="block text-xs text-paper/70">Panel Pengelola CMS</span>
                    </div>
                </a>
            </div>

            <nav aria-label="Navigasi admin" class="flex-1 overflow-y-auto px-3 py-4 space-y-5 text-sm">
                @foreach ($navGroups as $groupLabel => $items)
                    @php
                        $visibleItems = array_filter($items, fn ($item) => (bool) $item['show']);
                    @endphp
                    @if (! empty($visibleItems))
                        <div class="space-y-1">
                            <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-paper/50">
                                {{ $groupLabel }}
                            </p>
                            @foreach ($visibleItems as $item)
                                <a
                                    href="{{ route($item['route']) }}"
                                    class="flex items-center gap-2.5 rounded-[4px] px-3 py-2 font-medium transition-colors duration-150 {{ $item['active'] ? 'bg-teal text-white' : 'text-paper/85 hover:bg-white/10 hover:text-white' }}"
                                >
                                    <x-admin-icon :name="$item['icon']" />
                                    <span>{{ $item['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                @endforeach
            </nav>

            <div class="shrink-0 border-t border-white/10 p-4 text-xs text-paper/80 space-y-3">
                <div>
                    <p class="font-semibold text-white">{{ $user?->name }}</p>
                    <p class="text-paper/70">{{ $user?->role?->label() }}</p>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('home') }}" class="text-paper/90 hover:text-white hover:underline">
                        Lihat Situs
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-[4px] border border-paper/30 px-2.5 py-1 text-xs font-semibold text-white hover:bg-white/10">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main Column --}}
        <div class="flex-1 min-w-0 overflow-x-hidden flex flex-col">
            {{-- Mobile Header + Menu --}}
            <header class="border-b border-line bg-navy text-paper lg:hidden">
                <div class="flex items-center justify-between px-4 py-3">
                    <a href="{{ route('admin.dashboard') }}" class="font-heading text-base font-bold text-white">
                        {{ $siteName }} <span class="font-normal text-paper/75">/ CMS</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-[4px] border border-paper/30 px-2.5 py-1 text-xs font-semibold text-white">
                            Keluar
                        </button>
                    </form>
                </div>

                <details class="border-t border-white/10 px-4 py-2">
                    <summary class="cursor-pointer py-1 text-sm font-semibold text-white">Menu Pengelola</summary>
                    <nav aria-label="Navigasi admin mobile" class="mt-2 space-y-1 pb-2 text-sm">
                        @foreach ($navGroups as $items)
                            @foreach ($items as $item)
                                @if ($item['show'])
                                    <a
                                        href="{{ route($item['route']) }}"
                                        class="flex items-center gap-2.5 rounded-[4px] px-3 py-2 {{ $item['active'] ? 'bg-teal text-white font-semibold' : 'text-paper/85 hover:bg-white/10' }}"
                                    >
                                        <x-admin-icon :name="$item['icon']" />
                                        <span>{{ $item['label'] }}</span>
                                    </a>
                                @endif
                            @endforeach
                        @endforeach
                        <a href="{{ route('home') }}" class="block rounded-[4px] px-3 py-2 text-paper/85 hover:bg-white/10">
                            Lihat Situs
                        </a>
                    </nav>
                </details>
            </header>

            <main class="flex-1 px-4 py-8 sm:px-8">
                <div class="mx-auto max-w-[1100px]">
                    <x-admin-toast />

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>
