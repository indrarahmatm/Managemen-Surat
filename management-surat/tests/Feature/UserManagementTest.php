<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_user_management(): void
    {
        $this->get(route('users.index'))->assertRedirect(route('login'));
    }

    public function test_non_admins_cannot_access_user_management(): void
    {
        foreach (['operator', 'viewer'] as $role) {
            $user = User::factory()->{$role}()->create();

            $this->actingAs($user)->get(route('users.index'))->assertForbidden();
            $this->actingAs($user)->get(route('users.create'))->assertForbidden();
            $this->actingAs($user)->post(route('users.store'), [])->assertForbidden();
        }
    }

    public function test_admin_can_create_a_user_with_role_and_hashed_password(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'name' => 'Budi Operator',
                'email' => 'budi@example.com',
                'role' => 'operator',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role' => 'operator',
        ]);

        $user = User::where('email', 'budi@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_create_user_validation_errors(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['email' => 'duplikat@example.com']);

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'name' => '',
                'email' => 'duplikat@example.com',
                'role' => 'super',
                'password' => 'rahasia123',
                'password_confirmation' => 'beda',
            ])
            ->assertSessionHasErrors(['name', 'email', 'role', 'password']);
    }

    public function test_admin_can_update_user_without_changing_password(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->viewer()->create(['password' => 'password']);

        $oldHash = $user->password;

        $this->actingAs($admin)
            ->put(route('users.update', $user), [
                'name' => 'Pimpinan Baru',
                'email' => $user->email,
                'role' => 'operator',
            ])
            ->assertRedirect(route('users.index'));

        $user->refresh();

        $this->assertSame('Pimpinan Baru', $user->name);
        $this->assertSame('operator', $user->role);
        $this->assertSame($oldHash, $user->password);
    }

    public function test_admin_cannot_demote_self(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put(route('users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => 'viewer',
            ])
            ->assertSessionHasErrors('role');

        $this->assertSame('admin', $admin->fresh()->role);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->delete(route('users.destroy', $admin))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_can_reset_user_password(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->viewer()->create(['password' => 'password']);

        $this->actingAs($admin)
            ->post(route('users.reset-password', $user), [
                'password' => 'baru12345',
                'password_confirmation' => 'baru12345',
            ])
            ->assertRedirect(route('users.edit', $user));

        $this->assertTrue(Hash::check('baru12345', $user->fresh()->password));
    }

    public function test_admin_can_delete_another_user(): void
    {
        $admin = User::factory()->admin()->create();
        $other = User::factory()->viewer()->create();

        $this->actingAs($admin)
            ->delete(route('users.destroy', $other))
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseMissing('users', ['id' => $other->id]);
    }
}
