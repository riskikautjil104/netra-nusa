<x-layouts.auth title="Atur Ulang Kata Sandi">
    <div class="rounded-[6px] border border-line bg-white p-6 sm:p-8 shadow-sm">
        <div class="border-b border-line pb-4">
            <p class="text-xs font-bold uppercase tracking-wider text-teal">Pemulihan Akses</p>
            <h1 class="mt-1 text-2xl font-bold text-navy">Atur Ulang Kata Sandi</h1>
            <p class="mt-1.5 text-sm text-muted">
                Masukkan alamat email akun Anda. Kami akan mengirimkan tautan untuk membuat kata sandi baru.
            </p>
        </div>

        @if (session('status'))
            <div class="mt-5 rounded-[4px] border border-sea bg-sand/50 px-4 py-3 text-sm text-navy" role="status">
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

        <p class="mt-6 border-t border-line pt-4 text-sm text-muted">
            <a href="{{ route('login') }}" class="font-semibold text-teal hover:underline">
                &larr; Kembali ke halaman masuk
            </a>
        </p>
    </div>
</x-layouts.auth>
