<x-layouts.public title="Buat Kata Sandi Baru">
    <section class="mx-auto max-w-[460px] px-4 py-12 sm:px-6">
        <div class="border border-line bg-white p-6 sm:p-8 rounded-[4px]">
            <h1 class="text-2xl font-bold text-navy">Buat Kata Sandi Baru</h1>
            <p class="mt-2 text-sm text-muted">
                Gunakan minimal 12 karakter dengan kombinasi huruf besar, huruf kecil, dan angka.
            </p>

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
    </section>
</x-layouts.public>
