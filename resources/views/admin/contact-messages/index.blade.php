@php
    $tz = \App\Models\Setting::getValue('timezone', 'Asia/Jayapura');
@endphp

<x-layouts.admin title="Pesan Kontak">
    <div class="space-y-6">
        <div class="border-b border-line pb-4">
            <p class="text-xs font-bold uppercase tracking-wider text-teal">Kotak Masuk</p>
            <h1 class="mt-1 text-2xl font-bold text-navy">Pesan Kontak &amp; Kolaborasi</h1>
            <p class="mt-1 text-sm text-muted">
                Data pesan bersifat pribadi dan tidak ditampilkan ke publik. Kelola sesuai kebijakan retensi data lembaga.
            </p>
        </div>

        <div class="overflow-hidden rounded-[6px] border border-line bg-white">
            @if ($messages->isEmpty())
                <p class="px-5 py-6 text-sm text-muted">Belum ada pesan masuk.</p>
            @else
                <div class="divide-y divide-line">
                    @foreach ($messages as $item)
                        <article class="p-5 space-y-3 hover:bg-paper/40">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div class="space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="font-semibold text-navy">{{ $item->name }}</p>
                                        @if ($item->organization)
                                            <span class="text-xs text-muted">({{ $item->organization }})</span>
                                        @endif
                                        <span class="rounded-[4px] bg-sand px-2 py-0.5 text-[11px] font-semibold text-navy">{{ $item->topic }}</span>
                                    </div>
                                    <p class="text-xs text-muted">
                                        {{ $item->email }} &middot; {{ $item->created_at?->setTimezone($tz)->format('d M Y H:i') }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-3">
                                    @if ($item->handled_at)
                                        <span class="rounded-[4px] border border-sea/40 bg-sand/50 px-2.5 py-1 text-xs font-semibold text-navy">
                                            Ditangani ({{ $item->handler?->name ?? 'Admin' }})
                                        </span>
                                    @else
                                        <form method="POST" action="{{ route('admin.contact-messages.handle', $item) }}">
                                            @csrf
                                            <x-button type="submit" variant="secondary" class="px-3 py-1 text-xs">Tandai Ditangani</x-button>
                                        </form>
                                    @endif

                                    @can('delete', $item)
                                        <form method="POST" action="{{ route('admin.contact-messages.destroy', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Hapus</button>
                                        </form>
                                    @endcan
                                </div>
                            </div>

                            <p class="rounded-[4px] border border-line bg-paper/60 p-3.5 text-sm leading-relaxed text-ink whitespace-pre-line">{{ $item->message }}</p>
                        </article>
                    @endforeach
                </div>

                @if ($messages->hasPages())
                    <div class="border-t border-line px-5 py-4">{{ $messages->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</x-layouts.admin>
