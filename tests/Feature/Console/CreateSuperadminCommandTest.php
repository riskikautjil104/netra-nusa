<?php

namespace Tests\Feature\Console;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateSuperadminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_superadmin_command_creates_superadmin_user(): void
    {
        $this->artisan('netra:create-superadmin')
            ->expectsQuestion('Nama lengkap Superadmin', 'Pengelola Utama')
            ->expectsQuestion('Alamat email', 'superadmin@netranusa.org')
            ->expectsQuestion('Kata sandi (minimal 12 karakter, huruf besar/kecil & angka)', 'KunciUtama!2026')
            ->expectsQuestion('Konfirmasi kata sandi', 'KunciUtama!2026')
            ->assertExitCode(0);

        $user = User::query()->where('email', 'superadmin@netranusa.org')->first();
        $this->assertNotNull($user);
        $this->assertSame(UserRole::Superadmin, $user->role);
        $this->assertTrue($user->is_active);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action' => 'user.superadmin_created_cli',
        ]);
    }
}
