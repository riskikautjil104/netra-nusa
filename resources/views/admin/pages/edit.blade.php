<x-layouts.admin title="Kelola Halaman">
    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-8 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
                <div>
                    <h1 class="text-2xl font-bold text-navy">{{ $page->title }}</h1>
                    <p class="mt-1 text-sm text-muted">Status saat ini: <strong class="text-navy">{{ $page->status->label() }}</strong></p>
                </div>
                <a href="{{ route('admin.pages.preview', $page) }}" target="_blank" rel="noopener" class="text-sm font-semibold text-teal hover:underline">
                    Pratinjau &rarr;
                </a>
            </div>

            <form method="POST" action="{{ route('admin.pages.update', $page) }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
                @csrf
                @method('PUT')
                <x-form-field name="title" label="Judul halaman" :value="$page->title" required />
                <x-form-field name="slug" label="Slug URL" :value="$page->slug" />
                <x-rich-text-editor name="body" label="Isi halaman" :value="$page->body" required />
                <x-form-field name="seo_title" label="Judul SEO (opsional)" :value="$page->seo_title" />
                <x-form-field name="seo_description" label="Deskripsi SEO (opsional)" type="textarea" rows="2" :value="$page->seo_description" />
                <x-button type="submit">Simpan Perubahan</x-button>
            </form>
        </div>

        <aside class="lg:col-span-4 space-y-6">
            <section class="border border-line bg-white p-5 rounded-[4px] space-y-4">
                <h2 class="text-base font-bold text-navy">Alur Editorial</h2>
                <form method="POST" action="{{ route('admin.pages.transition', $page) }}" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="status" class="block text-sm font-semibold text-navy">Ubah status ke</label>
                        <select id="status" name="status" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-sm text-ink">
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}">{{ $status->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <x-form-field name="published_at" label="Jadwal terbit (opsional)" type="datetime-local" />
                    <x-form-field name="note" label="Catatan editorial" type="textarea" rows="2" />
                    <x-button type="submit" class="w-full">Proses Status</x-button>
                </form>
            </section>
        </aside>
    </div>
</x-layouts.admin>
