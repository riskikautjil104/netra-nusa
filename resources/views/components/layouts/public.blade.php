@props([
    'title' => null,
    'description' => null,
])

@php
    $siteName = \App\Models\Setting::getValue('site_name', 'NETRA NUSA');
    $siteLongName = \App\Models\Setting::getValue('site_long_name', 'Network Ekologi Lautra Nusa');
    $pageTitle = $title ? "{$title} — {$siteName}" : "{$siteName} — {$siteLongName}";
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('logo/logo.jpeg') }}">
    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="public-shell min-h-screen flex flex-col bg-paper pb-16 lg:pb-0 text-ink antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-[4px] focus:bg-navy focus:px-4 focus:py-2 focus:text-white">
        Lompat ke konten utama
    </a>

    <x-header />

    <main id="konten-utama" class="flex-1">
        {{ $slot }}
    </main>

    <x-footer />
    <x-mobile-bottom-nav />

    <div class="public-scroll-progress" data-scroll-progress aria-hidden="true">
        <span class="public-scroll-progress__bar"></span>
    </div>

    <button type="button" data-back-to-top class="public-back-to-top" aria-label="Kembali ke atas" hidden>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 19V5" />
            <path d="m5 12 7-7 7 7" />
        </svg>
        <span>Atas</span>
    </button>
</body>
</html>
