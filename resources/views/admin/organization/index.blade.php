<x-layouts.admin title="Struktur Organisasi">
    <div class="space-y-8">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <h1 class="text-2xl font-bold text-navy">Struktur Organisasi</h1>
                <p class="mt-1 text-sm text-muted">
                    Kelola periode kepengurusan, unit, jabatan, profil pengurus, dan penempatan. Mengganti periode aktif tidak menghapus arsip periode sebelumnya.
                </p>
            </div>
            <a href="{{ route('organization.index') }}" target="_blank" rel="noopener" class="text-sm font-semibold text-teal hover:underline">
                Lihat Halaman Publik &rarr;
            </a>
        </div>

        {{-- Periode Kepengurusan --}}
        <section class="grid gap-6 lg:grid-cols-12">
            <div class="lg:col-span-7 border border-line bg-white p-5 rounded-[4px] space-y-4">
                <h2 class="text-base font-bold text-navy">Periode Kepengurusan</h2>
                @if ($periods->isEmpty())
                    <p class="text-sm text-muted">Belum ada periode kepengurusan.</p>
                @else
                    <div class="divide-y divide-line text-sm">
                        @foreach ($periods as $period)
                            <div class="py-3 flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <a href="{{ route('admin.organization.index', ['period_id' => $period->id]) }}" class="font-semibold text-navy hover:text-teal">
                                        {{ $period->name }}
                                    </a>
                                    <p class="text-xs text-muted">
                                        {{ $period->starts_on->format('d M Y') }} &ndash; {{ $period->ends_on ? $period->ends_on->format('d M Y') : 'Sekarang' }}
                                        &middot; {{ $period->is_current ? 'Aktif' : 'Arsip' }}
                                        &middot; {{ $period->is_published ? 'Publik' : 'Draf Privat' }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    @if (! $period->is_current)
                                        <form method="POST" action="{{ route('admin.organization.periods.current', $period) }}">
                                            @csrf
                                            <x-button type="submit" variant="secondary" class="px-2.5 py-1 text-xs">Jadikan Aktif</x-button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.organization.periods.publish', $period) }}">
                                        @csrf
                                        <x-button type="submit" variant="secondary" class="px-2.5 py-1 text-xs">
                                            {{ $period->is_published ? 'Sembunyikan' : 'Publikasikan' }}
                                        </x-button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <form method="POST" action="{{ route('admin.organization.periods.store') }}" class="lg:col-span-5 border border-line bg-white p-5 rounded-[4px] space-y-4">
                @csrf
                <h2 class="text-base font-bold text-navy">Tambah Periode</h2>
                <x-form-field name="name" label="Nama periode (mis. 2026–2029)" required />
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-form-field name="starts_on" label="Mulai" type="date" required />
                    <x-form-field name="ends_on" label="Berakhir (opsional)" type="date" />
                </div>
                <div class="flex flex-wrap gap-4 text-sm">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_current" value="1">
                        <span>Periode aktif saat ini</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_published" value="1">
                        <span>Publikasikan ke situs</span>
                    </label>
                </div>
                <x-button type="submit">Simpan Periode</x-button>
            </form>
        </section>

        {{-- Penempatan pada Periode Terpilih --}}
        @if ($selectedPeriod)
            <section class="grid gap-6 lg:grid-cols-12">
                <div class="lg:col-span-7 border border-line bg-white p-5 rounded-[4px] space-y-4">
                    <h2 class="text-base font-bold text-navy">Susunan Pengurus: {{ $selectedPeriod->name }}</h2>
                    @if ($memberships->isEmpty())
                        <p class="text-sm text-muted">Belum ada penempatan pengurus di periode ini.</p>
                    @else
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                                <tr>
                                    <th class="px-3 py-2">Urutan</th>
                                    <th class="px-3 py-2">Nama</th>
                                    <th class="px-3 py-2">Jabatan</th>
                                    <th class="px-3 py-2">Unit</th>
                                    <th class="px-3 py-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                @foreach ($memberships as $membership)
                                    <tr>
                                        <td class="px-3 py-2 text-muted">{{ $membership->sort_order }}</td>
                                        <td class="px-3 py-2 font-semibold text-navy">{{ $membership->person->name }}</td>
                                        <td class="px-3 py-2 text-ink">{{ $membership->position->name }}</td>
                                        <td class="px-3 py-2 text-muted">{{ $membership->unit?->name ?? 'Pimpinan Lembaga' }}</td>
                                        <td class="px-3 py-2 text-right">
                                            <form method="POST" action="{{ route('admin.organization.memberships.destroy', $membership) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>

                <form method="POST" action="{{ route('admin.organization.memberships.store') }}" class="lg:col-span-5 border border-line bg-white p-5 rounded-[4px] space-y-4">
                    @csrf
                    <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
                    <h2 class="text-base font-bold text-navy">Tempatkan Pengurus</h2>

                    <div class="space-y-1.5">
                        <label for="person_id" class="block text-sm font-semibold text-navy">Pengurus</label>
                        <select id="person_id" name="person_id" required class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-sm text-ink">
                            @foreach ($people as $person)
                                <option value="{{ $person->id }}">{{ $person->name }} ({{ $person->hasPublicConsent() ? 'Dengan izin' : 'Tanpa izin publik' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="position_id" class="block text-sm font-semibold text-navy">Jabatan</label>
                        <select id="position_id" name="position_id" required class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-sm text-ink">
                            @foreach ($positions as $position)
                                <option value="{{ $position->id }}">{{ $position->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="unit_id" class="block text-sm font-semibold text-navy">Unit (opsional)</label>
                        <select id="unit_id" name="unit_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-sm text-ink">
                            <option value="">Pimpinan Lembaga</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <x-form-field name="sort_order" label="Urutan tampil" type="number" value="0" />
                    <x-button type="submit">Tambahkan ke Periode</x-button>
                </form>
            </section>
        @endif

        {{-- Master Unit, Jabatan, dan Orang --}}
        <section class="grid gap-6 lg:grid-cols-3">
            <form method="POST" action="{{ route('admin.organization.units.store') }}" class="border border-line bg-white p-5 rounded-[4px] space-y-4">
                @csrf
                <h2 class="text-base font-bold text-navy">Tambah Unit</h2>
                <x-form-field name="name" label="Nama unit" required />
                <div class="space-y-1.5">
                    <label for="parent_id" class="block text-sm font-semibold text-navy">Induk unit (opsional)</label>
                    <select id="parent_id" name="parent_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-sm text-ink">
                        <option value="">Unit tingkat atas</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                        @endforeach
                    </select>
                </div>
                <x-form-field name="sort_order" label="Urutan" type="number" value="0" />
                <x-button type="submit">Simpan Unit</x-button>
            </form>

            <form method="POST" action="{{ route('admin.organization.positions.store') }}" class="border border-line bg-white p-5 rounded-[4px] space-y-4">
                @csrf
                <h2 class="text-base font-bold text-navy">Tambah Jabatan</h2>
                <x-form-field name="name" label="Nama jabatan" required />
                <x-form-field name="level" label="Tingkat hierarki (1 = tertinggi)" type="number" value="1" required />
                <x-form-field name="responsibility" label="Tanggung jawab singkat" type="textarea" rows="2" />
                <x-button type="submit">Simpan Jabatan</x-button>
            </form>

            <form method="POST" action="{{ route('admin.organization.people.store') }}" class="border border-line bg-white p-5 rounded-[4px] space-y-4">
                @csrf
                <h2 class="text-base font-bold text-navy">Tambah Profil Pengurus</h2>
                <x-form-field name="name" label="Nama lengkap" required />
                <div class="space-y-1.5">
                    <label for="photo_media_id" class="block text-sm font-semibold text-navy">Foto resmi (opsional)</label>
                    <select id="photo_media_id" name="photo_media_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-sm text-ink">
                        <option value="">Tanpa foto</option>
                        @foreach ($mediaAssets as $media)
                            <option value="{{ $media->id }}">{{ $media->original_name }} ({{ $media->consent_status->label() }})</option>
                        @endforeach
                    </select>
                </div>
                <x-form-field name="bio" label="Biografi singkat" type="textarea" rows="2" />
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="has_consent" value="1">
                    <span>Ada persetujuan publikasi foto &amp; bio</span>
                </label>
                <x-button type="submit">Simpan Pengurus</x-button>
            </form>
        </section>

        @if ($people->isNotEmpty())
            <section class="border border-line bg-white p-5 rounded-[4px] space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-navy">Daftar Pengurus Terdaftar &amp; Foto</h2>
                    <a href="{{ route('admin.media.create') }}" target="_blank" rel="noopener" class="text-xs font-semibold text-teal hover:underline">
                        + Unggah foto tim di Pustaka Media
                    </a>
                </div>
                <div class="divide-y divide-line">
                    @foreach ($people as $person)
                        <div class="py-4 flex flex-wrap items-start justify-between gap-4">
                            <div class="flex items-start gap-3">
                                @if ($person->photo && $person->photo->isImage())
                                    <img
                                        src="{{ route('admin.media.file', $person->photo) }}"
                                        alt="Foto {{ $person->name }}"
                                        class="h-12 w-12 shrink-0 rounded-[4px] border border-line object-cover"
                                    >
                                @else
                                    <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-[4px] border border-line bg-sand text-xs font-bold text-navy">
                                        {{ mb_strtoupper(mb_substr($person->name, 0, 2)) }}
                                    </span>
                                @endif
                                <div>
                                    <p class="font-semibold text-navy">{{ $person->name }}</p>
                                    <p class="text-xs text-muted">
                                        {{ $person->hasPublicConsent() ? 'Izin publikasi aktif (' . $person->consent_at->format('d M Y') . ')' : 'Belum ada izin publikasi (foto & bio disembunyikan)' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-3">
                                <form method="POST" action="{{ route('admin.organization.people.update', $person) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="name" value="{{ $person->name }}" required aria-label="Nama {{ $person->name }}" class="rounded-[4px] border border-line bg-white px-2.5 py-1.5 text-xs text-ink w-40">
                                    <select name="photo_media_id" aria-label="Foto {{ $person->name }}" class="rounded-[4px] border border-line bg-white px-2.5 py-1.5 text-xs text-ink max-w-[200px]">
                                        <option value="">Tanpa foto</option>
                                        @foreach ($mediaAssets as $media)
                                            <option value="{{ $media->id }}" @selected((int) $person->photo_media_id === (int) $media->id)>
                                                {{ $media->original_name }} ({{ $media->consent_status->label() }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="bio" value="{{ $person->bio }}" placeholder="Bio singkat..." aria-label="Bio {{ $person->name }}" class="rounded-[4px] border border-line bg-white px-2.5 py-1.5 text-xs text-ink w-44">
                                    <x-button type="submit" variant="secondary" class="px-2.5 py-1 text-xs">Simpan Foto/Profil</x-button>
                                </form>

                                <form method="POST" action="{{ route('admin.organization.people.consent', $person) }}">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold text-teal hover:underline">
                                        {{ $person->hasPublicConsent() ? 'Cabut Izin' : 'Berikan Izin' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.admin>
