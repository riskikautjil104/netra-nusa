<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_superadmin_can_access_user_management(): void
    {
        $instAdmin = User::factory()->institutionAdmin()->create();
        $editor = User::factory()->editor()->create();
        $superadmin = User::factory()->superadmin()->create();

        $this->actingAs($instAdmin)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($instAdmin)->post('/admin/users', [
            'name' => 'Ilegal',
            'email' => 'ilegal@netranusa.org',
            'role' => UserRole::Writer->value,
            'password' => 'RahasiaLaut!2026',
            'password_confirmation' => 'RahasiaLaut!2026',
        ])->assertForbidden();

        $this->actingAs($superadmin)->get('/admin/users')->assertOk();
    }

    public function test_superadmin_can_create_and_update_user_and_audit_log_is_recorded(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $this->actingAs($superadmin)->post('/admin/users', [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@netranusa.org',
            'role' => UserRole::Editor->value,
            'password' => 'KunciEditor!2026',
            'password_confirmation' => 'KunciEditor!2026',
            'is_active' => '1',
        ])->assertRedirect();

        $created = User::query()->where('email', 'editor.baru@netranusa.org')->firstOrFail();
        $this->assertSame(UserRole::Editor, $created->role);
        $this->assertTrue($created->is_active);
        $this->assertTrue(Hash::check('KunciEditor!2026', $created->password));

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $superadmin->id,
            'action' => 'user.created',
            'auditable_id' => $created->id,
        ]);

        // Update role & nonaktifkan
        $this->actingAs($superadmin)->put(route('admin.users.update', $created), [
            'name' => 'Editor Nonaktif',
            'email' => 'editor.baru@netranusa.org',
            'role' => UserRole::Writer->value,
            'is_active' => '0',
        ])->assertRedirect(route('admin.users.edit', $created));

        $created->refresh();
        $this->assertSame(UserRole::Writer, $created->role);
        $this->assertFalse($created->is_active);
    }

    public function test_superadmin_cannot_deactivate_own_account(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $this->actingAs($superadmin)->put(route('admin.users.update', $superadmin), [
            'name' => $superadmin->name,
            'email' => $superadmin->email,
            'role' => UserRole::Superadmin->value,
            'is_active' => '0',
        ])->assertSessionHas('error');

        $this->assertTrue($superadmin->fresh()->is_active);
    }
}
