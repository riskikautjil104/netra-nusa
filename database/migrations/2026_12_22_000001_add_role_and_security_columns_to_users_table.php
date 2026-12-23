<?php

use App\Enums\UserRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 40)->default(UserRole::Writer->value)->after('password')->index();
            $table->boolean('is_active')->default(true)->after('role')->index();
            $table->text('two_factor_secret')->nullable()->after('is_active');
            $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_secret');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'is_active',
                'two_factor_secret',
                'two_factor_confirmed_at',
            ]);
        });
    }
};
