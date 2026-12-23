<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

class AuthorizationAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_security_headers_are_attached_to_responses(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->assertHeader('Content-Security-Policy-Report-Only');
    }

    public function test_writer_cannot_access_audit_logs_or_settings(): void
    {
        $writer = User::factory()->withRole(UserRole::Writer)->create();

        $this->actingAs($writer)->get('/admin')->assertOk();
        $this->actingAs($writer)->get('/admin/audit-logs')->assertForbidden();
        $this->actingAs($writer)->get('/admin/settings')->assertForbidden();
        $this->actingAs($writer)->put('/admin/settings', [
            'site_name' => 'Diubah',
            'site_long_name' => 'Diubah',
            'timezone' => 'Asia/Jayapura',
        ])->assertForbidden();
    }

    public function test_superadmin_can_view_audit_logs_and_update_settings(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $this->actingAs($superadmin)->get('/admin/audit-logs')->assertOk();

        $this->actingAs($superadmin)->put('/admin/settings', [
            'site_name' => 'NETRA NUSA',
            'site_long_name' => 'Network Ekologi Lautra Nusa',
            'timezone' => 'Asia/Jayapura',
            'contact_email' => 'sekretariat@netranusa.org',
        ])->assertRedirect('/admin/settings');

        $this->assertDatabaseHas('settings', [
            'key' => 'contact_email',
            'value' => 'sekretariat@netranusa.org',
        ]);
    }

    public function test_audit_log_is_append_only(): void
    {
        $log = AuditLog::query()->create([
            'action' => 'test.event',
            'created_at' => now(),
        ]);

        $this->expectException(LogicException::class);
        $log->update(['action' => 'tampered']);
    }

    public function test_sensitive_user_columns_are_not_mass_assignable(): void
    {
        $user = new User([
            'name' => 'Penulis',
            'email' => 'penulis@netranusa.org',
            'password' => 'RahasiaLaut!2026',
            'role' => UserRole::Superadmin,
            'is_active' => false,
            'two_factor_secret' => 'fake-secret',
        ]);

        $this->assertNull($user->role);
        $this->assertNull($user->is_active);
        $this->assertNull($user->two_factor_secret);
    }
}
