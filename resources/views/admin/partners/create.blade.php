<x-layouts.admin title="Tambah Mitra">
    <div class="mx-auto max-w-[720px] space-y-6">
        <div class="border-b border-line pb-4">
            <h1 class="text-2xl font-bold text-navy">Tambah Mitra</h1>
        </div>

        <form method="POST" action="{{ route('admin.partners.store') }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
            @csrf

            <x-form-field name="name" label="Nama mitra" required />

            <div class="space-y-1.5">
                <label for="logo_media_id" class="block text-sm font-semibold text-navy">Logo mitra (opsional)</label>
                <select id="logo_media_id" name="logo_media_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                    <option value="">Tanpa logo</option>
                    @foreach ($mediaAssets as $media)
                        <option value="{{ $media->id }}" @selected((string) old('logo_media_id') === (string) $media->id)>
                            {{ $media->original_name }} ({{ $media->consent_status->label() }})
                        </option>
                    @endforeach
                </select>
            </div>

            <x-form-field name="website_url" label="Situs web mitra (opsional)" type="url" />
            <x-form-field name="description" label="Deskripsi singkat kerja sama" type="textarea" rows="3" />
            <x-form-field name="sort_order" label="Urutan tampil" type="number" value="0" />

            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_approved" value="1" @checked(old('is_approved'))>
                <span>Mitra telah menyetujui pencantuman nama &amp; logo di situs publik</span>
            </label>

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan Mitra</x-button>
                <a href="{{ route('admin.partners.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
