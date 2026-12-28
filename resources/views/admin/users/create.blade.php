<x-layouts.admin title="Tambah Pengelola">
    <div class="mx-auto max-w-[680px] space-y-6">
        <div class="border-b border-line pb-4">
            <h1 class="text-2xl font-bold text-navy">Tambah Akun Pengelola</h1>
            <p class="mt-1 text-sm text-muted">Kata sandi minimal 12 karakter dengan kombinasi huruf besar, huruf kecil, dan angka.</p>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5 rounded-[6px] border border-line bg-white p-6">
            @csrf

            <x-form-field name="name" label="Nama lengkap" required />
            <x-form-field name="email" label="Alamat email" type="email" required />

            <div class="space-y-1.5">
                <label for="role" class="block text-sm font-semibold text-navy">Peran akses</label>
                <select id="role" name="role" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}" @selected(old('role', 'writer') === $role->value)>{{ $role->label() }}</option>
                    @endforeach
                </select>
                @error('role')
                    <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field name="password" label="Kata sandi" type="password" required autocomplete="new-password" />
                <x-form-field name="password_confirmation" label="Konfirmasi kata sandi" type="password" required autocomplete="new-password" />
            </div>

            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                <span>Akun aktif</span>
            </label>

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Buat Akun</x-button>
                <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
