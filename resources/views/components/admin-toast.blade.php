@php
    $successMessage = session('status') ?? session('success');
    $errorMessage = session('error');
    $validationErrors = $errors->any() ? $errors->all() : [];

    $hasModal = (bool) ($successMessage || $errorMessage || ! empty($validationErrors));
    $isError = (bool) ($errorMessage || ! empty($validationErrors));
@endphp

@if ($hasModal)
    <div
        data-admin-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="admin-modal-title"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
    >
        {{-- Backdrop --}}
        <div data-modal-backdrop class="modal-backdrop-enter fixed inset-0 bg-navy/45 backdrop-blur-[2px]"></div>

        {{-- Modal Card --}}
        <div data-modal-card class="modal-card-enter relative z-10 w-full max-w-md rounded-[6px] border border-line bg-white p-6 shadow-2xl">
            <button
                type="button"
                data-modal-close
                aria-label="Tutup jendela"
                class="absolute right-4 top-4 rounded-[4px] p-1.5 text-muted hover:bg-paper hover:text-navy"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>

            <div class="flex flex-col items-center text-center">
                @if (! $isError)
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-sand text-teal" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                    </span>
                    <h2 id="admin-modal-title" class="mt-4 text-lg font-bold text-navy">Berhasil</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink">{{ $successMessage }}</p>
                @elseif ($errorMessage)
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-700" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="15" y1="9" x2="9" y2="15" />
                            <line x1="9" y1="9" x2="15" y2="15" />
                        </svg>
                    </span>
                    <h2 id="admin-modal-title" class="mt-4 text-lg font-bold text-red-800">Gagal</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink">{{ $errorMessage }}</p>
                @else
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-700" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                            <line x1="12" y1="9" x2="12" y2="13" />
                            <line x1="12" y1="17" x2="12.01" y2="17" />
                        </svg>
                    </span>
                    <h2 id="admin-modal-title" class="mt-4 text-lg font-bold text-red-800">Terjadi Kesalahan</h2>
                    <ul class="mt-3 w-full rounded-[4px] border border-red-200 bg-red-50/60 p-3 text-left text-xs leading-relaxed text-red-900 space-y-1 list-disc pl-6">
                        @foreach (array_slice($validationErrors, 0, 4) as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                        @if (count($validationErrors) > 4)
                            <li>Dan {{ count($validationErrors) - 4 }} kesalahan lainnya.</li>
                        @endif
                    </ul>
                @endif

                <button
                    type="button"
                    data-modal-close
                    autofocus
                    class="btn-hover mt-6 w-full rounded-[4px] px-4 py-2.5 text-sm font-semibold text-white {{ $isError ? 'bg-red-700 hover:bg-red-800' : 'bg-teal hover:bg-navy' }}"
                >
                    Mengerti
                </button>
            </div>
        </div>
    </div>
@endif
