<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(ForgotPasswordRequest $request): RedirectResponse
    {
        Password::sendResetLink($request->only('email'));

        $this->auditLogger->log('auth.password_reset_requested', null, null, [
            'email' => $request->validated('email'),
        ], $request);

        // Pesan seragam agar tidak membocorkan apakah email terdaftar.
        return back()->with('status', 'Jika email terdaftar, tautan pengaturan ulang kata sandi telah dikirim.');
    }
}
