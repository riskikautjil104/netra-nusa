<x-layouts.admin title="Tambah FAQ">
    <div class="mx-auto max-w-[820px] space-y-6">
        <div class="border-b border-line pb-4">
            <h1 class="text-2xl font-bold text-navy">Tambah FAQ</h1>
        </div>

        <form method="POST" action="{{ route('admin.faqs.store') }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
            @csrf

            <x-form-field name="question" label="Pertanyaan" required />

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field name="category" label="Kategori (opsional)" hint="Mis. Umum, Kolaborasi, Data & Publikasi." />
                <x-form-field name="sort_order" label="Urutan tampil" type="number" value="0" />
            </div>

            <x-rich-text-editor name="answer" label="Jawaban" required />

            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', true))>
                <span>Publikasikan ke halaman FAQ publik</span>
            </label>

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan FAQ</x-button>
                <a href="{{ route('admin.faqs.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
