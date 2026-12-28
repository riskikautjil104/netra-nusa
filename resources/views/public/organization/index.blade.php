@php
    $tz = \App\Models\Setting::getValue('timezone', 'Asia/Jayapura');
@endphp

<x-layouts.public title="Struktur Organisasi">
    <section class="public-page-band border-b border-line">
        <div class="public-page-header mx-auto max-w-[1180px] px-4 py-10 sm:px-6 space-y-6">
            <header class="public-page-heading space-y-2">
                <p class="public-page-kicker">Tata Kelola Lembaga</p>
                <h1 class="public-page-title">Struktur Organisasi</h1>
                <p class="public-page-description">
                    Susunan kepengurusan resmi lembaga berdasarkan periode yang disahkan.
                </p>
            </header>

            @if ($periods->isNotEmpty())
                <nav aria-label="Pilih periode kepengurusan" class="public-filter">
                    @foreach ($periods as $period)
                        <a
                            href="{{ route('organization.index', ['periode' => $period->slug]) }}"
                            class="rounded-[4px] border px-3.5 py-1.5 text-sm font-semibold transition-colors {{ $activePeriod && $activePeriod->id === $period->id ? 'border-navy bg-navy text-white' : 'border-line bg-paper text-navy hover:border-navy' }}"
                        >
                            {{ $period->name }}@if ($period->is_current) (Aktif)@endif
                        </a>
                    @endforeach
                </nav>
            @endif
        </div>
    </section>

    <section class="public-page-content mx-auto max-w-[1180px] px-4 py-10 sm:px-6 space-y-10">
        @if (! $activePeriod)
            <div class="border border-line bg-white p-8 rounded-[4px]">
                <p class="text-sm text-muted">Struktur organisasi belum dipublikasikan.</p>
            </div>
        @else
            <div data-scroll-reveal class="public-card flex flex-wrap items-center justify-between gap-4 bg-sand/50 px-5 py-3.5 text-sm text-ink">
                <p>
                    Periode: <strong class="text-navy">{{ $activePeriod->name }}</strong>
                    @if ($activePeriod->starts_on)
                        ({{ $activePeriod->starts_on->format('d M Y') }}
                        &ndash;
                        {{ $activePeriod->ends_on ? $activePeriod->ends_on->format('d M Y') : 'Sekarang' }})
                    @endif
                </p>
                @if ($activePeriod->updated_at)
                    <p class="text-xs text-muted">
                        Pembaruan terakhir: {{ $activePeriod->updated_at->setTimezone($tz)->format('d M Y') }}
                    </p>
                @endif
            </div>

            <section data-scroll-reveal aria-labelledby="heading-bagan" class="space-y-4">
                <h2 id="heading-bagan" class="public-section-title text-xl font-bold text-navy">Bagan Organisasi</h2>
                <x-org-tree :units="$units" :memberships="$memberships" />
            </section>

            <section data-scroll-reveal aria-labelledby="heading-daftar" class="space-y-4 pt-2">
                <h2 id="heading-daftar" class="public-section-title text-xl font-bold text-navy">Daftar Pengurus (Tampilan Aksesibel)</h2>
                <x-org-list :memberships="$memberships" />
            </section>
        @endif
    </section>
</x-layouts.public>
