<x-layouts.public title="Atur Ulang Kata Sandi">
    <section class="mx-auto max-w-[460px] px-4 py-12 sm:px-6">
        <div class="border border-line bg-white p-6 sm:p-8 rounded-[4px]">
            <h1 class="text-2xl font-bold text-navy">Atur Ulang Kata Sandi</h1>
            <p class="mt-2 text-sm text-muted">
                Masukkan alamat email akun Anda. Kami akan mengirimkan tautan untuk membuat kata sandi baru.
            </p>

            @if (session('status'))
                <div class="mt-4 rounded-[4px] border border-sea bg-paper px-4 py-3 text-sm text-navy" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
                @csrf

                <x-form-field
                    name="email"
                    label="Alamat email"
                    type="email"
                    required
                    autocomplete="email"
                    autofocus
                />

                <x-button type="submit" class="w-full">
                    Kirim Tautan Pengaturan Ulang
                </x-button>
            </form>

            <p class="mt-6 text-sm text-muted">
                <a href="{{ route('login') }}" class="font-semibold text-teal hover:underline">
                    Kembali ke halaman masuk
                </a>
            </p>
        </div>
    </section>
</x-layouts.public>
