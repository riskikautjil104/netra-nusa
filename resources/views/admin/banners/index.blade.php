<x-layouts.admin title="Banner Beranda">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-teal">Khusus Superadmin</p>
                <h1 class="mt-1 text-2xl font-bold text-navy">Banner Beranda</h1>
                <p class="mt-1 text-sm text-muted">Kelola gambar dan teks sambutan pada banner utama beranda publik. Banner aktif urutan pertama akan ditampilkan.</p>
            </div>
            @can('create', \App\Models\Banner::class)
                <a href="{{ route('admin.banners.create') }}" class="btn-hover inline-flex items-center rounded-[4px] bg-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                    Tambah Banner
                </a>
            @endcan
        </div>

        <div class="overflow-hidden rounded-[6px] border border-line bg-white">
            @if ($banners->isEmpty())
                <p class="px-5 py-6 text-sm text-muted">Belum ada banner kustom. Beranda saat ini menggunakan gambar bawaan (`maskot/banner.png`).</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                            <tr>
                                <th class="px-5 py-3">Urutan</th>
                                <th class="px-5 py-3">Pratinjau &amp; Judul</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($banners as $banner)
                                <tr class="hover:bg-paper/60">
                                    <td class="px-5 py-3 text-muted">{{ $banner->sort_order }}</td>
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-3">
                                            @if ($banner->media && $banner->media->isImage())
                                                <img
                                                    src="{{ route('admin.media.file', $banner->media) }}"
                                                    alt="{{ $banner->media->alt_text }}"
                                                    class="h-12 w-20 shrink-0 rounded-[4px] border border-line object-cover"
                                                >
                                            @endif
                                            <div>
                                                <p class="font-semibold text-navy">{{ $banner->title }}</p>
                                                @if ($banner->eyebrow)
                                                    <p class="text-xs text-muted">{{ $banner->eyebrow }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3">
                                        @if ($banner->is_active)
                                            <span class="rounded-[4px] bg-sand px-2.5 py-0.5 text-xs font-semibold text-navy">Aktif</span>
                                        @else
                                            <span class="text-xs text-muted">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3 text-right">
                                        <a href="{{ route('admin.banners.edit', $banner) }}" class="font-semibold text-navy hover:text-teal hover:underline">Kelola</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($banners->hasPages())
                    <div class="border-t border-line px-5 py-4">{{ $banners->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</x-layouts.admin>
