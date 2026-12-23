<x-layouts.admin title="Kelola Program">
    <div class="mx-auto max-w-[820px] space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <h1 class="text-2xl font-bold text-navy">{{ $program->title }}</h1>
                <p class="mt-1 text-sm text-muted">Status: {{ $program->status->label() }} &middot; {{ $program->is_published ? 'Publik' : 'Draf Privat' }}</p>
            </div>
            @if ($program->is_published)
                <a href="{{ route('programs.show', $program->slug) }}" target="_blank" rel="noopener" class="text-sm font-semibold text-teal hover:underline">
                    Lihat di Situs &rarr;
                </a>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.programs.update', $program) }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
            @csrf
            @method('PUT')

            <x-form-field name="title" label="Nama program" :value="$program->title" required />
            <x-form-field name="slug" label="Slug URL" :value="$program->slug" />

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="status" class="block text-sm font-semibold text-navy">Status pelaksanaan</label>
                    <select id="status" name="status" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', $program->status->value) === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <x-form-field name="location" label="Wilayah kerja umum" :value="$program->location" />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field name="starts_on" label="Tanggal mulai" type="date" :value="$program->starts_on?->format('Y-m-d')" />
                <x-form-field name="ends_on" label="Tanggal selesai (opsional)" type="date" :value="$program->ends_on?->format('Y-m-d')" />
            </div>

            <div class="space-y-1.5">
                <label for="featured_media_id" class="block text-sm font-semibold text-navy">Gambar dokumentasi (opsional)</label>
                <select id="featured_media_id" name="featured_media_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                    <option value="">Tanpa gambar</option>
                    @foreach ($mediaAssets as $media)
                        <option value="{{ $media->id }}" @selected((string) old('featured_media_id', $program->featured_media_id) === (string) $media->id)>
                            {{ $media->original_name }} — {{ $media->credit }} ({{ $media->consent_status->label() }})
                        </option>
                    @endforeach
                </select>
            </div>

            <x-form-field name="summary" label="Ringkasan program" type="textarea" rows="3" :value="$program->summary" required />
            <x-form-field name="objectives" label="Tujuan program (opsional)" type="textarea" rows="3" :value="$program->objectives" />
            <x-rich-text-editor name="body" label="Latar belakang, aktivitas, dan keluaran" :value="$program->body" required />

            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $program->is_published))>
                <span>Publikasikan ke halaman situs</span>
            </label>

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan Perubahan</x-button>
                <a href="{{ route('admin.programs.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Kembali</a>
            </div>
        </form>

        @can('delete', $program)
            <form method="POST" action="{{ route('admin.programs.destroy', $program) }}" class="border border-line bg-white p-6 rounded-[4px]">
                @csrf
                @method('DELETE')
                <div class="flex items-center justify-between gap-4">
                    <p class="text-sm text-muted">Hapus program ini dari daftar aktif.</p>
                    <x-button type="submit" variant="danger">Hapus Program</x-button>
                </div>
            </form>
        @endcan
    </div>
</x-layouts.admin>
