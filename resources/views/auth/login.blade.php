<x-layouts.auth title="Masuk Pengelola">
    <div class="rounded-[6px] border border-line bg-white p-6 sm:p-8 shadow-sm">
        <div class="border-b border-line pb-4">
            <p class="text-xs font-bold uppercase tracking-wider text-teal">Akses CMS</p>
            <h1 class="mt-1 text-2xl font-bold text-navy">Masuk Pengelola</h1>
            <p class="mt-1.5 text-sm text-muted">
                Gunakan akun resmi lembaga yang telah terdaftar untuk mengelola konten situs.
            </p>
        </div>

        @if (session('status'))
            <div class="mt-5 rounded-[4px] border border-sea bg-sand/50 px-4 py-3 text-sm text-navy" role="status">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
            @csrf

            <x-form-field
                name="email"
                label="Alamat email"
                type="email"
                required
                autocomplete="email"
                autofocus
            />

            <x-form-field
                name="password"
                label="Kata sandi"
                type="password"
                required
                autocomplete="current-password"
            />

            <div class="flex items-center justify-between gap-4">
                <label class="inline-flex items-center gap-2 text-sm text-ink">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="h-4 w-4 rounded-[2px] border-line text-teal focus:ring-teal"
                    >
                    <span>Ingat sesi ini</span>
                </label>

                <a href="{{ route('password.request') }}" class="text-sm font-semibold text-teal hover:underline">
                    Lupa kata sandi?
                </a>
            </div>

            <x-button type="submit" class="w-full">
                Masuk ke CMS
            </x-button>
        </form>
    </div>
</x-layouts.auth>
