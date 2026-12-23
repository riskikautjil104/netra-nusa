<x-layouts.admin title="Kelola Mitra">
    <div class="mx-auto max-w-[720px] space-y-6">
        <div class="border-b border-line pb-4">
            <h1 class="text-2xl font-bold text-navy">{{ $partner->name }}</h1>
            <p class="mt-1 text-sm text-muted">
                {{ $partner->isApproved() ? 'Disetujui untuk tampil publik' : 'Belum disetujui (disembunyikan dari publik)' }}
            </p>
        </div>

        <form method="POST" action="{{ route('admin.partners.update', $partner) }}" class="space-y-5 border border-line bg-white p-6 rounded-[4px]">
            @csrf
            @method('PUT')

            <x-form-field name="name" label="Nama mitra" :value="$partner->name" required />

            <div class="space-y-1.5">
                <label for="logo_media_id" class="block text-sm font-semibold text-navy">Logo mitra (opsional)</label>
                <select id="logo_media_id" name="logo_media_id" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                    <option value="">Tanpa logo</option>
                    @foreach ($mediaAssets as $media)
                        <option value="{{ $media->id }}" @selected((string) old('logo_media_id', $partner->logo_media_id) === (string) $media->id)>
                            {{ $media->original_name }} ({{ $media->consent_status->label() }})
                        </option>
                    @endforeach
                </select>
            </div>

            <x-form-field name="website_url" label="Situs web mitra (opsional)" type="url" :value="$partner->website_url" />
            <x-form-field name="description" label="Deskripsi singkat kerja sama" type="textarea" rows="3" :value="$partner->description" />
            <x-form-field name="sort_order" label="Urutan tampil" type="number" :value="$partner->sort_order" />

            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_approved" value="1" @checked(old('is_approved', $partner->isApproved()))>
                <span>Mitra telah menyetujui pencantuman nama &amp; logo di situs publik</span>
            </label>

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan Perubahan</x-button>
                <a href="{{ route('admin.partners.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Kembali</a>
            </div>
        </form>

        @can('delete', $partner)
            <form method="POST" action="{{ route('admin.partners.destroy', $partner) }}" class="border border-line bg-white p-6 rounded-[4px]">
                @csrf
                @method('DELETE')
                <div class="flex items-center justify-between gap-4">
                    <p class="text-sm text-muted">Hapus data mitra ini.</p>
                    <x-button type="submit" variant="danger">Hapus Mitra</x-button>
                </div>
            </form>
        @endcan
    </div>
</x-layouts.admin>
