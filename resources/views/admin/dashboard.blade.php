@php
    $tz = \App\Models\Setting::getValue('timezone', 'Asia/Jayapura');
    $siteName = \App\Models\Setting::getValue('site_name', 'NETRA NUSA');
@endphp

<x-layouts.admin title="Ringkasan CMS">
    <div class="space-y-8">
        {{-- Banner Header & Aksi Cepat --}}
        <section class="rounded-[6px] border border-navy/20 bg-navy p-6 sm:p-8 text-white">
            <div class="flex flex-wrap items-start justify-between gap-6">
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2 rounded-[4px] bg-white/10 px-2.5 py-1 text-xs font-semibold text-sand">
                        <span>{{ $siteName }} CMS</span>
                        <span>&middot;</span>
                        <span>{{ $user->role->label() }}</span>
                    </div>
                    <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Selamat datang, {{ $user->name }}
                    </h1>
                    <p class="text-sm text-white/80">
                        {{ now()->setTimezone($tz)->format('d M Y, H:i') }} ({{ $tz }})
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 text-xs font-semibold">
                    @can('create', \App\Models\Post::class)
                        <a href="{{ route('admin.posts.create') }}" class="btn-hover inline-flex items-center gap-1.5 rounded-[4px] bg-teal px-3.5 py-2.5 text-white hover:bg-white hover:text-navy">
                            <span>+ Tulis Berita</span>
                        </a>
                    @endcan
                    @can('create', \App\Models\MediaAsset::class)
                        <a href="{{ route('admin.media.create') }}" class="btn-hover inline-flex items-center gap-1.5 rounded-[4px] border border-white/25 bg-white/10 px-3.5 py-2.5 text-white hover:bg-white hover:text-navy">
                            <span>+ Unggah Media</span>
                        </a>
                    @endcan
                    @can('create', \App\Models\Program::class)
                        <a href="{{ route('admin.programs.create') }}" class="btn-hover inline-flex items-center gap-1.5 rounded-[4px] border border-white/25 bg-white/10 px-3.5 py-2.5 text-white hover:bg-white hover:text-navy">
                            <span>+ Program</span>
                        </a>
                    @endcan
                    @can('create', \App\Models\Infographic::class)
                        <a href="{{ route('admin.infographics.create') }}" class="btn-hover inline-flex items-center gap-1.5 rounded-[4px] border border-white/25 bg-white/10 px-3.5 py-2.5 text-white hover:bg-white hover:text-navy">
                            <span>+ Infografis</span>
                        </a>
                    @endcan
                </div>
            </div>
        </section>

        {{-- Kartu Statistik Ringkas (berdasarkan hak akses) --}}
        <section aria-label="Statistik modul" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @if ($stats['posts_total'] !== null)
                <a href="{{ route('admin.posts.index') }}" class="card-hover block rounded-[6px] border border-line bg-white p-5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-xs font-bold uppercase tracking-wide text-muted">Berita &amp; Artikel</span>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-sand text-navy">
                            <x-admin-icon name="posts" />
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-navy">{{ $stats['posts_total'] }}</p>
                    <p class="mt-1.5 text-xs text-muted">
                        {{ $stats['posts_published'] }} terbit &middot; {{ $stats['posts_in_review'] }} tinjauan &middot; {{ number_format($stats['posts_views']) }} dilihat
                    </p>
                </a>
            @endif

            @if ($stats['programs_total'] !== null)
                <a href="{{ route('admin.programs.index') }}" class="card-hover block rounded-[6px] border border-line bg-white p-5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-xs font-bold uppercase tracking-wide text-muted">Program Kerja</span>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-sand text-navy">
                            <x-admin-icon name="programs" />
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-navy">{{ $stats['programs_total'] }}</p>
                    <p class="mt-1.5 text-xs text-muted">{{ $stats['programs_ongoing'] }} sedang berjalan</p>
                </a>
            @endif

            @if ($stats['infographics_total'] !== null)
                <a href="{{ route('admin.infographics.index') }}" class="card-hover block rounded-[6px] border border-line bg-white p-5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-xs font-bold uppercase tracking-wide text-muted">Infografis</span>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-sand text-navy">
                            <x-admin-icon name="infographics" />
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-navy">{{ $stats['infographics_total'] }}</p>
                    <p class="mt-1.5 text-xs text-muted">Visualisasi data bersumber</p>
                </a>
            @endif

            @if ($stats['publications_total'] !== null)
                <a href="{{ route('admin.publications.index') }}" class="card-hover block rounded-[6px] border border-line bg-white p-5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-xs font-bold uppercase tracking-wide text-muted">Publikasi</span>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-sand text-navy">
                            <x-admin-icon name="publications" />
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-navy">{{ $stats['publications_total'] }}</p>
                    <p class="mt-1.5 text-xs text-muted">{{ number_format($stats['publications_downloads']) }} kali diunduh</p>
                </a>
            @endif

            @if ($stats['media_total'] !== null)
                <a href="{{ route('admin.media.index') }}" class="card-hover block rounded-[6px] border border-line bg-white p-5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-xs font-bold uppercase tracking-wide text-muted">Pustaka Media</span>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-sand text-navy">
                            <x-admin-icon name="media" />
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-navy">{{ $stats['media_total'] }}</p>
                    <p class="mt-1.5 text-xs text-muted">Foto &amp; dokumen PDF terverifikasi</p>
                </a>
            @endif

            @if ($stats['partners_approved'] !== null)
                <a href="{{ route('admin.partners.index') }}" class="card-hover block rounded-[6px] border border-line bg-white p-5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-xs font-bold uppercase tracking-wide text-muted">Mitra Disetujui</span>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-sand text-navy">
                            <x-admin-icon name="partners" />
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-navy">{{ $stats['partners_approved'] }}</p>
                    <p class="mt-1.5 text-xs text-muted">Tampil di halaman publik</p>
                </a>
            @endif

            @if ($stats['contacts_unhandled'] !== null)
                <a href="{{ route('admin.contact-messages.index') }}" class="card-hover block rounded-[6px] border border-line bg-white p-5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-xs font-bold uppercase tracking-wide text-muted">Pesan Masuk</span>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-sand text-navy">
                            <x-admin-icon name="contact" />
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold {{ $stats['contacts_unhandled'] > 0 ? 'text-teal' : 'text-navy' }}">
                        {{ $stats['contacts_unhandled'] }}
                    </p>
                    <p class="mt-1.5 text-xs text-muted">Belum ditangani</p>
                </a>
            @endif

            @if ($stats['faqs_published'] !== null)
                <a href="{{ route('admin.faqs.index') }}" class="card-hover block rounded-[6px] border border-line bg-white p-5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-xs font-bold uppercase tracking-wide text-muted">FAQ Publik</span>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-sand text-navy">
                            <x-admin-icon name="faq" />
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-navy">{{ $stats['faqs_published'] }}</p>
                    <p class="mt-1.5 text-xs text-muted">Pertanyaan terbit di /faq</p>
                </a>
            @endif

            @if ($activeUsersCount !== null)
                <a href="{{ route('admin.users.index') }}" class="card-hover block rounded-[6px] border border-line bg-white p-5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-xs font-bold uppercase tracking-wide text-muted">Pengguna Aktif</span>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-[4px] bg-sand text-navy">
                            <x-admin-icon name="partners" />
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-navy">{{ $activeUsersCount }}</p>
                    <p class="mt-1.5 text-xs text-muted">Kelola akun &amp; peran CMS</p>
                </a>
            @endif
        </section>

        {{-- Antrean Tinjauan, Tulisan Terbaru, & Pesan Kontak --}}
        @if ($pendingReviewPosts->isNotEmpty() || $recentPosts->isNotEmpty() || $unhandledMessages->isNotEmpty())
            <div class="grid gap-6 lg:grid-cols-12 items-start">
                @if ($pendingReviewPosts->isNotEmpty() || $recentPosts->isNotEmpty())
                    <div class="{{ $unhandledMessages->isNotEmpty() ? 'lg:col-span-7' : 'lg:col-span-12' }} space-y-6">
                        @if ($pendingReviewPosts->isNotEmpty())
                            <section class="overflow-hidden rounded-[6px] border border-sea bg-white">
                                <div class="flex items-center justify-between border-b border-line bg-sand/60 px-5 py-3.5">
                                    <h2 class="text-sm font-bold text-navy">Menunggu Tinjauan Editor</h2>
                                    <a href="{{ route('admin.posts.index', ['status' => 'in_review']) }}" class="text-xs font-semibold text-teal hover:underline">
                                        Lihat semua &rarr;
                                    </a>
                                </div>
                                <ul class="divide-y divide-line text-sm">
                                    @foreach ($pendingReviewPosts as $post)
                                        <li class="flex items-center justify-between gap-4 px-5 py-3.5 hover:bg-paper/60">
                                            <div class="min-w-0">
                                                <p class="font-semibold text-navy truncate">{{ $post->title }}</p>
                                                <p class="text-xs text-muted">Oleh {{ $post->author?->name }} &middot; {{ $post->type->label() }}</p>
                                            </div>
                                            <a href="{{ route('admin.posts.edit', $post) }}" class="btn-hover shrink-0 rounded-[4px] bg-teal px-3 py-1.5 text-xs font-semibold text-white hover:bg-navy">
                                                Tinjau
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif

                        @if ($recentPosts->isNotEmpty())
                            <section class="overflow-hidden rounded-[6px] border border-line bg-white">
                                <div class="flex items-center justify-between border-b border-line px-5 py-3.5">
                                    <h2 class="text-base font-bold text-navy">Tulisan Terbaru</h2>
                                    <a href="{{ route('admin.posts.index') }}" class="text-xs font-semibold text-teal hover:underline">
                                        Kelola berita &rarr;
                                    </a>
                                </div>
                                <ul class="divide-y divide-line text-sm">
                                    @foreach ($recentPosts as $post)
                                        <li class="flex items-center justify-between gap-4 px-5 py-3.5 hover:bg-paper/60">
                                            <div class="min-w-0 space-y-1">
                                                <a href="{{ route('admin.posts.edit', $post) }}" class="block truncate font-semibold text-navy hover:text-teal hover:underline">
                                                    {{ $post->title }}
                                                </a>
                                                <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                                                    <span class="rounded-[4px] bg-sand px-2 py-0.5 text-[11px] font-semibold text-navy">{{ $post->status->label() }}</span>
                                                    <span>{{ $post->type->label() }}</span>
                                                    <span>&middot;</span>
                                                    <span>{{ $post->updated_at?->setTimezone($tz)->format('d M Y') }}</span>
                                                </div>
                                            </div>
                                            <a href="{{ route('admin.posts.preview', $post) }}" target="_blank" rel="noopener" class="shrink-0 rounded-[4px] border border-line bg-paper px-2.5 py-1 text-xs font-semibold text-navy hover:border-navy">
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
                    <section class="{{ ($pendingReviewPosts->isNotEmpty() || $recentPosts->isNotEmpty()) ? 'lg:col-span-5' : 'lg:col-span-12' }} overflow-hidden rounded-[6px] border border-line bg-white">
                        <div class="flex items-center justify-between border-b border-line px-5 py-3.5">
                            <h2 class="text-base font-bold text-navy">Pesan Kontak Terbaru</h2>
                            <a href="{{ route('admin.contact-messages.index') }}" class="text-xs font-semibold text-teal hover:underline">
                                Buka kotak masuk &rarr;
                            </a>
                        </div>
                        <ul class="divide-y divide-line text-sm">
                            @foreach ($unhandledMessages as $msg)
                                <li class="px-5 py-3.5 space-y-1.5 hover:bg-paper/60">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-navy">{{ $msg->name }}</p>
                                        <span class="rounded-[4px] bg-sand px-2 py-0.5 text-[11px] font-semibold text-navy">{{ $msg->topic }}</span>
                                    </div>
                                    <p class="text-xs leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit($msg->message, 90) }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>
        @endif

        {{-- Aktivitas Audit Terbaru --}}
        @can('viewAny', \App\Models\AuditLog::class)
            <section class="overflow-hidden rounded-[6px] border border-line bg-white">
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
                                    <tr class="hover:bg-paper/60">
                                        <td class="whitespace-nowrap px-5 py-3 text-muted">
                                            {{ $log->created_at?->setTimezone($tz)->format('d M Y H:i') }}
                                        </td>
                                        <td class="px-5 py-3">
                                            <span class="rounded-[4px] bg-paper px-2 py-0.5 text-xs font-semibold text-navy border border-line">
                                                {{ $log->action }}
                                            </span>
                                        </td>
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
