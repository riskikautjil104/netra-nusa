<x-layouts.admin title="FAQ">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <h1 class="text-2xl font-bold text-navy">Pertanyaan yang Sering Diajukan (FAQ)</h1>
                <p class="mt-1 text-sm text-muted">Pertanyaan yang dipublikasikan akan tampil di halaman publik /faq.</p>
            </div>
            @can('create', \App\Models\Faq::class)
                <a href="{{ route('admin.faqs.create') }}" class="inline-flex items-center rounded-[4px] bg-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                    Tambah FAQ
                </a>
            @endcan
        </div>

        <div class="border border-line bg-white rounded-[4px]">
            @if ($faqs->isEmpty())
                <p class="px-5 py-6 text-sm text-muted">Belum ada data FAQ.</p>
            @else
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-5 py-3">Urutan</th>
                            <th class="px-5 py-3">Pertanyaan</th>
                            <th class="px-5 py-3">Kategori</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($faqs as $faq)
                            <tr>
                                <td class="px-5 py-3 text-muted">{{ $faq->sort_order }}</td>
                                <td class="px-5 py-3 font-semibold text-navy">{{ $faq->question }}</td>
                                <td class="px-5 py-3 text-muted">{{ $faq->category ?? 'Umum' }}</td>
                                <td class="px-5 py-3 text-muted">{{ $faq->is_published ? 'Publik' : 'Draf Privat' }}</td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('admin.faqs.edit', $faq) }}" class="font-semibold text-navy hover:underline">Kelola</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if ($faqs->hasPages())
                    <div class="border-t border-line px-5 py-4">{{ $faqs->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</x-layouts.admin>
