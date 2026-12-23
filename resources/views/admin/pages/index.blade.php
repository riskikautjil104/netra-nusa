<x-layouts.admin title="Halaman Statis">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <h1 class="text-2xl font-bold text-navy">Halaman Statis</h1>
            @can('create', \App\Models\Page::class)
                <a href="{{ route('admin.pages.create') }}" class="inline-flex items-center rounded-[4px] bg-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                    Buat Halaman
                </a>
            @endcan
        </div>

        <div class="border border-line bg-white rounded-[4px]">
            @if ($pages->isEmpty())
                <p class="px-5 py-6 text-sm text-muted">Belum ada halaman.</p>
            @else
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-5 py-3">Judul</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($pages as $page)
                            <tr>
                                <td class="px-5 py-3">
                                    <p class="font-semibold text-navy">{{ $page->title }}</p>
                                    <p class="text-xs text-muted">/halaman/{{ $page->slug }}</p>
                                </td>
                                <td class="px-5 py-3 font-medium text-navy">{{ $page->status->label() }}</td>
                                <td class="px-5 py-3 text-right space-x-3">
                                    @if ($page->isVisibleToPublic())
                                        <a href="{{ route('pages.show', $page->slug) }}" target="_blank" rel="noopener" class="font-semibold text-teal hover:underline">Buka Publik</a>
                                    @endif
                                    <a href="{{ route('admin.pages.preview', $page) }}" target="_blank" rel="noopener" class="font-semibold text-muted hover:text-navy hover:underline">Pratinjau</a>
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="font-semibold text-navy hover:underline">Kelola</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</x-layouts.admin>
