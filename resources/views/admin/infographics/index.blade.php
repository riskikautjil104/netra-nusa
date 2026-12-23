<x-layouts.admin title="Infografis">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <h1 class="text-2xl font-bold text-navy">Infografis</h1>
                <p class="mt-1 text-sm text-muted">Setiap infografis wajib mencantumkan sumber data, periode data, dan teks alternatif sebelum diterbitkan.</p>
            </div>
            @can('create', \App\Models\Infographic::class)
                <a href="{{ route('admin.infographics.create') }}" class="inline-flex items-center rounded-[4px] bg-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                    Tambah Infografis
                </a>
            @endcan
        </div>

        <div class="border border-line bg-white rounded-[4px]">
            @if ($infographics->isEmpty())
                <p class="px-5 py-6 text-sm text-muted">Belum ada infografis.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                            <tr>
                                <th class="px-5 py-3">Judul</th>
                                <th class="px-5 py-3">Sumber &amp; Periode</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($infographics as $item)
                                <tr>
                                    <td class="px-5 py-3">
                                        <p class="font-semibold text-navy">{{ $item->title }}</p>
                                        <p class="text-xs text-muted">{{ $item->category ?? 'Umum' }}</p>
                                    </td>
                                    <td class="px-5 py-3 text-muted">
                                        <p>{{ $item->source_name ?? 'Belum ada sumber' }}</p>
                                        <p class="text-xs">{{ $item->data_period ?? 'Belum ada periode' }}</p>
                                    </td>
                                    <td class="px-5 py-3 font-medium text-navy">{{ $item->status->label() }}</td>
                                    <td class="px-5 py-3 text-right">
                                        <a href="{{ route('admin.infographics.edit', $item) }}" class="font-semibold text-navy hover:underline">Kelola</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($infographics->hasPages())
                    <div class="border-t border-line px-5 py-4">{{ $infographics->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</x-layouts.admin>
