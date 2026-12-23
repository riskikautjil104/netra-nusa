<x-layouts.admin title="Tambah Bagian Tentang Lembaga">
    <div class="mx-auto max-w-[820px] space-y-6">
        <div class="border-b border-line pb-4">
            <h1 class="text-2xl font-bold text-navy">Tambah Bagian Tentang Lembaga</h1>
            <p class="mt-1 text-sm text-muted">Contoh: Profil Lembaga, Sejarah, Visi, Misi, dan Nilai, atau Legalitas.</p>
        </div>

        <form method="POST" action="{{ route('admin.about.store') }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
            @csrf

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field name="title" label="Judul bagian (label dropdown)" required />
                <x-form-field name="sort_order" label="Urutan tampil" type="number" value="0" />
            </div>

            <x-form-field name="slug" label="Slug URL" hint="Kosongkan untuk dibuat otomatis dari judul (mis. profil-lembaga, visi-misi)." />
            <x-rich-text-editor name="body" label="Isi halaman" required />

            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', true))>
                <span>Publikasikan &amp; tampilkan di dropdown Tentang Kami</span>
            </label>

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan Bagian</x-button>
                <a href="{{ route('admin.about.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
