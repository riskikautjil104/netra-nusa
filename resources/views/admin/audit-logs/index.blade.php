@php
    $tz = \App\Models\Setting::getValue('timezone', 'Asia/Jayapura');
@endphp

<x-layouts.admin title="Log Audit">
    <div class="space-y-6">
        <div class="border-b border-line pb-4">
            <p class="text-xs font-bold uppercase tracking-wider text-teal">Keamanan &amp; Kepatuhan</p>
            <h1 class="mt-1 text-2xl font-bold text-navy">Log Audit Sistem</h1>
            <p class="mt-1 text-sm text-muted">
                Catatan aktivitas penting sistem bersifat permanen (append-only) dan tidak dapat diubah atau dihapus.
            </p>
        </div>

        <div class="overflow-hidden rounded-[6px] border border-line bg-white">
            @if ($logs->isEmpty())
                <p class="px-5 py-6 text-sm text-muted">Belum ada catatan aktivitas.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                            <tr>
                                <th class="px-5 py-3">Waktu ({{ $tz }})</th>
                                <th class="px-5 py-3">Aksi</th>
                                <th class="px-5 py-3">Pengguna</th>
                                <th class="px-5 py-3">Alamat IP</th>
                                <th class="px-5 py-3">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($logs as $log)
                                <tr class="hover:bg-paper/60">
                                    <td class="whitespace-nowrap px-5 py-3 text-muted">
                                        {{ $log->created_at?->setTimezone($tz)->format('d M Y H:i:s') }}
                                    </td>
                                    <td class="px-5 py-3">
                                        <span class="rounded-[4px] border border-line bg-paper px-2 py-0.5 text-xs font-semibold text-navy">
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-ink">{{ $log->user?->email ?? 'Sistem / Tamu' }}</td>
                                    <td class="px-5 py-3 text-muted">{{ $log->ip_address ?? '-' }}</td>
                                    <td class="px-5 py-3 text-xs text-muted">
                                        @if (! empty($log->metadata))
                                            <code class="rounded-[4px] bg-paper px-1.5 py-0.5 text-[11px] text-ink">{{ json_encode($log->metadata, JSON_UNESCAPED_UNICODE) }}</code>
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
