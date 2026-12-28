<x-layouts.admin title="Tambah Banner">
    <div class="mx-auto max-w-[760px] space-y-6">
        <div class="border-b border-line pb-4">
            <h1 class="text-2xl font-bold text-navy">Tambah Banner Beranda</h1>
        </div>

        <form method="POST" action="{{ route('admin.banners.store') }}" class="space-y-5 rounded-[6px] border border-line bg-white p-6">
            @csrf

            <x-form-field name="eyebrow" label="Teks pembuka (opsional)" hint="Contoh: Selamat Datang di Portal Resmi NETRA NUSA" />
            <x-form-field name="title" label="Judul utama banner" required />
            <x-form-field name="subtitle" label="Deskripsi singkat" type="textarea" rows="3" />

            <div class="space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <label for="media_id" class="block text-sm font-semibold text-navy">Gambar latar banner (dari Pustaka Media)</label>
                    <a href="{{ route('admin.media.create') }}" target="_blank" rel="noopener" class="text-xs font-semibold text-teal hover:underline">
                        + Unggah gambar baru
                    </a>
                </div>
                <select id="media_id" name="media_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                    <option value="">Gunakan gambar bawaan (maskot/banner.png)</option>
                    @foreach ($mediaAssets as $media)
                        <option value="{{ $media->id }}" @selected((string) old('media_id') === (string) $media->id)>
                            {{ $media->original_name }} ({{ $media->consent_status->label() }})
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-muted">Pastikan gambar berstatus izin Disetujui / Tidak Memerlukan Izin.</p>
                @error('media_id')
                    <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-3">
                <x-form-field name="cta_label" label="Label tombol (opsional)" hint="Mis. Lihat Program" />
                <x-form-field name="cta_url" label="URL tombol (opsional)" hint="Mis. /program" />
                <x-form-field name="sort_order" label="Urutan tampil" type="number" value="0" />
            </div>

            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                <span>Aktifkan banner ini di beranda</span>
            </label>

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan Banner</x-button>
                <a href="{{ route('admin.banners.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
