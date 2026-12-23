<x-layouts.admin title="Tambah Publikasi">
    <div class="mx-auto max-w-[820px] space-y-6">
        <div class="border-b border-line pb-4">
            <h1 class="text-2xl font-bold text-navy">Tambah Publikasi</h1>
        </div>

        <form method="POST" action="{{ route('admin.publications.store') }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
            @csrf

            <x-form-field name="title" label="Judul publikasi" required />
            <x-form-field name="slug" label="Slug URL" hint="Kosongkan untuk dibuat otomatis dari judul." />

            <div class="grid gap-5 sm:grid-cols-3">
                <div class="space-y-1.5">
                    <label for="type" class="block text-sm font-semibold text-navy">Jenis publikasi</label>
                    <select id="type" name="type" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                        @foreach ($types as $type)
                            <option value="{{ $type }}" @selected(old('type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <x-form-field name="year" label="Tahun" type="number" :value="date('Y')" required />

                <div class="space-y-1.5">
                    <label for="status" class="block text-sm font-semibold text-navy">Status</label>
                    <select id="status" name="status" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                        <option value="draft" @selected(old('status', 'draft') === 'draft')>Draf</option>
                        <option value="published" @selected(old('status') === 'published')>Terbit</option>
                        <option value="archived" @selected(old('status') === 'archived')>Diarsipkan</option>
                    </select>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field name="authors" label="Penulis / Lembaga penerbit" />
                <x-form-field name="language" label="Bahasa" value="Indonesia" required />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="file_media_id" class="block text-sm font-semibold text-navy">Dokumen PDF (dari Pustaka Media)</label>
                    <select id="file_media_id" name="file_media_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                        <option value="">Pilih PDF</option>
                        @foreach ($pdfAssets as $pdf)
                            <option value="{{ $pdf->id }}" @selected((string) old('file_media_id') === (string) $pdf->id)>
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
                            <option value="{{ $img->id }}" @selected((string) old('cover_media_id') === (string) $img->id)>
                                {{ $img->original_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <x-form-field name="summary" label="Ringkasan" type="textarea" rows="3" />

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field name="identifier" label="DOI / ISBN (jika ada)" />
                <x-form-field name="license" label="Lisensi / hak penggunaan" />
            </div>

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan Publikasi</x-button>
                <a href="{{ route('admin.publications.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
