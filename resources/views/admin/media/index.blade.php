<x-layouts.admin title="Pustaka Media">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <h1 class="text-2xl font-bold text-navy">Pustaka Media</h1>
                <p class="mt-1 text-sm text-muted">
                    Seluruh unggahan diperiksa tipe dan ukurannya, diberi nama UUID, serta dibersihkan metadata EXIF/GPS-nya.
                </p>
            </div>

            @can('create', \App\Models\MediaAsset::class)
                <a href="{{ route('admin.media.create') }}" class="inline-flex items-center rounded-[4px] bg-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                    Unggah Media
                </a>
            @endcan
        </div>

        <form method="GET" action="{{ route('admin.media.index') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label for="consent_status" class="block text-xs font-semibold text-navy">Status izin</label>
                <select id="consent_status" name="consent_status" class="mt-1 rounded-[4px] border border-line bg-white px-3 py-2 text-sm text-ink">
                    <option value="">Semua status</option>
                    @foreach ($consentStatuses as $status)
                        <option value="{{ $status->value }}" @selected(request('consent_status') === $status->value)>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <x-button type="submit" variant="secondary">Saring</x-button>
        </form>

        <div class="border border-line bg-white rounded-[4px]">
            @if ($mediaAssets->isEmpty())
                <p class="px-5 py-6 text-sm text-muted">Belum ada berkas media.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                            <tr>
                                <th class="px-5 py-3">Pratinjau / Nama</th>
                                <th class="px-5 py-3">Tipe &amp; Ukuran</th>
                                <th class="px-5 py-3">Kredit</th>
                                <th class="px-5 py-3">Status Izin</th>
                                <th class="px-5 py-3">Tampilan</th>
                                <th class="px-5 py-3">Pengunggah</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($mediaAssets as $asset)
                                <tr>
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-3">
                                            @if ($asset->isImage())
                                                <img
                                                    src="{{ route('admin.media.file', $asset) }}"
                                                    alt="{{ $asset->alt_text }}"
                                                    class="h-12 w-16 shrink-0 rounded-[4px] border border-line object-cover"
                                                >
                                            @else
                                                <span class="inline-flex h-12 w-16 shrink-0 items-center justify-center rounded-[4px] border border-line bg-paper text-xs font-bold text-navy">
                                                    PDF
                                                </span>
                                            @endif
                                            <div>
                                                <p class="font-semibold text-navy">{{ $asset->original_name }}</p>
                                                <p class="text-xs text-muted">{{ \Illuminate\Support\Str::limit($asset->alt_text, 60) }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3 text-muted">
                                        {{ $asset->mime }}<br>
                                        <span class="text-xs">{{ $asset->formattedSize() }}@if ($asset->width && $asset->height) &middot; {{ $asset->width }}&times;{{ $asset->height }}@endif</span>
                                    </td>
                                    <td class="px-5 py-3 text-ink">{{ $asset->credit }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-navy font-medium">{{ $asset->consent_status->label() }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-muted">{{ $asset->is_published ? 'Galeri publik' : 'Draf privat' }}</td>
                                    <td class="px-5 py-3 text-muted">{{ $asset->uploader?->name ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-right space-x-3">
                                        <a href="{{ route('admin.media.file', $asset) }}" target="_blank" rel="noopener" class="font-semibold text-teal hover:underline">Lihat</a>
                                        <a href="{{ route('admin.media.edit', $asset) }}" class="font-semibold text-navy hover:underline">Ubah</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($mediaAssets->hasPages())
                    <div class="border-t border-line px-5 py-4">
                        {{ $mediaAssets->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-layouts.admin>
