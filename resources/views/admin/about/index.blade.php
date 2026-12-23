<x-layouts.admin title="Tentang Lembaga">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <h1 class="text-2xl font-bold text-navy">Tentang Lembaga</h1>
                <p class="mt-1 text-sm text-muted">
                    Bagian yang dipublikasikan (mis. Profil Lembaga, Sejarah, Visi &amp; Misi, Legalitas) otomatis muncul pada menu dropdown <strong>Tentang Kami</strong> di situs publik.
                </p>
            </div>
            @can('create', \App\Models\AboutSection::class)
                <a href="{{ route('admin.about.create') }}" class="inline-flex items-center rounded-[4px] bg-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                    Tambah Bagian
                </a>
            @endcan
        </div>

        <div class="border border-line bg-white rounded-[4px]">
            @if ($sections->isEmpty())
                <p class="px-5 py-6 text-sm text-muted">Belum ada bagian Tentang Lembaga.</p>
            @else
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-5 py-3">Urutan</th>
                            <th class="px-5 py-3">Judul Menu</th>
                            <th class="px-5 py-3">URL Publik</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($sections as $section)
                            <tr>
                                <td class="px-5 py-3 text-muted">{{ $section->sort_order }}</td>
                                <td class="px-5 py-3 font-semibold text-navy">{{ $section->title }}</td>
                                <td class="px-5 py-3 text-xs text-muted">/tentang/{{ $section->slug }}</td>
                                <td class="px-5 py-3 text-muted">{{ $section->is_published ? 'Publik (Tampil di Dropdown)' : 'Draf Privat' }}</td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('admin.about.edit', $section) }}" class="font-semibold text-navy hover:underline">Kelola</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if ($sections->hasPages())
                    <div class="border-t border-line px-5 py-4">{{ $sections->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</x-layouts.admin>
