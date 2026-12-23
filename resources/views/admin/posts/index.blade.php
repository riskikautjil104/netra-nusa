<x-layouts.admin title="Daftar Berita & Artikel">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <h1 class="text-2xl font-bold text-navy">Berita dan Artikel</h1>
                <p class="mt-1 text-sm text-muted">Alur editorial: Draf &rarr; Tinjauan &rarr; Disetujui / Revisi &rarr; Terjadwal / Terbit &rarr; Arsip.</p>
            </div>
            @can('create', \App\Models\Post::class)
                <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center rounded-[4px] bg-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                    Tulis Berita
                </a>
            @endcan
        </div>

        <form method="GET" action="{{ route('admin.posts.index') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label for="status" class="block text-xs font-semibold text-navy">Status</label>
                <select id="status" name="status" class="mt-1 rounded-[4px] border border-line bg-white px-3 py-2 text-sm text-ink">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <x-button type="submit" variant="secondary">Saring</x-button>
        </form>

        <div class="border border-line bg-white rounded-[4px]">
            @if ($posts->isEmpty())
                <p class="px-5 py-6 text-sm text-muted">Belum ada tulisan.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                            <tr>
                                <th class="px-5 py-3">Judul</th>
                                <th class="px-5 py-3">Jenis</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3">Penulis</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($posts as $post)
                                <tr>
                                    <td class="px-5 py-3">
                                        <p class="font-semibold text-navy">{{ $post->title }}</p>
                                        <p class="text-xs text-muted">/berita/{{ $post->slug }}</p>
                                    </td>
                                    <td class="px-5 py-3 text-muted">{{ $post->type->label() }}</td>
                                    <td class="px-5 py-3 font-medium text-navy">{{ $post->status->label() }}</td>
                                    <td class="px-5 py-3 text-muted">{{ $post->author?->name }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-right space-x-3">
                                        <a href="{{ route('admin.posts.preview', $post) }}" target="_blank" rel="noopener" class="font-semibold text-teal hover:underline">Pratinjau</a>
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="font-semibold text-navy hover:underline">Kelola</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($posts->hasPages())
                    <div class="border-t border-line px-5 py-4">{{ $posts->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</x-layouts.admin>
