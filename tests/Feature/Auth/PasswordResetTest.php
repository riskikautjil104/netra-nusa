<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_forgot_password_returns_uniform_status_message(): void
    {
        $this->post('/forgot-password', [
            'email' => 'siapa@netranusa.org',
        ])->assertSessionHas('status');
    }

    public function test_password_reset_enforces_minimum_twelve_characters(): void
    {
        $user = User::factory()->create([
            'email' => 'reset@netranusa.org',
        ]);
        $token = Password::createToken($user);

        $response = $this->from("/reset-password/{$token}")->post('/reset-password', [
            'token' => $token,
            'email' => 'reset@netranusa.org',
            'password' => 'Pendek123',
            'password_confirmation' => 'Pendek123',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_password_can_be_reset_with_valid_token_and_strong_password(): void
    {
        $user = User::factory()->create([
            'email' => 'reset@netranusa.org',
        ]);
        $token = Password::createToken($user);

        $response = $this->post('/reset-password', [
            'token' => $token,
            'email' => 'reset@netranusa.org',
            'password' => 'KataSandiBaru!2026',
            'password_confirmation' => 'KataSandiBaru!2026',
        ]);

        $response->assertRedirect('/login');
        $this->assertTrue(Hash::check('KataSandiBaru!2026', $user->fresh()->password));
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action' => 'auth.password_reset_completed',
        ]);
    }
}
