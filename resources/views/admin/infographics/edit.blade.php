<x-layouts.admin title="Kelola Infografis">
    <div class="mx-auto max-w-[820px] space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <h1 class="text-2xl font-bold text-navy">{{ $infographic->title }}</h1>
                <p class="mt-1 text-sm text-muted">Status: {{ $infographic->status->label() }}</p>
            </div>
            @if ($infographic->status === \App\Enums\ContentStatus::Published)
                <a href="{{ route('infographics.show', $infographic->slug) }}" target="_blank" rel="noopener" class="text-sm font-semibold text-teal hover:underline">
                    Lihat di Situs &rarr;
                </a>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.infographics.update', $infographic) }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
            @csrf
            @method('PUT')

            <x-form-field name="title" label="Judul infografis" :value="$infographic->title" required />
            <x-form-field name="slug" label="Slug URL" :value="$infographic->slug" />

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="category" class="block text-sm font-semibold text-navy">Kategori</label>
                    <select id="category" name="category" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected(old('category', $infographic->category) === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="status" class="block text-sm font-semibold text-navy">Status</label>
                    <select id="status" name="status" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                        <option value="draft" @selected(old('status', $infographic->status->value) === 'draft')>Draf</option>
                        <option value="published" @selected(old('status', $infographic->status->value) === 'published')>Terbit</option>
                        <option value="archived" @selected(old('status', $infographic->status->value) === 'archived')>Diarsipkan</option>
                    </select>
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="media_id" class="block text-sm font-semibold text-navy">Berkas gambar infografis</label>
                <select id="media_id" name="media_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                    <option value="">Pilih dari Pustaka Media</option>
                    @foreach ($mediaAssets as $media)
                        <option value="{{ $media->id }}" @selected((string) old('media_id', $infographic->media_id) === (string) $media->id)>
                            {{ $media->original_name }} — {{ $media->credit }} ({{ $media->consent_status->label() }})
                        </option>
                    @endforeach
                </select>
                @error('media_id')
                    <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <x-form-field name="alt_text" label="Teks alternatif / deskripsi tekstual grafik" :value="$infographic->alt_text" required />
            <x-form-field name="summary" label="Ringkasan" type="textarea" rows="3" :value="$infographic->summary" />

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field name="data_period" label="Periode data" :value="$infographic->data_period" />
                <x-form-field name="source_name" label="Sumber data" :value="$infographic->source_name" />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field name="source_url" label="Tautan referensi sumber (opsional)" type="url" :value="$infographic->source_url" />
                <x-form-field name="creator_credit" label="Kredit pembuat / desainer" :value="$infographic->creator_credit" />
            </div>

            <x-form-field name="methodology_note" label="Catatan metodologi / definisi istilah" type="textarea" rows="3" :value="$infographic->methodology_note" />

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan Perubahan</x-button>
                <a href="{{ route('admin.infographics.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Kembali</a>
            </div>
        </form>

        @can('delete', $infographic)
            <form method="POST" action="{{ route('admin.infographics.destroy', $infographic) }}" class="border border-line bg-white p-6 rounded-[4px]">
                @csrf
                @method('DELETE')
                <div class="flex items-center justify-between gap-4">
                    <p class="text-sm text-muted">Hapus infografis ini dari daftar aktif.</p>
                    <x-button type="submit" variant="danger">Hapus Infografis</x-button>
                </div>
            </form>
        @endcan
    </div>
</x-layouts.admin>
