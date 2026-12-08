<?php

namespace Tests\Feature;

use App\Models\Letter;
use App\Models\LetterDisposition;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DispositionTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorized_user_can_add_disposition_to_incoming_letter(): void
    {
        $admin = User::factory()->admin()->create();
        $letter = Letter::factory()->masuk()->create();

        $this->actingAs($admin)->post(route('dispositions.store', $letter), [
            'kepada' => 'Bagian Umum',
            'instruksi' => 'Tindak lanjuti dan laporkan hasilnya.',
            'batas_waktu' => '2026-12-20',
        ])->assertRedirect();

        $this->assertDatabaseHas('letter_dispositions', [
            'letter_id' => $letter->id,
            'kepada' => 'Bagian Umum',
            'status' => 'baru',
            'created_by' => $admin->id,
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'disposition_create',
            'subject_id' => $letter->id,
        ]);

        $this->actingAs($admin)
            ->get(route('letters.show', $letter))
            ->assertOk()
            ->assertSee('Bagian Umum')
            ->assertSee('Tindak lanjuti dan laporkan hasilnya.');
    }

    public function test_disposition_cannot_be_added_to_outgoing_letter(): void
    {
        $admin = User::factory()->admin()->create();
        $letter = Letter::factory()->keluar()->create();

        $this->actingAs($admin)->post(route('dispositions.store', $letter), [
            'kepada' => 'Bagian Umum',
            'instruksi' => 'Tindak lanjuti.',
        ])->assertNotFound();

        $this->assertDatabaseCount('letter_dispositions', 0);
    }

    public function test_user_without_disposition_permission_cannot_manage_dispositions(): void
    {
        $viewer = User::factory()->viewer()->create();
        $letter = Letter::factory()->masuk()->create();
        $disposition = LetterDisposition::create([
            'letter_id' => $letter->id,
            'kepada' => 'Bagian Umum',
            'instruksi' => 'Tindak lanjuti.',
            'status' => 'baru',
        ]);

        $this->actingAs($viewer)->post(route('dispositions.store', $letter), [
            'kepada' => 'Bagian Umum',
            'instruksi' => 'Tindak lanjuti.',
        ])->assertForbidden();

        $this->actingAs($viewer)->patch(route('dispositions.update', [$letter, $disposition]), [
            'status' => 'selesai',
        ])->assertForbidden();

        $this->actingAs($viewer)->delete(route('dispositions.destroy', [$letter, $disposition]))
            ->assertForbidden();
    }

    public function test_status_update_appends_note_and_can_be_deleted(): void
    {
        $operator = User::factory()->operator()->create();
        $letter = Letter::factory()->masuk()->create();
        $disposition = LetterDisposition::create([
            'letter_id' => $letter->id,
            'kepada' => 'Bagian Umum',
            'instruksi' => 'Tindak lanjuti.',
            'status' => 'baru',
        ]);

        $this->actingAs($operator)->patch(route('dispositions.update', [$letter, $disposition]), [
            'status' => 'selesai',
            'catatan' => 'Sudah ditindaklanjuti.',
        ])->assertRedirect();

        $disposition->refresh();
        $this->assertSame('selesai', $disposition->status);
        $this->assertStringContainsString('[Status: selesai]', $disposition->catatan);
        $this->assertDatabaseHas('activity_logs', ['action' => 'disposition_update']);

        $this->actingAs($operator)->delete(route('dispositions.destroy', [$letter, $disposition]))
            ->assertRedirect();

        $this->assertDatabaseMissing('letter_dispositions', ['id' => $disposition->id]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'disposition_delete']);
    }

    public function test_recipient_and_instruction_are_required(): void
    {
        $admin = User::factory()->admin()->create();
        $letter = Letter::factory()->masuk()->create();

        $this->actingAs($admin)->post(route('dispositions.store', $letter), [])
            ->assertSessionHasErrors(['kepada', 'instruksi']);

        $this->assertDatabaseCount('letter_dispositions', 0);
    }
}
