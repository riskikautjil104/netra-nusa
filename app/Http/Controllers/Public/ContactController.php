<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreContactMessageRequest;
use App\Models\ContactMessage;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ContactController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    private const DECAY_SECONDS = 600;

    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function create(): View
    {
        return view('public.contact.create', [
            'topics' => ContactMessage::TOPICS,
        ]);
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $throttleKey = 'contact:'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'message' => "Terlalu banyak pesan dikirim dari alamat ini. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

        $data = $request->validated();

        $contactMessage = ContactMessage::query()->create([
            'name' => $data['name'],
            'organization' => $data['organization'] ?? null,
            'email' => $data['email'],
            'topic' => $data['topic'],
            'message' => $data['message'],
            'consent_at' => now(),
            'ip_address' => $request->ip(),
        ]);

        // SECURITY.md: Jangan catat isi pesan kontak atau email pribadi di audit log.
        $this->auditLogger->log('contact.submitted', null, $contactMessage, [
            'topic' => $contactMessage->topic,
        ], $request);

        return redirect()
            ->route('contact.create')
            ->with('status', 'Pesan Anda telah diterima. Tim kami akan meninjau dan menindaklanjuti sesuai jam kerja.');
    }

    public function privacy(): View
    {
        return view('public.privacy');
    }
}
