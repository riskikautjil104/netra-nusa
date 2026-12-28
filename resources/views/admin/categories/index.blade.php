<x-layouts.admin title="Kategori Berita">
    <div class="grid gap-8 md:grid-cols-12 items-start">
        <div class="md:col-span-7 space-y-4">
            <div class="border-b border-line pb-3">
                <h1 class="text-2xl font-bold text-navy">Kategori Berita</h1>
            </div>
            <div class="overflow-hidden rounded-[6px] border border-line bg-white">
                @if ($categories->isEmpty())
                    <p class="px-5 py-6 text-sm text-muted">Belum ada kategori.</p>
                @else
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                            <tr>
                                <th class="px-5 py-3">Nama</th>
                                <th class="px-5 py-3">Slug</th>
                                <th class="px-5 py-3">Tulisan</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($categories as $category)
                                <tr class="hover:bg-paper/60">
                                    <td class="px-5 py-3 font-semibold text-navy">{{ $category->name }}</td>
                                    <td class="px-5 py-3 text-muted">{{ $category->slug }}</td>
                                    <td class="px-5 py-3 text-muted">{{ $category->posts_count }}</td>
                                    <td class="px-5 py-3 text-right">
                                        @can('delete', $category)
                                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Hapus</button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        @can('create', \App\Models\Category::class)
            <div class="md:col-span-5">
                <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4 rounded-[6px] border border-line bg-white p-6">
                    @csrf
                    <h2 class="text-lg font-bold text-navy">Tambah Kategori</h2>
                    <x-form-field name="name" label="Nama kategori" required />
                    <x-form-field name="description" label="Deskripsi" type="textarea" rows="3" />
                    <x-button type="submit">Simpan Kategori</x-button>
                </form>
            </div>
        @endcan
    </div>
</x-layouts.admin>
