@props([
    'units',
    'memberships',
])

@php
    $membersByUnit = $memberships->groupBy(fn ($m) => $m->unit_id ?? 0);
    $topMembers = $membersByUnit->get(0, collect());
    $rootUnits = $units->whereNull('parent_id');
    $childrenByParent = $units->whereNotNull('parent_id')->groupBy('parent_id');
@endphp

<div class="overflow-x-auto pb-2" role="region" aria-label="Bagan hierarki struktur organisasi">
    <div class="min-w-[640px] space-y-6">
        @if ($topMembers->isNotEmpty())
            <div class="border border-line bg-white p-5 rounded-[4px]">
                <h3 class="text-sm font-bold uppercase tracking-wide text-navy">Pimpinan Lembaga</h3>
                <ul class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($topMembers as $member)
                        <li class="flex items-start gap-4 border border-line bg-paper p-4 rounded-[4px]">
                            @if ($member->person->hasPublicPhoto())
                                <img
                                    src="{{ route('media.show', $member->person->photo) }}"
                                    alt="Foto {{ $member->person->name }}"
                                    loading="lazy"
                                    class="h-16 w-16 shrink-0 rounded-[4px] border border-line object-cover"
                                >
                            @else
                                <span class="inline-flex h-16 w-16 shrink-0 items-center justify-center rounded-[4px] border border-line bg-sand text-base font-bold text-navy" aria-hidden="true">
                                    {{ mb_strtoupper(mb_substr($member->person->name, 0, 2)) }}
                                </span>
                            @endif
                            <div class="min-w-0 space-y-1">
                                <p class="text-sm font-bold text-navy">{{ $member->person->name }}</p>
                                <p class="text-xs font-semibold text-teal">{{ $member->position->name }}</p>
                                @if ($member->person->hasPublicConsent() && $member->person->bio)
                                    <p class="text-xs leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit($member->person->bio, 90) }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($rootUnits->isNotEmpty())
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($rootUnits as $unit)
                    @php
                        $unitMembers = $membersByUnit->get($unit->id, collect());
                        $subUnits = $childrenByParent->get($unit->id, collect());
                    @endphp
                    <div class="border border-line bg-white p-5 rounded-[4px] space-y-4">
                        <div class="border-b border-line pb-3">
                            <h3 class="text-base font-bold text-navy">{{ $unit->name }}</h3>
                            @if ($unit->description)
                                <p class="mt-1 text-xs text-muted">{{ $unit->description }}</p>
                            @endif
                        </div>

                        @if ($unitMembers->isNotEmpty())
                            <ul class="space-y-4">
                                @foreach ($unitMembers as $member)
                                    <li class="flex items-start gap-3.5">
                                        @if ($member->person->hasPublicPhoto())
                                            <img
                                                src="{{ route('media.show', $member->person->photo) }}"
                                                alt="Foto {{ $member->person->name }}"
                                                loading="lazy"
                                                class="h-14 w-14 shrink-0 rounded-[4px] border border-line object-cover"
                                            >
                                        @else
                                            <span class="inline-flex h-14 w-14 shrink-0 items-center justify-center rounded-[4px] border border-line bg-sand text-sm font-bold text-navy" aria-hidden="true">
                                                {{ mb_strtoupper(mb_substr($member->person->name, 0, 2)) }}
                                            </span>
                                        @endif
                                        <div class="min-w-0 space-y-0.5">
                                            <p class="text-sm font-semibold text-navy">{{ $member->person->name }}</p>
                                            <p class="text-xs font-medium text-teal">{{ $member->position->name }}</p>
                                            @if ($member->person->hasPublicConsent() && $member->person->bio)
                                                <p class="text-xs leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit($member->person->bio, 80) }}</p>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        @if ($subUnits->isNotEmpty())
                            <div class="space-y-3 border-t border-line pt-3">
                                @foreach ($subUnits as $subUnit)
                                    @php
                                        $subMembers = $membersByUnit->get($subUnit->id, collect());
                                    @endphp
                                    <div class="border-l-2 border-sea pl-3 space-y-2">
                                        <h4 class="text-sm font-bold text-navy">{{ $subUnit->name }}</h4>
                                        @if ($subMembers->isNotEmpty())
                                            <ul class="space-y-2.5">
                                                @foreach ($subMembers as $member)
                                                    <li class="flex items-center gap-2.5 text-xs">
                                                        @if ($member->person->hasPublicPhoto())
                                                            <img
                                                                src="{{ route('media.show', $member->person->photo) }}"
                                                                alt="Foto {{ $member->person->name }}"
                                                                loading="lazy"
                                                                class="h-9 w-9 shrink-0 rounded-[4px] border border-line object-cover"
                                                            >
                                                        @endif
                                                        <div>
                                                            <p class="font-semibold text-ink">{{ $member->person->name }}</p>
                                                            <p class="text-muted">{{ $member->position->name }}</p>
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
