@php
    $tz = \App\Models\Setting::getValue('timezone', 'Asia/Jayapura');
@endphp

<x-layouts.public title="Struktur Organisasi">
    <section class="w-full border-b border-line bg-white">
        <div class="mx-auto max-w-[1180px] px-4 py-10 sm:px-6 space-y-6">
            <header class="max-w-[70ch] space-y-2">
                <p class="text-xs font-bold uppercase tracking-wider text-teal">Tata Kelola Lembaga</p>
                <h1 class="text-3xl font-bold text-navy sm:text-4xl">Struktur Organisasi</h1>
                <p class="text-base leading-relaxed text-muted">
                    Susunan kepengurusan resmi lembaga berdasarkan periode yang disahkan.
                </p>
            </header>

            @if ($periods->isNotEmpty())
                <nav aria-label="Pilih periode kepengurusan" class="flex flex-wrap gap-2">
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

    <section class="mx-auto max-w-[1180px] px-4 py-10 sm:px-6 space-y-10">
        @if (! $activePeriod)
            <div class="border border-line bg-white p-8 rounded-[4px]">
                <p class="text-sm text-muted">Struktur organisasi belum dipublikasikan.</p>
            </div>
        @else
            <div class="flex flex-wrap items-center justify-between gap-4 border border-line bg-sand/50 px-5 py-3.5 rounded-[4px] text-sm text-ink">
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

            <section aria-labelledby="heading-bagan" class="space-y-4">
                <h2 id="heading-bagan" class="text-xl font-bold text-navy">Bagan Organisasi</h2>
                <x-org-tree :units="$units" :memberships="$memberships" />
            </section>

            <section aria-labelledby="heading-daftar" class="space-y-4 pt-2">
                <h2 id="heading-daftar" class="text-xl font-bold text-navy">Daftar Pengurus (Tampilan Aksesibel)</h2>
                <x-org-list :memberships="$memberships" />
            </section>
        @endif
    </section>
</x-layouts.public>
