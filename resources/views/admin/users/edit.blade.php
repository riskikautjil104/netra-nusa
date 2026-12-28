<x-layouts.admin title="Kelola Akun">
    <div class="mx-auto max-w-[680px] space-y-6">
        <div class="border-b border-line pb-4">
            <h1 class="text-2xl font-bold text-navy">{{ $managedUser->name }}</h1>
            <p class="mt-1 text-sm text-muted">{{ $managedUser->email }} &middot; {{ $managedUser->role->label() }}</p>
        </div>

        <form method="POST" action="{{ route('admin.users.update', $managedUser) }}" class="space-y-5 rounded-[6px] border border-line bg-white p-6">
            @csrf
            @method('PUT')

            <x-form-field name="name" label="Nama lengkap" :value="$managedUser->name" required />
            <x-form-field name="email" label="Alamat email" type="email" :value="$managedUser->email" required />

            <div class="space-y-1.5">
                <label for="role" class="block text-sm font-semibold text-navy">Peran akses</label>
                <select id="role" name="role" class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink">
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}" @selected(old('role', $managedUser->role->value) === $role->value)>{{ $role->label() }}</option>
                    @endforeach
                </select>
                @error('role')
                    <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field name="password" label="Kata sandi baru (opsional)" type="password" autocomplete="new-password" hint="Kosongkan bila tidak ingin mengubah kata sandi." />
                <x-form-field name="password_confirmation" label="Konfirmasi kata sandi baru" type="password" autocomplete="new-password" />
            </div>

            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $managedUser->is_active))>
                <span>Akun aktif (menonaktifkan akun langsung mencabut akses login)</span>
            </label>

            <div class="flex items-center gap-4 pt-2">
                <x-button type="submit">Simpan Perubahan</x-button>
                <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-muted hover:text-navy">Kembali</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
