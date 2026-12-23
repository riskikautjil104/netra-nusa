<x-layouts.admin title="Tambah Infografis">
    <div class="mx-auto max-w-[820px] space-y-6">
        <div class="border-b border-line pb-4">
            <h1 class="text-2xl font-bold text-navy">Tambah Infografis</h1>
            <p class="mt-1 text-sm text-muted">Untuk diterbitkan ke publik, wajib mengisi gambar infografis, alt text, periode data, dan sumber data.</p>
        </div>

        <form method="POST" action="{{ route('admin.infographics.store') }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
            @csrf

            <x-form-field name="title" label="Judul infografis" required />
            <x-form-field name="slug" label="Slug URL" hint="Kosongkan untuk dibuat otomatis dari judul." />

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="category" class="block text-sm font-semibold text-navy">Kategori</label>
                    <select id="category" name="category" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="status" class="block text-sm font-semibold text-navy">Status</label>
                    <select id="status" name="status" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                        <option value="draft" @selected(old('status', 'draft') === 'draft')>Draf</option>
                        <option value="published" @selected(old('status') === 'published')>Terbit</option>
                        <option value="archived" @selected(old('status') === 'archived')>Diarsipkan</option>
                    </select>
                    @error('status')
                        <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="media_id" class="block text-sm font-semibold text-navy">Berkas gambar infografis</label>
                <select id="media_id" name="media_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                    <option value="">Pilih dari Pustaka Media</option>
                    @foreach ($mediaAssets as $media)
                        <option value="{{ $media->id }}" @selected((string) old('media_id') === (string) $media->id)>
                            {{ $media->original_name }} — {{ $media->credit }} ({{ $media->consent_status->label() }})
                        </option>
                    @endforeach
                </select>
                @error('media_id')
                    <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <x-form-field name="alt_text" label="Teks alternatif / deskripsi tekstual grafik" required />
            <x-form-field name="summary" label="Ringkasan" type="textarea" rows="3" />

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field name="data_period" label="Periode data (mis. Jan–Des 2025)" />
                <x-form-field name="source_name" label="Sumber data" />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field name="source_url" label="Tautan referensi sumber (opsional)" type="url" />
                <x-form-field name="creator_credit" label="Kredit pembuat / desainer" />
            </div>

            <x-form-field name="methodology_note" label="Catatan metodologi / definisi istilah" type="textarea" rows="3" />

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan Infografis</x-button>
                <a href="{{ route('admin.infographics.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
