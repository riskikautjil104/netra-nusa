<x-layouts.admin title="Kelola Publikasi">
    <div class="mx-auto max-w-[820px] space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <h1 class="text-2xl font-bold text-navy">{{ $publication->title }}</h1>
                <p class="mt-1 text-sm text-muted">Status: {{ $publication->status->label() }} &middot; Unduhan: {{ $publication->download_count }}</p>
            </div>
            @if ($publication->status === \App\Enums\ContentStatus::Published)
                <a href="{{ route('publications.show', $publication->slug) }}" target="_blank" rel="noopener" class="text-sm font-semibold text-teal hover:underline">
                    Lihat di Situs &rarr;
                </a>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.publications.update', $publication) }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
            @csrf
            @method('PUT')

            <x-form-field name="title" label="Judul publikasi" :value="$publication->title" required />
            <x-form-field name="slug" label="Slug URL" :value="$publication->slug" />

            <div class="grid gap-5 sm:grid-cols-3">
                <div class="space-y-1.5">
                    <label for="type" class="block text-sm font-semibold text-navy">Jenis publikasi</label>
                    <select id="type" name="type" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                        @foreach ($types as $type)
                            <option value="{{ $type }}" @selected(old('type', $publication->type) === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <x-form-field name="year" label="Tahun" type="number" :value="$publication->year" required />

                <div class="space-y-1.5">
                    <label for="status" class="block text-sm font-semibold text-navy">Status</label>
                    <select id="status" name="status" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                        <option value="draft" @selected(old('status', $publication->status->value) === 'draft')>Draf</option>
                        <option value="published" @selected(old('status', $publication->status->value) === 'published')>Terbit</option>
                        <option value="archived" @selected(old('status', $publication->status->value) === 'archived')>Diarsipkan</option>
                    </select>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field name="authors" label="Penulis / Lembaga penerbit" :value="$publication->authors" />
                <x-form-field name="language" label="Bahasa" :value="$publication->language" required />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="file_media_id" class="block text-sm font-semibold text-navy">Dokumen PDF</label>
                    <select id="file_media_id" name="file_media_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                        <option value="">Pilih PDF</option>
                        @foreach ($pdfAssets as $pdf)
                            <option value="{{ $pdf->id }}" @selected((string) old('file_media_id', $publication->file_media_id) === (string) $pdf->id)>
                                {{ $pdf->original_name }} ({{ $pdf->formattedSize() }})
                            </option>
                        @endforeach
                    </select>
                    @error('file_media_id')
                        <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="cover_media_id" class="block text-sm font-semibold text-navy">Sampul (opsional)</label>
                    <select id="cover_media_id" name="cover_media_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                        <option value="">Tanpa sampul</option>
                        @foreach ($imageAssets as $img)
                            <option value="{{ $img->id }}" @selected((string) old('cover_media_id', $publication->cover_media_id) === (string) $img->id)>
                                {{ $img->original_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <x-form-field name="summary" label="Ringkasan" type="textarea" rows="3" :value="$publication->summary" />

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field name="identifier" label="DOI / ISBN (jika ada)" :value="$publication->identifier" />
                <x-form-field name="license" label="Lisensi / hak penggunaan" :value="$publication->license" />
            </div>

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan Perubahan</x-button>
                <a href="{{ route('admin.publications.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Kembali</a>
            </div>
        </form>

        @can('delete', $publication)
            <form method="POST" action="{{ route('admin.publications.destroy', $publication) }}" class="border border-line bg-white p-6 rounded-[4px]">
                @csrf
                @method('DELETE')
                <div class="flex items-center justify-between gap-4">
                    <p class="text-sm text-muted">Hapus publikasi ini dari daftar aktif.</p>
                    <x-button type="submit" variant="danger">Hapus Publikasi</x-button>
                </div>
            </form>
        @endcan
    </div>
</x-layouts.admin>
