<x-layouts.admin title="Kelola Banner">
    <div class="mx-auto max-w-[760px] space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <h1 class="text-2xl font-bold text-navy">{{ $banner->title }}</h1>
                <p class="mt-1 text-sm text-muted">{{ $banner->is_active ? 'Aktif di Beranda' : 'Nonaktif' }}</p>
            </div>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="text-sm font-semibold text-teal hover:underline">
                Lihat Beranda &rarr;
            </a>
        </div>

        <form method="POST" action="{{ route('admin.banners.update', $banner) }}" class="space-y-5 rounded-[6px] border border-line bg-white p-6">
            @csrf
            @method('PUT')

            <x-form-field name="eyebrow" label="Teks pembuka (opsional)" :value="$banner->eyebrow" />
            <x-form-field name="title" label="Judul utama banner" :value="$banner->title" required />
            <x-form-field name="subtitle" label="Deskripsi singkat" type="textarea" rows="3" :value="$banner->subtitle" />

            <div class="space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <label for="media_id" class="block text-sm font-semibold text-navy">Gambar latar banner (dari Pustaka Media)</label>
                    <a href="{{ route('admin.media.create') }}" target="_blank" rel="noopener" class="text-xs font-semibold text-teal hover:underline">
                        + Unggah gambar baru
                    </a>
                </div>
                <select id="media_id" name="media_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                    <option value="">Gunakan gambar bawaan (maskot/banner.png)</option>
                    @foreach ($mediaAssets as $media)
                        <option value="{{ $media->id }}" @selected((string) old('media_id', $banner->media_id) === (string) $media->id)>
                            {{ $media->original_name }} ({{ $media->consent_status->label() }})
                        </option>
                    @endforeach
                </select>
                @if ($banner->media && $banner->media->isImage())
                    <img
                        src="{{ route('admin.media.file', $banner->media) }}"
                        alt="{{ $banner->media->alt_text }}"
                        class="mt-2 max-h-44 w-full rounded-[4px] border border-line object-cover"
                    >
                @endif
            </div>

            <div class="grid gap-5 sm:grid-cols-3">
                <x-form-field name="cta_label" label="Label tombol (opsional)" :value="$banner->cta_label" />
                <x-form-field name="cta_url" label="URL tombol (opsional)" :value="$banner->cta_url" />
                <x-form-field name="sort_order" label="Urutan tampil" type="number" :value="$banner->sort_order" />
            </div>

            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->is_active))>
                <span>Aktifkan banner ini di beranda</span>
            </label>

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan Perubahan</x-button>
                <a href="{{ route('admin.banners.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Kembali</a>
            </div>
        </form>

        @can('delete', $banner)
            <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" class="rounded-[6px] border border-line bg-white p-6">
                @csrf
                @method('DELETE')
                <div class="flex items-center justify-between gap-4">
                    <p class="text-sm text-muted">Hapus banner ini.</p>
                    <x-button type="submit" variant="danger">Hapus Banner</x-button>
                </div>
            </form>
        @endcan
    </div>
</x-layouts.admin>
