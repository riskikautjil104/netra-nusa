<x-layouts.admin title="Log Audit">
    <div class="space-y-6">
        <div class="border-b border-line pb-4">
            <h1 class="text-2xl font-bold text-navy">Log Audit Sistem</h1>
            <p class="mt-1 text-sm text-muted">
                Catatan aktivitas penting sistem bersifat permanen dan tidak dapat diubah atau dihapus.
            </p>
        </div>

        <div class="border border-line bg-white rounded-[4px]">
            @if ($logs->isEmpty())
                <p class="px-5 py-6 text-sm text-muted">Belum ada catatan aktivitas.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                            <tr>
                                <th class="px-5 py-3">Waktu ({{ \App\Models\Setting::getValue('timezone', 'Asia/Jayapura') }})</th>
                                <th class="px-5 py-3">Aksi</th>
                                <th class="px-5 py-3">Pengguna</th>
                                <th class="px-5 py-3">Alamat IP</th>
                                <th class="px-5 py-3">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($logs as $log)
                                <tr>
                                    <td class="whitespace-nowrap px-5 py-3 text-muted">
                                        {{ $log->created_at?->setTimezone(\App\Models\Setting::getValue('timezone', 'Asia/Jayapura'))->format('d M Y H:i:s') }}
                                    </td>
                                    <td class="px-5 py-3 font-medium text-navy">{{ $log->action }}</td>
                                    <td class="px-5 py-3 text-ink">{{ $log->user?->email ?? 'Sistem / Tamu' }}</td>
                                    <td class="px-5 py-3 text-muted">{{ $log->ip_address ?? '-' }}</td>
                                    <td class="px-5 py-3 text-xs text-muted">
                                        @if (! empty($log->metadata))
                                            {{ json_encode($log->metadata, JSON_UNESCAPED_UNICODE) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($logs->hasPages())
                    <div class="border-t border-line px-5 py-4">
                        {{ $logs->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-layouts.admin>
