<x-layouts.admin title="Program Kerja">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
            <div>
                <h1 class="text-2xl font-bold text-navy">Program Kerja</h1>
                <p class="mt-1 text-sm text-muted">Kelola program kerja lembaga beserta status pelaksanaan dan visibilitas publik.</p>
            </div>
            @can('create', \App\Models\Program::class)
                <a href="{{ route('admin.programs.create') }}" class="inline-flex items-center rounded-[4px] bg-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-navy">
                    Tambah Program
                </a>
            @endcan
        </div>

        <form method="GET" action="{{ route('admin.programs.index') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label for="status" class="block text-xs font-semibold text-navy">Status program</label>
                <select id="status" name="status" class="mt-1 rounded-[4px] border border-line bg-white px-3 py-2 text-sm text-ink">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <x-button type="submit" variant="secondary">Saring</x-button>
        </form>

        <div class="border border-line bg-white rounded-[4px]">
            @if ($programs->isEmpty())
                <p class="px-5 py-6 text-sm text-muted">Belum ada program yang tercatat.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                            <tr>
                                <th class="px-5 py-3">Nama Program</th>
                                <th class="px-5 py-3">Wilayah</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3">Publikasi</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($programs as $program)
                                <tr>
                                    <td class="px-5 py-3">
                                        <p class="font-semibold text-navy">{{ $program->title }}</p>
                                        <p class="text-xs text-muted">/program/{{ $program->slug }}</p>
                                    </td>
                                    <td class="px-5 py-3 text-muted">{{ $program->location ?? '-' }}</td>
                                    <td class="px-5 py-3 font-medium text-navy">{{ $program->status->label() }}</td>
                                    <td class="px-5 py-3 text-muted">{{ $program->is_published ? 'Publik' : 'Draf Privat' }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-right">
                                        <a href="{{ route('admin.programs.edit', $program) }}" class="font-semibold text-navy hover:underline">Kelola</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($programs->hasPages())
                    <div class="border-t border-line px-5 py-4">{{ $programs->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</x-layouts.admin>
