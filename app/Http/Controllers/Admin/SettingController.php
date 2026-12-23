<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Models\Setting;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function edit(): View
    {
        $this->authorize('viewAny', Setting::class);

        return view('admin.settings.edit', [
            'settings' => [
                'site_name' => Setting::getValue('site_name'),
                'site_long_name' => Setting::getValue('site_long_name'),
                'timezone' => Setting::getValue('timezone'),
                'contact_email' => Setting::getValue('contact_email'),
            ],
        ]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $this->authorize('update', Setting::class);

        $validated = $request->validated();

        foreach ($validated as $key => $value) {
            Setting::setValue($key, $value, 'general');
        }

        $this->auditLogger->log('settings.updated', $request->user(), null, [
            'keys' => array_keys($validated),
        ], $request);

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Pengaturan situs berhasil diperbarui.');
    }
}
