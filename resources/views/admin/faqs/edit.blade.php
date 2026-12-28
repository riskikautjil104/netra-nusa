<x-layouts.admin title="Kelola FAQ">
    <div class="mx-auto max-w-[820px] space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <h1 class="text-2xl font-bold text-navy">Ubah FAQ</h1>
                <p class="mt-1 text-sm text-muted">{{ $faq->is_published ? 'Publik' : 'Draf Privat' }}</p>
            </div>
            @if ($faq->is_published)
                <a href="{{ route('faq.index') }}" target="_blank" rel="noopener" class="text-sm font-semibold text-teal hover:underline">
                    Lihat di Situs &rarr;
                </a>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.faqs.update', $faq) }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
            @csrf
            @method('PUT')

            <x-form-field name="question" label="Pertanyaan" :value="$faq->question" required />

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field name="category" label="Kategori (opsional)" :value="$faq->category" />
                <x-form-field name="sort_order" label="Urutan tampil" type="number" :value="$faq->sort_order" />
            </div>

            <x-rich-text-editor name="answer" label="Jawaban" :value="$faq->answer" required />

            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $faq->is_published))>
                <span>Publikasikan ke halaman FAQ publik</span>
            </label>

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan Perubahan</x-button>
                <a href="{{ route('admin.faqs.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Kembali</a>
            </div>
        </form>

        @can('delete', $faq)
            <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="border border-line bg-white p-6 rounded-[4px]">
                @csrf
                @method('DELETE')
                <div class="flex items-center justify-between gap-4">
                    <p class="text-sm text-muted">Hapus pertanyaan ini.</p>
                    <x-button type="submit" variant="danger">Hapus FAQ</x-button>
                </div>
            </form>
        @endcan
    </div>
</x-layouts.admin>
