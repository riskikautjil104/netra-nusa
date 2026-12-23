<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateSuperadminCommand extends Command
{
    protected $signature = 'netra:create-superadmin';

    protected $description = 'Buat akun Superadmin secara interaktif tanpa password default';

    public function handle(AuditLogger $auditLogger): int
    {
        $name = $this->ask('Nama lengkap Superadmin');
        $email = $this->ask('Alamat email');
        $password = $this->secret('Kata sandi (minimal 12 karakter, huruf besar/kecil & angka)');
        $passwordConfirmation = $this->secret('Konfirmasi kata sandi');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = new User([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make((string) $password),
        ]);
        $user->role = UserRole::Superadmin;
        $user->is_active = true;
        $user->email_verified_at = now();
        $user->save();

        $auditLogger->log('user.superadmin_created_cli', $user, $user, [
            'email' => $user->email,
        ]);

        $this->info("Akun Superadmin berhasil dibuat untuk {$user->email}.");

        return self::SUCCESS;
    }
}
