<x-layouts.admin title="Tambah Program">
    <div class="mx-auto max-w-[820px] space-y-6">
        <div class="border-b border-line pb-4">
            <h1 class="text-2xl font-bold text-navy">Tambah Program Kerja</h1>
        </div>

        <form method="POST" action="{{ route('admin.programs.store') }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
            @csrf

            <x-form-field name="title" label="Nama program" required />
            <x-form-field name="slug" label="Slug URL" hint="Kosongkan untuk dibuat otomatis dari nama program." />

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="status" class="block text-sm font-semibold text-navy">Status pelaksanaan</label>
                    <select id="status" name="status" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', 'planned') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <x-form-field name="location" label="Wilayah kerja umum" hint="Hindari menulis koordinat presisi habitat sensitif." />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field name="starts_on" label="Tanggal mulai" type="date" />
                <x-form-field name="ends_on" label="Tanggal selesai (opsional)" type="date" />
            </div>

            <div class="space-y-1.5">
                <label for="featured_media_id" class="block text-sm font-semibold text-navy">Gambar dokumentasi (opsional)</label>
                <select id="featured_media_id" name="featured_media_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                    <option value="">Tanpa gambar</option>
                    @foreach ($mediaAssets as $media)
                        <option value="{{ $media->id }}" @selected((string) old('featured_media_id') === (string) $media->id)>
                            {{ $media->original_name }} — {{ $media->credit }} ({{ $media->consent_status->label() }})
                        </option>
                    @endforeach
                </select>
            </div>

            <x-form-field name="summary" label="Ringkasan program" type="textarea" rows="3" required />
            <x-form-field name="objectives" label="Tujuan program (opsional)" type="textarea" rows="3" />
            <x-rich-text-editor name="body" label="Latar belakang, aktivitas, dan keluaran" required />

            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published'))>
                <span>Publikasikan ke halaman situs</span>
            </label>

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan Program</x-button>
                <a href="{{ route('admin.programs.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
