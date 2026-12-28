<x-layouts.auth title="Buat Kata Sandi Baru">
    <div class="rounded-[6px] border border-line bg-white p-6 sm:p-8 shadow-sm">
        <div class="border-b border-line pb-4">
            <p class="text-xs font-bold uppercase tracking-wider text-teal">Keamanan Akun</p>
            <h1 class="mt-1 text-2xl font-bold text-navy">Buat Kata Sandi Baru</h1>
            <p class="mt-1.5 text-sm text-muted">
                Gunakan minimal 12 karakter dengan kombinasi huruf besar, huruf kecil, dan angka.
            </p>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-5">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <x-form-field
                name="email"
                label="Alamat email"
                type="email"
                :value="$request->query('email')"
                required
                autocomplete="email"
            />

            <x-form-field
                name="password"
                label="Kata sandi baru"
                type="password"
                required
                autocomplete="new-password"
            />

            <x-form-field
                name="password_confirmation"
                label="Konfirmasi kata sandi baru"
                type="password"
                required
                autocomplete="new-password"
            />

            <x-button type="submit" class="w-full">
                Simpan Kata Sandi Baru
            </x-button>
        </form>
    </div>
</x-layouts.auth>
