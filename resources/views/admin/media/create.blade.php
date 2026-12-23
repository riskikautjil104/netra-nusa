<x-layouts.admin title="Unggah Media">
    <div class="mx-auto max-w-[720px] space-y-6">
        <div class="border-b border-line pb-4">
            <h1 class="text-2xl font-bold text-navy">Unggah Berkas Media</h1>
            <p class="mt-1 text-sm text-muted">
                Format yang diterima: JPG, PNG, WebP (maksimal 5 MB) dan PDF (maksimal 20 MB). SVG ditolak.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
            @csrf

            <div class="space-y-1.5">
                <label for="file" class="block text-sm font-semibold text-navy">
                    Pilih berkas <span class="text-red-700" aria-hidden="true">*</span>
                </label>
                <input
                    id="file"
                    name="file"
                    type="file"
                    required
                    accept=".jpg,.jpeg,.png,.webp,.pdf"
                    class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-sm text-ink"
                >
                @error('file')
                    <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <x-form-field
                name="alt_text"
                label="Teks alternatif (alt text)"
                hint="Jelaskan isi foto atau dokumen secara singkat untuk aksesibilitas."
                required
            />

            <x-form-field
                name="credit"
                label="Kredit fotografer / pembuat"
                required
            />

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
                        <option value="{{ $status->value }}" @selected(old('consent_status', 'pending') === $status->value)>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
                @error('consent_status')
                    <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <x-form-field name="caption" label="Keterangan foto / dokumen" type="textarea" rows="3" />
            <x-form-field name="source" label="Sumber" />
            <x-form-field name="license" label="Lisensi" />

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Unggah Berkas</x-button>
                <a href="{{ route('admin.media.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
