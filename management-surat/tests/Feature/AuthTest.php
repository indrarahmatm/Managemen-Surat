<?php

namespace Tests\Feature;

use App\Models\Letter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('letters.index', 'keluar'))->assertRedirect(route('login'));
        $this->get(route('letters.create', 'masuk'))->assertRedirect(route('login'));
    }

    public function test_login_page_can_be_rendered(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke akun Anda')
            ->assertSee('admin@surat.test');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->operator()->create([
            'email' => 'operator@example.com',
            'password' => 'password',
        ]);

        $this->post(route('login.store'), [
            'email' => 'operator@example.com',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get('/')->assertOk()->assertSee($user->name);
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        User::factory()->create(['email' => 'user@example.com']);

        $this->post(route('login.store'), [
            'email' => 'user@example.com',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $this->actingAs(User::factory()->operator()->create());

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_viewer_can_read_list_detail_and_export_but_cannot_modify_letters(): void
    {
        $viewer = User::factory()->viewer()->create();
        $letter = Letter::factory()->keluar()->create();

        $this->actingAs($viewer)
            ->get(route('letters.index', 'keluar'))
            ->assertOk()
            ->assertDontSee('Tambah Surat');

        $this->actingAs($viewer)
            ->get(route('letters.show', $letter))
            ->assertOk()
            ->assertDontSee('Ubah');

        $this->actingAs($viewer)
            ->get(route('letters.export.excel', 'keluar'))
            ->assertOk();

        $this->actingAs($viewer)->get(route('letters.create', 'keluar'))->assertForbidden();

        $this->actingAs($viewer)->post(route('letters.store', 'keluar'), [])->assertForbidden();

        $this->actingAs($viewer)->get(route('letters.edit', $letter))->assertForbidden();

        $this->actingAs($viewer)->delete(route('letters.destroy', $letter))->assertForbidden();
    }

    public function test_operator_can_create_and_edit_but_not_delete(): void
    {
        $operator = User::factory()->operator()->create();
        $letter = Letter::factory()->keluar()->create();

        $this->actingAs($operator)->get(route('letters.create', 'keluar'))->assertOk();

        $this->actingAs($operator)->post(route('letters.store', 'keluar'), [
            'nomor_surat' => '500/HRD/PSP/SMI/XII/2026',
            'tanggal' => '2026-12-07',
            'perihal' => 'Undangan Rapat',
            'tujuan' => 'Kepala Site',
            'status' => 'draft',
        ])->assertRedirect(route('letters.index', 'keluar'));

        $this->assertDatabaseHas('letters', ['nomor_surat' => '500/HRD/PSP/SMI/XII/2026']);

        $this->actingAs($operator)->get(route('letters.edit', $letter))->assertOk();

        $this->actingAs($operator)->delete(route('letters.destroy', $letter))->assertForbidden();
        $this->assertDatabaseHas('letters', ['id' => $letter->id]);
    }

    public function test_admin_can_delete_letters(): void
    {
        $admin = User::factory()->admin()->create();
        $letter = Letter::factory()->masuk()->create();

        $this->actingAs($admin)
            ->delete(route('letters.destroy', $letter))
            ->assertRedirect(route('letters.index', 'masuk'));

        $this->assertSoftDeleted('letters', ['id' => $letter->id]);
    }
}
