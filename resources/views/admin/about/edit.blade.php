<x-layouts.admin title="Kelola Bagian Tentang Lembaga">
    <div class="mx-auto max-w-[820px] space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <h1 class="text-2xl font-bold text-navy">{{ $section->title }}</h1>
                <p class="mt-1 text-sm text-muted">URL: /tentang/{{ $section->slug }}</p>
            </div>
            @if ($section->is_published)
                <a href="{{ route('about.show', $section->slug) }}" target="_blank" rel="noopener" class="text-sm font-semibold text-teal hover:underline">
                    Lihat di Situs &rarr;
                </a>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.about.update', $section) }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
            @csrf
            @method('PUT')

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field name="title" label="Judul bagian (label dropdown)" :value="$section->title" required />
                <x-form-field name="sort_order" label="Urutan tampil" type="number" :value="$section->sort_order" />
            </div>

            <x-form-field name="slug" label="Slug URL" :value="$section->slug" />
            <x-rich-text-editor name="body" label="Isi halaman" :value="$section->body" required />

            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $section->is_published))>
                <span>Publikasikan &amp; tampilkan di dropdown Tentang Kami</span>
            </label>

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan Perubahan</x-button>
                <a href="{{ route('admin.about.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Kembali</a>
            </div>
        </form>

        @can('delete', $section)
            <form method="POST" action="{{ route('admin.about.destroy', $section) }}" class="border border-line bg-white p-6 rounded-[4px]">
                @csrf
                @method('DELETE')
                <div class="flex items-center justify-between gap-4">
                    <p class="text-sm text-muted">Hapus bagian ini.</p>
                    <x-button type="submit" variant="danger">Hapus Bagian</x-button>
                </div>
            </form>
        @endcan
    </div>
</x-layouts.admin>
