<x-layouts.admin title="Pengaturan Lembaga">
    <div class="mx-auto max-w-[720px] space-y-6">
        <div class="border-b border-line pb-4">
            <p class="text-xs font-bold uppercase tracking-wider text-teal">Konfigurasi Sistem</p>
            <h1 class="mt-1 text-2xl font-bold text-navy">Pengaturan Identitas Situs</h1>
            <p class="mt-1 text-sm text-muted">
                Nama resmi lembaga, email kontak, dan zona waktu tampilan dikelola dari halaman ini.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-5 rounded-[6px] border border-line bg-white p-6">
            @csrf
            @method('PUT')

            <x-form-field
                name="site_name"
                label="Nama singkat lembaga"
                :value="$settings['site_name']"
                required
            />

            <x-form-field
                name="site_long_name"
                label="Nama panjang resmi lembaga"
                :value="$settings['site_long_name']"
                required
            />

            <div class="space-y-1.5">
                <label for="timezone" class="block text-sm font-semibold text-navy">
                    Zona waktu tampilan <span class="text-red-700" aria-hidden="true">*</span>
                </label>
                <select
                    id="timezone"
                    name="timezone"
                    class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink focus:border-teal focus:outline-none"
                >
                    @foreach (['Asia/Jayapura' => 'WIT (Asia/Jayapura)', 'Asia/Makassar' => 'WITA (Asia/Makassar)', 'Asia/Jakarta' => 'WIB (Asia/Jakarta)', 'UTC' => 'UTC'] as $tz => $label)
                        <option value="{{ $tz }}" @selected(old('timezone', $settings['timezone']) === $tz)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('timezone')
                    <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <x-form-field
                name="contact_email"
                label="Email kontak resmi"
                type="email"
                :value="$settings['contact_email']"
            />

            @can('update', \App\Models\Setting::class)
                <div class="pt-2">
                    <x-button type="submit">Simpan Pengaturan</x-button>
                </div>
            @else
                <p class="rounded-[4px] bg-sand/60 px-3 py-2 text-xs font-medium text-navy">
                    Hanya Superadmin yang dapat menyimpan perubahan pengaturan.
                </p>
            @endcan
        </form>
    </div>
</x-layouts.admin>
