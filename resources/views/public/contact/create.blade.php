@php
    $contactEmail = \App\Models\Setting::getValue('contact_email');
@endphp

<x-layouts.public title="Kontak dan Kolaborasi" description="Hubungi NETRA NUSA untuk pertanyaan, kerja sama, permintaan data, atau liputan media.">
    <section class="public-page-content mx-auto max-w-[1180px] px-4 py-10 sm:px-6">
        <div class="grid gap-10 md:grid-cols-12 items-start">
            <div data-scroll-reveal class="md:col-span-5 space-y-4">
                <p class="public-page-kicker">Pintu Kolaborasi</p>
                <h1 class="public-page-title">Kontak dan Kolaborasi</h1>
                <p class="text-base leading-relaxed text-ink">
                    Gunakan formulir di samping untuk pertanyaan umum, tawaran kerja sama, permintaan publikasi atau data, serta wawancara media.
                </p>

                @if ($contactEmail)
                    <div class="border-t border-line pt-4 text-sm">
                        <p class="font-semibold text-navy">Email Resmi</p>
                        <p class="text-muted">{{ $contactEmail }}</p>
                    </div>
                @endif

                <div class="border-t border-line pt-4 text-xs leading-relaxed text-muted">
                    <p>
                        Data yang Anda kirimkan hanya digunakan untuk menanggapi pesan Anda dan tidak ditampilkan secara publik.
                        Baca <a href="{{ route('privacy') }}" class="font-semibold text-teal hover:underline">Kebijakan Privasi</a> kami.
                    </p>
                </div>
            </div>

            <div data-scroll-reveal class="public-card public-form-panel md:col-span-7 p-6 sm:p-8">
                @if (session('status'))
                    <div class="mb-6 rounded-[4px] border border-sea bg-paper px-4 py-3 text-sm text-navy" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                    @csrf

                    {{-- Honeypot anti-spam --}}
                    <div class="sr-only" aria-hidden="true">
                        <label for="website_hp">Jangan isi kolom ini</label>
                        <input id="website_hp" name="website_hp" type="text" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-form-field name="name" label="Nama lengkap" required />
                        <x-form-field name="organization" label="Organisasi / Komunitas (opsional)" />
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-form-field name="email" label="Alamat email" type="email" required />
                        <div class="space-y-1.5">
                            <label for="topic" class="block text-sm font-semibold text-navy">
                                Topik pesan <span class="text-red-700" aria-hidden="true">*</span>
                            </label>
                            <select id="topic" name="topic" required class="block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink focus:border-teal focus:outline-none">
                                @foreach ($topics as $topic)
                                    <option value="{{ $topic }}" @selected(old('topic') === $topic)>{{ $topic }}</option>
                                @endforeach
                            </select>
                            @error('topic')
                                <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <x-form-field name="message" label="Isi pesan" type="textarea" rows="5" required hint="Minimal 10 karakter, maksimal 3000 karakter." />

                    <div class="space-y-1">
                        <label class="inline-flex items-start gap-2.5 text-sm text-ink">
                            <input type="checkbox" name="consent" value="1" required class="mt-1 h-4 w-4 rounded-[2px] border-line text-teal" @checked(old('consent'))>
                            <span>
                                Saya menyetujui pemrosesan data pribadi saya untuk keperluan tindak lanjut pesan ini sesuai
                                <a href="{{ route('privacy') }}" class="font-semibold text-teal hover:underline">Kebijakan Privasi</a>.
                            </span>
                        </label>
                        @error('consent')
                            <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <x-button type="submit">Kirim pesan</x-button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.public>
