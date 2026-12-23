<x-layouts.admin title="Tulis Berita">
    <div class="mx-auto max-w-[820px] space-y-6">
        <div class="border-b border-line pb-4">
            <h1 class="text-2xl font-bold text-navy">Buat Draf Tulisan</h1>
        </div>

        <form method="POST" action="{{ route('admin.posts.store') }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
            @csrf

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="type" class="block text-sm font-semibold text-navy">Jenis tulisan</label>
                    <select id="type" name="type" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                        @foreach ($types as $type)
                            <option value="{{ $type->value }}" @selected(old('type', 'news') === $type->value)>{{ $type->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="category_id" class="block text-sm font-semibold text-navy">Kategori</label>
                    <select id="category_id" name="category_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                        <option value="">Tanpa kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <x-form-field name="title" label="Judul" required />
            <x-form-field name="slug" label="Slug URL" hint="Kosongkan untuk dibuat otomatis dari judul." />

            <div class="space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <label for="featured_media_id" class="block text-sm font-semibold text-navy">Gambar utama (dari Pustaka Media)</label>
                    <a href="{{ route('admin.media.create') }}" target="_blank" rel="noopener" class="text-xs font-semibold text-teal hover:underline">
                        + Unggah gambar baru
                    </a>
                </div>
                <select id="featured_media_id" name="featured_media_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                    <option value="">Tanpa gambar utama</option>
                    @foreach ($mediaAssets as $media)
                        <option value="{{ $media->id }}" @selected((string) old('featured_media_id') === (string) $media->id)>
                            {{ $media->original_name }} — {{ $media->credit }} ({{ $media->consent_status->label() }})
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-muted">Hanya gambar dengan status izin Disetujui / Tidak Memerlukan Izin yang akan tampil di situs publik.</p>
                @error('featured_media_id')
                    <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <x-form-field name="excerpt" label="Ringkasan (dek)" type="textarea" rows="2" />
            <x-rich-text-editor name="body" label="Isi tulisan" required />

            @if ($tags->isNotEmpty())
                <div class="space-y-2">
                    <p class="text-sm font-semibold text-navy">Tag</p>
                    <div class="flex flex-wrap gap-3">
                        @foreach ($tags as $tag)
                            <label class="inline-flex items-center gap-2 text-sm text-ink">
                                <input type="checkbox" name="tag_ids[]" value="{{ $tag->id }}" @checked(in_array($tag->id, old('tag_ids', [])))>
                                <span>{{ $tag->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            <x-form-field name="seo_title" label="Judul SEO (opsional)" />
            <x-form-field name="seo_description" label="Deskripsi SEO (opsional)" type="textarea" rows="2" />

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan Draf</x-button>
                <a href="{{ route('admin.posts.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
