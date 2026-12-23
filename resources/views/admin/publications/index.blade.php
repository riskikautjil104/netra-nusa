<x-layouts.admin title="Publikasi & Dokumen">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <h1 class="text-2xl font-bold text-navy">Publikasi dan Dokumen</h1>
                <p class="mt-1 text-sm text-muted">Laporan, kajian, policy brief, dan panduan yang dapat diunduh publik dalam format PDF.</p>
            </div>
            @can('create', \App\Models\Publication::class)
                <a href="{{ route('admin.publications.create') }}" class="inline-flex items-center rounded-[4px] bg-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                    Tambah Publikasi
                </a>
            @endcan
        </div>

        <div class="border border-line bg-white rounded-[4px]">
            @if ($publications->isEmpty())
                <p class="px-5 py-6 text-sm text-muted">Belum ada publikasi.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                            <tr>
                                <th class="px-5 py-3">Judul</th>
                                <th class="px-5 py-3">Jenis &amp; Tahun</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3">Unduhan</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($publications as $item)
                                <tr>
                                    <td class="px-5 py-3">
                                        <p class="font-semibold text-navy">{{ $item->title }}</p>
                                        <p class="text-xs text-muted">{{ $item->fileMedia?->formattedSize() ?? 'Belum ada PDF' }}</p>
                                    </td>
                                    <td class="px-5 py-3 text-muted">{{ $item->type }} &middot; {{ $item->year }}</td>
                                    <td class="px-5 py-3 font-medium text-navy">{{ $item->status->label() }}</td>
                                    <td class="px-5 py-3 text-muted">{{ $item->download_count }}</td>
                                    <td class="px-5 py-3 text-right">
                                        <a href="{{ route('admin.publications.edit', $item) }}" class="font-semibold text-navy hover:underline">Kelola</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($publications->hasPages())
                    <div class="border-t border-line px-5 py-4">{{ $publications->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</x-layouts.admin>
