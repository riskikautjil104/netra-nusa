<x-layouts.admin title="Kelola Tulisan">
    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-8 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
                <div>
                    <h1 class="text-2xl font-bold text-navy">{{ $post->title }}</h1>
                    <p class="mt-1 text-sm text-muted">Status saat ini: <strong class="text-navy">{{ $post->status->label() }}</strong></p>
                </div>
                <a href="{{ route('admin.posts.preview', $post) }}" target="_blank" rel="noopener" class="text-sm font-semibold text-teal hover:underline">
                    Pratinjau &rarr;
                </a>
            </div>

            <form method="POST" action="{{ route('admin.posts.update', $post) }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
                @csrf
                @method('PUT')

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label for="type" class="block text-sm font-semibold text-navy">Jenis tulisan</label>
                        <select id="type" name="type" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                            @foreach ($types as $type)
                                <option value="{{ $type->value }}" @selected(old('type', $post->type->value) === $type->value)>{{ $type->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="category_id" class="block text-sm font-semibold text-navy">Kategori</label>
                        <select id="category_id" name="category_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                            <option value="">Tanpa kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id', $post->category_id) === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <x-form-field name="title" label="Judul" :value="$post->title" required />
                <x-form-field name="slug" label="Slug URL" :value="$post->slug" hint="Mengubah slug akan membuat redirect 301 otomatis dari URL lama." />

                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <label for="featured_media_id" class="block text-sm font-semibold text-navy">Gambar utama (dari Pustaka Media)</label>
                        <a href="{{ route('admin.media.create') }}" target="_blank" rel="noopener" class="text-xs font-semibold text-teal hover:underline">
                            + Unggah gambar baru
                        </a>
                    </div>
                    <select id="featured_media_id" name="featured_media_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                        <option value="">Tanpa gambar utama</option>
                        @foreach ($mediaAssets as $media)
                            <option value="{{ $media->id }}" @selected((string) old('featured_media_id', $post->featured_media_id) === (string) $media->id)>
                                {{ $media->original_name }} — {{ $media->credit }} ({{ $media->consent_status->label() }})
                            </option>
                        @endforeach
                    </select>
                    @if ($post->featuredMedia && $post->featuredMedia->isImage())
                        <img
                            src="{{ route('admin.media.file', $post->featuredMedia) }}"
                            alt="{{ $post->featuredMedia->alt_text }}"
                            class="mt-2 max-h-48 rounded-[4px] border border-line object-cover"
                        >
                    @endif
                    <p class="text-xs text-muted">Hanya gambar dengan status izin Disetujui / Tidak Memerlukan Izin yang akan tampil di situs publik.</p>
                </div>

                <x-form-field name="excerpt" label="Ringkasan (dek)" type="textarea" rows="2" :value="$post->excerpt" />
                <x-rich-text-editor name="body" label="Isi tulisan" :value="$post->body" required />

                @if ($tags->isNotEmpty())
                    @php
                        $selectedTags = old('tag_ids', $post->tags->pluck('id')->all());
                    @endphp
                    <div class="space-y-2">
                        <p class="text-sm font-semibold text-navy">Tag</p>
                        <div class="flex flex-wrap gap-3">
                            @foreach ($tags as $tag)
                                <label class="inline-flex items-center gap-2 text-sm text-ink">
                                    <input type="checkbox" name="tag_ids[]" value="{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags))>
                                    <span>{{ $tag->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <x-form-field name="seo_title" label="Judul SEO (opsional)" :value="$post->seo_title" />
                <x-form-field name="seo_description" label="Deskripsi SEO (opsional)" type="textarea" rows="2" :value="$post->seo_description" />

                @can('update', $post)
                    <x-button type="submit">Simpan Perubahan</x-button>
                @else
                    <p class="text-sm text-muted">Tulisan dalam status ini tidak dapat Anda sunting.</p>
                @endcan
            </form>
        </div>

        <aside class="lg:col-span-4 space-y-6">
            <section class="border border-line bg-white p-5 rounded-[4px] space-y-4">
                <h2 class="text-base font-bold text-navy">Alur Editorial</h2>
                @if ($post->review_note)
                    <p class="rounded-[4px] bg-sand p-3 text-xs text-navy">
                        <strong>Catatan terakhir:</strong> {{ $post->review_note }}
                    </p>
                @endif

                <form method="POST" action="{{ route('admin.posts.transition', $post) }}" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="status" class="block text-sm font-semibold text-navy">Ubah status ke</label>
                        <select id="status" name="status" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-sm text-ink">
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}">{{ $status->label() }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <x-form-field name="published_at" label="Jadwal terbit (opsional)" type="datetime-local" />
                    <x-form-field name="note" label="Catatan editorial" type="textarea" rows="2" />
                    <x-button type="submit" class="w-full">Proses Status</x-button>
                </form>
            </section>

            <section class="border border-line bg-white p-5 rounded-[4px] space-y-3">
                <h2 class="text-base font-bold text-navy">Riwayat Revisi</h2>
                <ul class="divide-y divide-line text-xs">
                    @forelse ($post->revisions as $revision)
                        <li class="py-2.5 space-y-0.5">
                            <p class="font-semibold text-navy">{{ $revision->status->label() }} &middot; {{ $revision->user?->name ?? 'Sistem' }}</p>
                            <p class="text-muted">{{ $revision->created_at?->format('d M Y H:i') }}</p>
                            @if ($revision->note)
                                <p class="text-ink">{{ $revision->note }}</p>
                            @endif
                        </li>
                    @empty
                        <li class="py-2 text-muted">Belum ada revisi.</li>
                    @endforelse
                </ul>
            </section>
        </aside>
    </div>
</x-layouts.admin>
