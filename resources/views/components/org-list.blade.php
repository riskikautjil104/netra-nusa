@props([
    'memberships',
])

<div class="border border-line bg-white rounded-[4px]" role="region" aria-label="Daftar pengurus aksesibel">
    @if ($memberships->isEmpty())
        <p class="px-5 py-6 text-sm text-muted">Belum ada data kepengurusan pada periode ini.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                    <tr>
                        <th scope="col" class="px-5 py-3">Nama</th>
                        <th scope="col" class="px-5 py-3">Jabatan</th>
                        <th scope="col" class="px-5 py-3">Unit</th>
                        <th scope="col" class="px-5 py-3">Keterangan / Biografi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($memberships as $member)
                        <tr>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($member->person->hasPublicPhoto())
                                        <img
                                            src="{{ route('media.show', $member->person->photo) }}"
                                            alt="Foto {{ $member->person->name }}"
                                            loading="lazy"
                                            class="h-12 w-12 shrink-0 rounded-[4px] border border-line object-cover"
                                        >
                                    @else
                                        <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-[4px] border border-line bg-sand text-xs font-bold text-navy" aria-hidden="true">
                                            {{ mb_strtoupper(mb_substr($member->person->name, 0, 2)) }}
                                        </span>
                                    @endif
                                    <span class="font-semibold text-navy">{{ $member->person->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-ink">{{ $member->position->name }}</td>
                            <td class="px-5 py-4 text-muted">{{ $member->unit?->name ?? 'Pimpinan Lembaga' }}</td>
                            <td class="px-5 py-4 text-muted max-w-[45ch]">
                                @if ($member->person->hasPublicConsent() && $member->person->bio)
                                    {{ $member->person->bio }}
                                @else
                                    {{ $member->position->responsibility ?: '-' }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
