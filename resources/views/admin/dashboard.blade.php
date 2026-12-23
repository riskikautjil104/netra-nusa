@php
    $tz = \App\Models\Setting::getValue('timezone', 'Asia/Jayapura');
@endphp

<x-layouts.admin title="Ringkasan CMS">
    <div class="space-y-8">
        {{-- Header & Aksi Cepat --}}
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-line pb-5">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-teal">Panel Pengelola Konten</p>
                <h1 class="mt-1 text-2xl font-bold text-navy sm:text-3xl">Ringkasan Pengelolaan</h1>
                <p class="mt-1 text-sm text-muted">
                    Masuk sebagai <strong class="text-navy">{{ $user->name }}</strong> ({{ $user->role->label() }}) &middot; Zona waktu {{ $tz }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 text-xs font-semibold">
                @can('create', \App\Models\Post::class)
                    <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center rounded-[4px] bg-teal px-3.5 py-2 text-white hover:bg-navy">
                        + Tulis Berita
                    </a>
                @endcan
                @can('create', \App\Models\MediaAsset::class)
                    <a href="{{ route('admin.media.create') }}" class="inline-flex items-center rounded-[4px] border border-line bg-white px-3.5 py-2 text-navy hover:border-navy">
                        + Unggah Media
                    </a>
                @endcan
                @can('create', \App\Models\Program::class)
                    <a href="{{ route('admin.programs.create') }}" class="inline-flex items-center rounded-[4px] border border-line bg-white px-3.5 py-2 text-navy hover:border-navy">
                        + Program
                    </a>
                @endcan
                @can('create', \App\Models\Infographic::class)
                    <a href="{{ route('admin.infographics.create') }}" class="inline-flex items-center rounded-[4px] border border-line bg-white px-3.5 py-2 text-navy hover:border-navy">
                        + Infografis
                    </a>
                @endcan
            </div>
        </div>

        {{-- Kartu Statistik Ringkas (berdasarkan hak akses) --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @if ($stats['posts_total'] !== null)
                <a href="{{ route('admin.posts.index') }}" class="block border border-line bg-white p-5 rounded-[4px] transition-colors hover:border-teal">
                    <div class="flex items-center justify-between text-muted">
                        <span class="text-xs font-semibold uppercase tracking-wide">Berita &amp; Artikel</span>
                        <x-admin-icon name="posts" />
                    </div>
                    <p class="mt-2 text-2xl font-bold text-navy">{{ $stats['posts_total'] }}</p>
                    <p class="mt-1 text-xs text-muted">
                        {{ $stats['posts_published'] }} terbit &middot; {{ $stats['posts_in_review'] }} tinjauan
                    </p>
                </a>
            @endif

            @if ($stats['programs_total'] !== null)
                <a href="{{ route('admin.programs.index') }}" class="block border border-line bg-white p-5 rounded-[4px] transition-colors hover:border-teal">
                    <div class="flex items-center justify-between text-muted">
                        <span class="text-xs font-semibold uppercase tracking-wide">Program Kerja</span>
                        <x-admin-icon name="programs" />
                    </div>
                    <p class="mt-2 text-2xl font-bold text-navy">{{ $stats['programs_total'] }}</p>
                    <p class="mt-1 text-xs text-muted">{{ $stats['programs_ongoing'] }} sedang berjalan</p>
                </a>
            @endif

            @if ($stats['infographics_total'] !== null)
                <a href="{{ route('admin.infographics.index') }}" class="block border border-line bg-white p-5 rounded-[4px] transition-colors hover:border-teal">
                    <div class="flex items-center justify-between text-muted">
                        <span class="text-xs font-semibold uppercase tracking-wide">Infografis</span>
                        <x-admin-icon name="infographics" />
                    </div>
                    <p class="mt-2 text-2xl font-bold text-navy">{{ $stats['infographics_total'] }}</p>
                    <p class="mt-1 text-xs text-muted">Visualisasi data bersumber</p>
                </a>
            @endif

            @if ($stats['publications_total'] !== null)
                <a href="{{ route('admin.publications.index') }}" class="block border border-line bg-white p-5 rounded-[4px] transition-colors hover:border-teal">
                    <div class="flex items-center justify-between text-muted">
                        <span class="text-xs font-semibold uppercase tracking-wide">Publikasi</span>
                        <x-admin-icon name="publications" />
                    </div>
                    <p class="mt-2 text-2xl font-bold text-navy">{{ $stats['publications_total'] }}</p>
                    <p class="mt-1 text-xs text-muted">{{ number_format($stats['publications_downloads']) }} kali diunduh</p>
                </a>
            @endif

            @if ($stats['media_total'] !== null)
                <a href="{{ route('admin.media.index') }}" class="block border border-line bg-white p-5 rounded-[4px] transition-colors hover:border-teal">
                    <div class="flex items-center justify-between text-muted">
                        <span class="text-xs font-semibold uppercase tracking-wide">Pustaka Media</span>
                        <x-admin-icon name="media" />
                    </div>
                    <p class="mt-2 text-2xl font-bold text-navy">{{ $stats['media_total'] }}</p>
                    <p class="mt-1 text-xs text-muted">Foto &amp; dokumen PDF terverifikasi</p>
                </a>
            @endif

            @if ($stats['partners_approved'] !== null)
                <a href="{{ route('admin.partners.index') }}" class="block border border-line bg-white p-5 rounded-[4px] transition-colors hover:border-teal">
                    <div class="flex items-center justify-between text-muted">
                        <span class="text-xs font-semibold uppercase tracking-wide">Mitra Disetujui</span>
                        <x-admin-icon name="partners" />
                    </div>
                    <p class="mt-2 text-2xl font-bold text-navy">{{ $stats['partners_approved'] }}</p>
                    <p class="mt-1 text-xs text-muted">Tampil di halaman publik</p>
                </a>
            @endif

            @if ($stats['contacts_unhandled'] !== null)
                <a href="{{ route('admin.contact-messages.index') }}" class="block border border-line bg-white p-5 rounded-[4px] transition-colors hover:border-teal">
                    <div class="flex items-center justify-between text-muted">
                        <span class="text-xs font-semibold uppercase tracking-wide">Pesan Belum Ditangani</span>
                        <x-admin-icon name="contact" />
                    </div>
                    <p class="mt-2 text-2xl font-bold {{ $stats['contacts_unhandled'] > 0 ? 'text-teal' : 'text-navy' }}">{{ $stats['contacts_unhandled'] }}</p>
                    <p class="mt-1 text-xs text-muted">Kotak masuk formulir kontak</p>
                </a>
            @endif

            @if ($activeUsersCount !== null)
                <div class="border border-line bg-white p-5 rounded-[4px]">
                    <div class="flex items-center justify-between text-muted">
                        <span class="text-xs font-semibold uppercase tracking-wide">Pengguna Aktif</span>
                        <x-admin-icon name="audit" />
                    </div>
                    <p class="mt-2 text-2xl font-bold text-navy">{{ $activeUsersCount }}</p>
                    <p class="mt-1 text-xs text-muted">Akun pengelola CMS</p>
                </div>
            @endif
        </div>

        {{-- Antrean Tinjauan, Tulisan Terbaru, & Pesan Kontak --}}
        @if ($pendingReviewPosts->isNotEmpty() || $recentPosts->isNotEmpty() || $unhandledMessages->isNotEmpty())
            <div class="grid gap-6 lg:grid-cols-12 items-start">
                @if ($pendingReviewPosts->isNotEmpty() || $recentPosts->isNotEmpty())
                    <div class="{{ $unhandledMessages->isNotEmpty() ? 'lg:col-span-7' : 'lg:col-span-12' }} space-y-6">
                        @if ($pendingReviewPosts->isNotEmpty())
                            <section class="border border-sea bg-white rounded-[4px]">
                                <div class="flex items-center justify-between border-b border-line bg-sand/50 px-5 py-3.5">
                                    <h2 class="text-sm font-bold text-navy">Menunggu Tinjauan Editor</h2>
                                    <a href="{{ route('admin.posts.index', ['status' => 'in_review']) }}" class="text-xs font-semibold text-teal hover:underline">
                                        Lihat semua &rarr;
                                    </a>
                                </div>
                                <ul class="divide-y divide-line text-sm">
                                    @foreach ($pendingReviewPosts as $post)
                                        <li class="flex items-center justify-between gap-4 px-5 py-3">
                                            <div class="min-w-0">
                                                <p class="font-semibold text-navy truncate">{{ $post->title }}</p>
                                                <p class="text-xs text-muted">Oleh {{ $post->author?->name }} &middot; {{ $post->type->label() }}</p>
                                            </div>
                                            <a href="{{ route('admin.posts.edit', $post) }}" class="shrink-0 rounded-[4px] bg-teal px-3 py-1.5 text-xs font-semibold text-white hover:bg-navy">
                                                Tinjau
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif

                        @if ($recentPosts->isNotEmpty())
                            <section class="border border-line bg-white rounded-[4px]">
                                <div class="flex items-center justify-between border-b border-line px-5 py-3.5">
                                    <h2 class="text-base font-bold text-navy">Tulisan Terbaru</h2>
                                    <a href="{{ route('admin.posts.index') }}" class="text-xs font-semibold text-teal hover:underline">
                                        Kelola berita &rarr;
                                    </a>
                                </div>
                                <ul class="divide-y divide-line text-sm">
                                    @foreach ($recentPosts as $post)
                                        <li class="flex items-center justify-between gap-4 px-5 py-3">
                                            <div class="min-w-0">
                                                <a href="{{ route('admin.posts.edit', $post) }}" class="font-semibold text-navy hover:text-teal hover:underline block truncate">
                                                    {{ $post->title }}
                                                </a>
                                                <p class="text-xs text-muted">
                                                    {{ $post->status->label() }} &middot; {{ $post->type->label() }} &middot; {{ $post->updated_at?->setTimezone($tz)->format('d M Y') }}
                                                </p>
                                            </div>
                                            <a href="{{ route('admin.posts.preview', $post) }}" target="_blank" rel="noopener" class="shrink-0 text-xs font-semibold text-muted hover:text-navy">
                                                Pratinjau
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif
                    </div>
                @endif

                @if ($unhandledMessages->isNotEmpty())
                    <section class="{{ ($pendingReviewPosts->isNotEmpty() || $recentPosts->isNotEmpty()) ? 'lg:col-span-5' : 'lg:col-span-12' }} border border-line bg-white rounded-[4px]">
                        <div class="flex items-center justify-between border-b border-line px-5 py-3.5">
                            <h2 class="text-base font-bold text-navy">Pesan Kontak Terbaru</h2>
                            <a href="{{ route('admin.contact-messages.index') }}" class="text-xs font-semibold text-teal hover:underline">
                                Buka kotak masuk &rarr;
                            </a>
                        </div>
                        <ul class="divide-y divide-line text-sm">
                            @foreach ($unhandledMessages as $msg)
                                <li class="px-5 py-3.5 space-y-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-navy">{{ $msg->name }}</p>
                                        <span class="rounded-[4px] bg-sand px-2 py-0.5 text-[11px] font-semibold text-navy">{{ $msg->topic }}</span>
                                    </div>
                                    <p class="text-xs text-muted">{{ \Illuminate\Support\Str::limit($msg->message, 90) }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>
        @endif

        {{-- Aktivitas Audit Terbaru --}}
        @can('viewAny', \App\Models\AuditLog::class)
            <section class="border border-line bg-white rounded-[4px]">
                <div class="flex items-center justify-between border-b border-line px-5 py-4">
                    <h2 class="text-base font-bold text-navy">Aktivitas Audit Terbaru</h2>
                    <a href="{{ route('admin.audit-logs.index') }}" class="text-sm font-semibold text-teal hover:underline">
                        Lihat semua &rarr;
                    </a>
                </div>

                @if ($recentLogs->isEmpty())
                    <p class="px-5 py-6 text-sm text-muted">Belum ada catatan aktivitas.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-line bg-paper text-xs font-semibold text-muted">
                                <tr>
                                    <th class="px-5 py-3">Waktu</th>
                                    <th class="px-5 py-3">Aksi</th>
                                    <th class="px-5 py-3">Pengguna</th>
                                    <th class="px-5 py-3">Alamat IP</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                @foreach ($recentLogs as $log)
                                    <tr>
                                        <td class="whitespace-nowrap px-5 py-3 text-muted">
                                            {{ $log->created_at?->setTimezone($tz)->format('d M Y H:i') }}
                                        </td>
                                        <td class="px-5 py-3 font-medium text-navy">{{ $log->action }}</td>
                                        <td class="px-5 py-3 text-ink">{{ $log->user?->email ?? 'Sistem / Tamu' }}</td>
                                        <td class="px-5 py-3 text-muted">{{ $log->ip_address ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endcan
    </div>
</x-layouts.admin>
