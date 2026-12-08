<?php

namespace Tests\Feature;

use App\Models\Letter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_view_only_user_can_read_but_cannot_manage_letters(): void
    {
        $user = User::factory()->create([
            'role' => 'viewer',
            'permissions' => ['letters.view'],
        ]);
        $letter = Letter::factory()->keluar()->create();

        $this->actingAs($user)->get(route('letters.index', 'keluar'))->assertOk();
        $this->actingAs($user)->get(route('letters.show', $letter))->assertOk();

        $this->actingAs($user)->get(route('letters.create', 'keluar'))->assertForbidden();
        $this->actingAs($user)->post(route('letters.store', 'keluar'), [])->assertForbidden();
        $this->actingAs($user)->get(route('letters.edit', $letter))->assertForbidden();
        $this->actingAs($user)->put(route('letters.update', $letter), [])->assertForbidden();
        $this->actingAs($user)->patch(route('letters.status', $letter), ['status' => 'selesai'])->assertForbidden();
        $this->actingAs($user)->delete(route('letters.destroy', $letter))->assertForbidden();
        $this->actingAs($user)->get(route('letters.trash'))->assertForbidden();
        $this->actingAs($user)->post(route('letters.import', 'keluar'), [])->assertForbidden();
    }

    public function test_create_permission_does_not_grant_update_or_import(): void
    {
        $user = User::factory()->create([
            'role' => 'operator',
            'permissions' => ['letters.view', 'letters.create'],
        ]);
        $letter = Letter::factory()->keluar()->create();

        $this->actingAs($user)->get(route('letters.create', 'keluar'))->assertOk();
        $this->actingAs($user)->get(route('letters.edit', $letter))->assertForbidden();
        $this->actingAs($user)->put(route('letters.update', $letter), [])->assertForbidden();
        $this->actingAs($user)->post(route('letters.import', 'keluar'), [])->assertForbidden();
    }

    public function test_update_permission_does_not_grant_create(): void
    {
        $user = User::factory()->create([
            'role' => 'operator',
            'permissions' => ['letters.view', 'letters.update'],
        ]);
        $letter = Letter::factory()->keluar()->create();

        $this->actingAs($user)->get(route('letters.edit', $letter))->assertOk();

        $this->actingAs($user)->patch(route('letters.status', $letter), [
            'status' => 'selesai',
        ])->assertRedirect();

        $this->actingAs($user)->get(route('letters.create', 'keluar'))->assertForbidden();
        $this->actingAs($user)->post(route('letters.store', 'keluar'), [])->assertForbidden();
    }

    public function test_attachment_permission_is_required_to_upload(): void
    {
        $user = User::factory()->create([
            'role' => 'operator',
            'permissions' => ['letters.view', 'letters.update'],
        ]);
        $letter = Letter::factory()->keluar()->create();

        $this->actingAs($user)->post(route('letters.attachments.store', $letter), [
            'lampiran' => [UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf')],
        ])->assertForbidden();

        $this->assertDatabaseCount('letter_attachments', 0);
    }

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post(route('login.store'), [
                'email' => 'user@example.com',
                'password' => 'salah',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post(route('login.store'), [
            'email' => 'user@example.com',
            'password' => 'salah',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk',
            session('errors')->first('email')
        );

        $this->assertGuest();
    }
}
