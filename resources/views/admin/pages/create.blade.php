<x-layouts.admin title="Buat Halaman">
    <div class="mx-auto max-w-[820px] space-y-6">
        <div class="border-b border-line pb-4">
            <h1 class="text-2xl font-bold text-navy">Buat Draf Halaman</h1>
        </div>

        <form method="POST" action="{{ route('admin.pages.store') }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
            @csrf
            <x-form-field name="title" label="Judul halaman" required />
            <x-form-field name="slug" label="Slug URL" hint="Kosongkan untuk dibuat otomatis dari judul." />
            <x-rich-text-editor name="body" label="Isi halaman" required />
            <x-form-field name="seo_title" label="Judul SEO (opsional)" />
            <x-form-field name="seo_description" label="Deskripsi SEO (opsional)" type="textarea" rows="2" />
            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan Draf</x-button>
                <a href="{{ route('admin.pages.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
