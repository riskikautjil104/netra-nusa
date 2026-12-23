<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function index(): View
    {
        $this->authorize('viewAny', ContactMessage::class);

        return view('admin.contact-messages.index', [
            'messages' => ContactMessage::query()->with('handler')->latest()->paginate(25),
        ]);
    }

    public function markHandled(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $this->authorize('update', $contactMessage);

        $contactMessage->forceFill([
            'handled_at' => now(),
            'handled_by' => $request->user()->getKey(),
        ])->save();

        $this->auditLogger->log('contact_message.handled', $request->user(), $contactMessage);

        return redirect()
            ->route('admin.contact-messages.index')
            ->with('status', 'Pesan kontak ditandai telah ditangani.');
    }

    public function destroy(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $this->authorize('delete', $contactMessage);

        $contactMessage->delete();
        $this->auditLogger->log('contact_message.deleted', $request->user(), $contactMessage);

        return redirect()
            ->route('admin.contact-messages.index')
            ->with('status', 'Pesan kontak berhasil dihapus.');
    }
}
