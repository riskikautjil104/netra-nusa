<?php

namespace Tests\Feature\Auth;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_guest_cannot_access_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/audit-logs')->assertRedirect('/login');
        $this->get('/admin/settings')->assertRedirect('/login');
    }

    public function test_public_registration_route_does_not_exist(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }

    public function test_active_user_can_login_and_session_is_regenerated(): void
    {
        $user = User::factory()->editor()->create([
            'email' => 'editor@netranusa.org',
            'password' => Hash::make('RahasiaLaut!2026'),
        ]);

        $this->startSession();
        $previousSessionId = session()->getId();

        $response = $this->post('/login', [
            'email' => 'editor@netranusa.org',
            'password' => 'RahasiaLaut!2026',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($previousSessionId, session()->getId());

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action' => 'auth.login.success',
        ]);
    }

    public function test_login_error_message_is_uniform_for_unknown_and_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'ada@netranusa.org',
            'password' => Hash::make('RahasiaLaut!2026'),
        ]);

        $wrongPasswordResponse = $this->from('/login')->post('/login', [
            'email' => 'ada@netranusa.org',
            'password' => 'SalahSekali!123',
        ]);
        $wrongPasswordResponse->assertRedirect('/login');
        $wrongPasswordResponse->assertSessionHasErrors([
            'email' => 'Email atau kata sandi tidak sesuai.',
        ]);

        $unknownEmailResponse = $this->from('/login')->post('/login', [
            'email' => 'tidakada@netranusa.org',
            'password' => 'SalahSekali!123',
        ]);
        $unknownEmailResponse->assertRedirect('/login');
        $unknownEmailResponse->assertSessionHasErrors([
            'email' => 'Email atau kata sandi tidak sesuai.',
        ]);

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        User::factory()->create([
            'email' => 'terbatas@netranusa.org',
            'password' => Hash::make('RahasiaLaut!2026'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->from('/login')->post('/login', [
                'email' => 'terbatas@netranusa.org',
                'password' => 'SalahTerus!123',
            ]);
        }

        $response = $this->from('/login')->post('/login', [
            'email' => 'terbatas@netranusa.org',
            'password' => 'RahasiaLaut!2026',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->assertTrue(
            AuditLog::query()->where('action', 'auth.login.rate_limited')->exists()
        );
    }

    public function test_inactive_user_cannot_login_and_is_logged_out_if_deactivated(): void
    {
        $inactive = User::factory()->inactive()->create([
            'email' => 'nonaktif@netranusa.org',
            'password' => Hash::make('RahasiaLaut!2026'),
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'nonaktif@netranusa.org',
            'password' => 'RahasiaLaut!2026',
        ])->assertRedirect('/login');
        $this->assertGuest();

        $active = User::factory()->editor()->create();
        $this->actingAs($active);
        $active->is_active = false;
        $active->save();

        $this->get('/admin')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_user_can_logout_and_audit_log_is_recorded(): void
    {
        $user = User::factory()->editor()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action' => 'auth.logout',
        ]);
    }
}
