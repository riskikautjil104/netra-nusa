<x-layouts.admin title="Ubah Metadata Media">
    <div class="mx-auto max-w-[720px] space-y-6">
        <div class="border-b border-line pb-4">
            <h1 class="text-2xl font-bold text-navy">Metadata Media</h1>
            <p class="mt-1 text-sm text-muted">
                {{ $mediaAsset->original_name }} &middot; {{ $mediaAsset->mime }} &middot; {{ $mediaAsset->formattedSize() }}
            </p>
        </div>

        <div class="border border-line bg-white p-4 rounded-[4px]">
            @if ($mediaAsset->isImage())
                <img
                    src="{{ route('admin.media.file', $mediaAsset) }}"
                    alt="{{ $mediaAsset->alt_text }}"
                    class="max-h-80 rounded-[4px] border border-line object-contain"
                >
            @else
                <a href="{{ route('admin.media.file', $mediaAsset) }}" class="text-sm font-semibold text-teal hover:underline">
                    Unduh berkas PDF ({{ $mediaAsset->formattedSize() }})
                </a>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.media.update', $mediaAsset) }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
            @csrf
            @method('PUT')

            <x-form-field name="alt_text" label="Teks alternatif (alt text)" :value="$mediaAsset->alt_text" required />
            <x-form-field name="credit" label="Kredit fotografer / pembuat" :value="$mediaAsset->credit" required />

            <div class="space-y-1.5">
                <label for="consent_status" class="block text-sm font-semibold text-navy">
                    Status izin penggunaan <span class="text-red-700" aria-hidden="true">*</span>
                </label>
                <select
                    id="consent_status"
                    name="consent_status"
                    required
                    class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink focus:border-teal focus:outline-none"
                >
                    @foreach ($consentStatuses as $status)
                        <option value="{{ $status->value }}" @selected(old('consent_status', $mediaAsset->consent_status->value) === $status->value)>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
                @error('consent_status')
                    <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <x-form-field name="caption" label="Keterangan foto / dokumen" type="textarea" rows="3" :value="$mediaAsset->caption" />
            <x-form-field name="source" label="Sumber" :value="$mediaAsset->source" />
            <x-form-field name="license" label="Lisensi" :value="$mediaAsset->license" />

            <div class="flex items-center justify-between pt-2">
                <div class="flex items-center gap-4">
                    <x-button type="submit">Simpan Perubahan</x-button>
                    <a href="{{ route('admin.media.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Kembali</a>
                </div>
            </div>
        </form>

        @can('delete', $mediaAsset)
            <form method="POST" action="{{ route('admin.media.destroy', $mediaAsset) }}" class="border border-line bg-white p-6 rounded-[4px]">
                @csrf
                @method('DELETE')
                <div class="flex items-center justify-between gap-4">
                    <p class="text-sm text-muted">Hapus berkas media ini dari daftar aktif.</p>
                    <x-button type="submit" variant="danger">Hapus Media</x-button>
                </div>
            </form>
        @endcan
    </div>
</x-layouts.admin>
