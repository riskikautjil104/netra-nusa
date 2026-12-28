<x-layouts.admin title="Pengelola Akun">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <h1 class="text-2xl font-bold text-navy">Pengelola Akun &amp; Peran</h1>
                <p class="mt-1 text-sm text-muted">Khusus Superadmin. Kelola peran akses dan status aktif akun CMS.</p>
            </div>
            @can('create', \App\Models\User::class)
                <a href="{{ route('admin.users.create') }}" class="btn-hover inline-flex items-center rounded-[4px] bg-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                    Tambah Pengelola
                </a>
            @endcan
        </div>

        <div class="overflow-hidden rounded-[6px] border border-line bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-5 py-3">Nama &amp; Email</th>
                            <th class="px-5 py-3">Peran</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($users as $managedUser)
                            <tr class="hover:bg-paper/60">
                                <td class="px-5 py-3">
                                    <p class="font-semibold text-navy">{{ $managedUser->name }}</p>
                                    <p class="text-xs text-muted">{{ $managedUser->email }}</p>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="rounded-[4px] bg-sand px-2.5 py-0.5 text-xs font-semibold text-navy">
                                        {{ $managedUser->role->label() }}
                                    </span>
                                </td>
                                <td class="px-5 py-3">
                                    @if ($managedUser->is_active)
                                        <span class="text-xs font-semibold text-teal">Aktif</span>
                                    @else
                                        <span class="text-xs font-semibold text-red-700">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('admin.users.edit', $managedUser) }}" class="font-semibold text-navy hover:text-teal hover:underline">Kelola</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($users->hasPages())
                <div class="border-t border-line px-5 py-4">{{ $users->links() }}</div>
            @endif
        </div>
    </div>
</x-layouts.admin>
