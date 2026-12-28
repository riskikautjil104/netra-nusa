@php
    $siteName = \App\Models\Setting::getValue('site_name', 'NETRA NUSA');
    $siteLongName = \App\Models\Setting::getValue('site_long_name', 'Network Ekologi Lautra Nusa');
    $contactEmail = \App\Models\Setting::getValue('contact_email');
@endphp

<x-layouts.public title="Kebijakan Privasi">
    <article data-scroll-reveal class="public-page-content mx-auto max-w-[1180px] px-4 py-10 sm:px-6 space-y-6">
        <header class="public-page-heading max-w-[70ch] border-b border-line pb-4">
            <p class="public-page-kicker">Kepercayaan &amp; Transparansi</p>
            <h1 class="public-page-title">Kebijakan Privasi</h1>
            <p class="mt-2 text-sm text-muted">{{ $siteName }} &mdash; {{ $siteLongName }}</p>
        </header>

        <div class="max-w-[70ch] space-y-4 text-base leading-[1.65] text-ink">
            <p>
                {{ $siteName }} mengumpulkan data pribadi secara minimum hanya ketika Anda secara sukarela mengirimkan pesan melalui formulir kontak (nama, organisasi, alamat email, dan isi pesan).
            </p>
            <h2 class="text-xl font-bold text-navy pt-2">Tujuan dan Penyimpanan Data</h2>
            <p>
                Data tersebut digunakan semata-mata untuk menanggapi pertanyaan, tawaran kolaborasi, atau permintaan informasi resmi. Pesan kontak tidak dipublikasikan dan tidak dibagikan kepada pihak ketiga tanpa persetujuan Anda, kecuali diwajibkan oleh hukum.
            </p>
            <h2 class="text-xl font-bold text-navy pt-2">Masa Retensi dan Hak Anda</h2>
            <p>
                Pesan kontak disimpan selama maksimal 12 bulan sejak ditangani sebelum dihapus atau dianonimkan. Anda berhak meminta akses, koreksi, atau penghapusan data pribadi Anda dengan menghubungi pengelola data melalui halaman <a href="{{ route('contact.create') }}" class="text-teal underline">Kontak</a>@if ($contactEmail) atau email {{ $contactEmail }}@endif.
            </p>
        </div>
    </article>
</x-layouts.public>
