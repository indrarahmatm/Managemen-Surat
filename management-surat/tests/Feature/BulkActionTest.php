<?php

namespace Tests\Feature;

use App\Models\Letter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BulkActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_status_for_selected_letters(): void
    {
        $admin = User::factory()->admin()->create();
        $first = Letter::factory()->keluar()->create(['status' => 'draft']);
        $second = Letter::factory()->keluar()->create(['status' => 'draft']);
        $untouched = Letter::factory()->keluar()->create(['status' => 'draft']);

        $this->actingAs($admin)
            ->from(route('letters.index', 'keluar'))
            ->post(route('letters.bulk', 'keluar'), [
                'ids' => [$first->id, $second->id],
                'action' => 'status',
                'status' => 'terkirim',
            ])
            ->assertRedirect(route('letters.index', 'keluar'))
            ->assertSessionHas('success');

        $this->assertSame('terkirim', $first->fresh()->status);
        $this->assertSame('terkirim', $second->fresh()->status);
        $this->assertSame('draft', $untouched->fresh()->status);

        $this->assertDatabaseHas('activity_logs', ['action' => 'bulk_status']);
    }

    public function test_admin_can_soft_delete_selected_letters_only(): void
    {
        $admin = User::factory()->admin()->create();
        $deleted = Letter::factory()->masuk()->create();
        $kept = Letter::factory()->masuk()->create();

        $this->actingAs($admin)
            ->from(route('letters.index', 'masuk'))
            ->post(route('letters.bulk', 'masuk'), [
                'ids' => [$deleted->id],
                'action' => 'delete',
            ])
            ->assertRedirect(route('letters.index', 'masuk'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('letters', ['id' => $deleted->id]);
        $this->assertDatabaseHas('letters', ['id' => $kept->id, 'deleted_at' => null]);

        $this->assertDatabaseHas('activity_logs', ['action' => 'bulk_delete']);
    }

    public function test_bulk_actions_require_update_or_delete_permission(): void
    {
        $viewer = User::factory()->viewer()->create();
        $letter = Letter::factory()->keluar()->create(['status' => 'draft']);

        $this->actingAs($viewer)->post(route('letters.bulk', 'keluar'), [
            'ids' => [$letter->id],
            'action' => 'status',
            'status' => 'terkirim',
        ])->assertForbidden();

        $this->actingAs($viewer)->post(route('letters.bulk', 'keluar'), [
            'ids' => [$letter->id],
            'action' => 'delete',
        ])->assertForbidden();

        $this->assertSame('draft', $letter->fresh()->status);
        $this->assertDatabaseHas('letters', ['id' => $letter->id, 'deleted_at' => null]);
    }

    public function test_bulk_action_ignores_letters_of_another_type(): void
    {
        $admin = User::factory()->admin()->create();
        $incoming = Letter::factory()->masuk()->create(['status' => 'baru']);

        $this->actingAs($admin)
            ->from(route('letters.index', 'keluar'))
            ->post(route('letters.bulk', 'keluar'), [
                'ids' => [$incoming->id],
                'action' => 'status',
                'status' => 'draft',
            ])
            ->assertRedirect(route('letters.index', 'keluar'))
            ->assertSessionHas('error');

        $this->assertSame('baru', $incoming->fresh()->status);
    }

    public function test_bulk_status_requires_a_valid_status(): void
    {
        $admin = User::factory()->admin()->create();
        $letter = Letter::factory()->keluar()->create(['status' => 'draft']);

        $this->actingAs($admin)
            ->from(route('letters.index', 'keluar'))
            ->post(route('letters.bulk', 'keluar'), [
                'ids' => [$letter->id],
                'action' => 'status',
                'status' => 'baru',
            ])
            ->assertSessionHasErrors('status');

        $this->assertSame('draft', $letter->fresh()->status);
    }
}
