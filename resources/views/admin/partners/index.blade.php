<x-layouts.admin title="Mitra Lembaga">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <h1 class="text-2xl font-bold text-navy">Mitra Lembaga</h1>
                <p class="mt-1 text-sm text-muted">Hanya mitra yang sudah memiliki persetujuan pencantuman nama dan logo yang ditampilkan ke publik.</p>
            </div>
            @can('create', \App\Models\Partner::class)
                <a href="{{ route('admin.partners.create') }}" class="inline-flex items-center rounded-[4px] bg-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                    Tambah Mitra
                </a>
            @endcan
        </div>

        <div class="border border-line bg-white rounded-[4px]">
            @if ($partners->isEmpty())
                <p class="px-5 py-6 text-sm text-muted">Belum ada data mitra.</p>
            @else
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-5 py-3">Nama Mitra</th>
                            <th class="px-5 py-3">Status Persetujuan</th>
                            <th class="px-5 py-3">Urutan</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($partners as $partner)
                            <tr>
                                <td class="px-5 py-3">
                                    <p class="font-semibold text-navy">{{ $partner->name }}</p>
                                    @if ($partner->website_url)
                                        <p class="text-xs text-muted">{{ $partner->website_url }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-muted">
                                    {{ $partner->isApproved() ? 'Disetujui (' . $partner->approved_at->format('d M Y') . ')' : 'Menunggu Persetujuan (Privat)' }}
                                </td>
                                <td class="px-5 py-3 text-muted">{{ $partner->sort_order }}</td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('admin.partners.edit', $partner) }}" class="font-semibold text-navy hover:underline">Kelola</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if ($partners->hasPages())
                    <div class="border-t border-line px-5 py-4">{{ $partners->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</x-layouts.admin>
