@props([
    'title' => 'Masuk Pengelola',
])

@php
    $siteName = \App\Models\Setting::getValue('site_name', 'NETRA NUSA');
    $siteLongName = \App\Models\Setting::getValue('site_long_name', 'Network Ekologi Lautra Nusa');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — {{ $siteName }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('logo/logo.jpeg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper text-ink antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-12">
        {{-- Panel Identitas Kiri --}}
        <aside class="hidden lg:flex lg:col-span-5 lg:flex-col lg:justify-between bg-navy text-white p-10 relative overflow-hidden">
            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                    <img
                        src="{{ asset('logo/logo.jpeg') }}"
                        alt="Logo {{ $siteName }}"
                        class="h-12 w-12 rounded-full bg-white p-0.5 object-cover"
                    >
                    <div>
                        <span class="block font-heading text-lg font-bold tracking-tight text-white">{{ $siteName }}</span>
                        <span class="block text-xs text-sand">{{ $siteLongName }}</span>
                    </div>
                </a>
            </div>

            <div class="relative z-10 space-y-6 my-auto py-10">
                <div class="overflow-hidden rounded-[6px] border border-white/15 bg-white/5">
                    <picture>
                        <source srcset="{{ asset('maskot/banner.webp') }}" type="image/webp">
                        <img
                            src="{{ asset('maskot/banner.png') }}"
                            alt="Ilustrasi ekosistem pesisir {{ $siteName }}"
                            decoding="async"
                            class="h-52 w-full object-cover object-center"
                        >
                    </picture>
                </div>
                <div class="space-y-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-sand">Portal Pengelola Konten</p>
                    <h2 class="text-2xl font-bold leading-snug text-white">
                        Tata Kelola Informasi &amp; Editorial Lembaga
                    </h2>
                    <p class="text-sm leading-relaxed text-white/80">
                        Akses terbatas untuk Superadmin, Admin Lembaga, Editor, Penulis, dan Pengelola Media. Setiap aktivitas dicatat dalam log audit.
                    </p>
                </div>
            </div>

            <div class="relative z-10 flex items-center justify-between border-t border-white/15 pt-5 text-xs text-white/75">
                <span>&copy; {{ date('Y') }} {{ $siteName }}</span>
                <a href="{{ route('home') }}" class="font-semibold text-sand hover:text-white hover:underline">
                    &larr; Kembali ke Situs Publik
                </a>
            </div>
        </aside>

        {{-- Panel Form Kanan --}}
        <main class="flex flex-col justify-between px-4 py-8 sm:px-8 lg:col-span-7">
            <div class="flex items-center justify-between lg:hidden border-b border-line pb-4 mb-6">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <img src="{{ asset('logo/logo.jpeg') }}" alt="Logo {{ $siteName }}" class="h-9 w-9 rounded-full border border-line bg-white object-cover">
                    <span class="font-heading text-base font-bold text-navy">{{ $siteName }}</span>
                </a>
                <a href="{{ route('home') }}" class="text-xs font-semibold text-teal hover:underline">
                    &larr; Situs Publik
                </a>
            </div>

            <div class="mx-auto my-auto w-full max-w-[440px] py-6">
                {{ $slot }}
            </div>

            <p class="text-center text-xs text-muted lg:text-right">
                Pendaftaran akun baru hanya melalui undangan administrator.
            </p>
        </main>
    </div>
</body>
</html>
