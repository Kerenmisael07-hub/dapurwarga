<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    public function test_admin_can_open_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_superadmin_can_open_superadmin_dashboard(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);

        $this->actingAs($superadmin)
            ->get(route('superadmin.dashboard'))
            ->assertOk();
    }

    public function test_seller_cannot_open_admin_dashboard(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);

        $this->actingAs($seller)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_cannot_open_superadmin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('superadmin.dashboard'))
            ->assertForbidden();
    }

    public function test_superadmin_cannot_delete_itself(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);

        $this->actingAs($superadmin)
            ->delete(route('superadmin.users.destroy', $superadmin))
            ->assertForbidden();
    }

    public function test_admin_cannot_edit_user_roles(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $seller = User::factory()->create(['role' => 'seller']);

        $this->actingAs($admin)
            ->get(route('admin.users.edit', $seller))
            ->assertForbidden();
    }

    public function test_admin_cannot_manage_admin_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $otherAdmin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle', $otherAdmin))
            ->assertForbidden();
    }

    public function test_superadmin_cannot_disable_itself(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);

        $this->actingAs($superadmin)
            ->patch(route('admin.users.toggle', $superadmin))
            ->assertForbidden();
    }

    public function test_superadmin_can_create_another_superadmin(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);

        $this->actingAs($superadmin)
            ->post(route('superadmin.users.store'), [
                'name' => 'Superadmin Baru',
                'email' => 'superadmin-baru@example.com',
                'role' => 'superadmin',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'superadmin-baru@example.com',
            'role' => 'superadmin',
        ]);
    }

    public function test_superadmin_cannot_disable_another_superadmin(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $otherSuperadmin = User::factory()->create(['role' => 'superadmin']);

        $this->actingAs($superadmin)
            ->patch(route('admin.users.toggle', $otherSuperadmin))
            ->assertForbidden();
    }

    public function test_seller_cannot_open_superadmin_dashboard(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);

        $this->actingAs($seller)
            ->get(route('superadmin.dashboard'))
            ->assertForbidden();
    }
}
