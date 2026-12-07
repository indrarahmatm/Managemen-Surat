<?php

namespace Tests\Feature;

use App\Models\Letter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LetterAttachmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_multiple_pdf_attachments_are_stored_and_previewed(): void
    {
        $letter = Letter::factory()->keluar()->create();

        $this->post(route('letters.attachments.store', $letter), [
            'lampiran' => [
                UploadedFile::fake()->create('kontrak.pdf', 120, 'application/pdf'),
                UploadedFile::fake()->create('lampiran-2.pdf', 80, 'application/pdf'),
            ],
        ])->assertRedirect();

        $this->assertDatabaseCount('letter_attachments', 2);

        $paths = $letter->fresh()->attachments->pluck('path')->all();

        foreach ($paths as $path) {
            Storage::disk('public')->assertExists($path);
        }

        $this->get(route('letters.show', ['letter' => $letter, 'preview' => $letter->fresh()->attachments->last()->id]))
            ->assertOk()
            ->assertSee('kontrak.pdf')
            ->assertSee('lampiran-2.pdf');
    }

    public function test_non_pdf_attachment_is_rejected(): void
    {
        $letter = Letter::factory()->keluar()->create();

        $this->post(route('letters.attachments.store', $letter), [
            'lampiran' => [
                UploadedFile::fake()->create('dokumen.docx', 50, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
            ],
        ])->assertSessionHasErrors('lampiran.0');

        $this->assertDatabaseCount('letter_attachments', 0);
    }

    public function test_deleting_attachment_and_letter_removes_files(): void
    {
        $letter = Letter::factory()->keluar()->create();

        $this->post(route('letters.attachments.store', $letter), [
            'lampiran' => [
                UploadedFile::fake()->create('pertama.pdf', 100, 'application/pdf'),
                UploadedFile::fake()->create('kedua.pdf', 100, 'application/pdf'),
            ],
        ]);

        $attachment = $letter->fresh()->attachments->first();
        $paths = $letter->fresh()->attachments->pluck('path')->all();

        $this->delete(route('letters.attachments.destroy', [$letter, $attachment]))
            ->assertRedirect();

        Storage::disk('public')->assertMissing($attachment->path);
        $this->assertDatabaseMissing('letter_attachments', ['id' => $attachment->id]);

        $this->delete(route('letters.destroy', $letter))->assertRedirect();
        $this->assertSoftDeleted('letters', ['id' => $letter->id]);

        $this->delete(route('letters.force-delete', $letter->id));

        foreach ($paths as $path) {
            Storage::disk('public')->assertMissing($path);
        }
        $this->assertDatabaseMissing('letters', ['id' => $letter->id]);
    }

    public function test_viewer_cannot_upload_or_delete_attachments(): void
    {
        $viewer = User::factory()->viewer()->create();
        $letter = Letter::factory()->keluar()->create();

        $this->post(route('letters.attachments.store', $letter), [
            'lampiran' => [UploadedFile::fake()->create('rahasia.pdf', 10, 'application/pdf')],
        ]);

        $attachment = $letter->fresh()->attachments->first();

        $this->actingAs($viewer)
            ->post(route('letters.attachments.store', $letter), [
                'lampiran' => [UploadedFile::fake()->create('rahasia.pdf', 10, 'application/pdf')],
            ])
            ->assertForbidden();

        $this->actingAs($viewer)
            ->delete(route('letters.attachments.destroy', [$letter, $attachment]))
            ->assertForbidden();
    }
}
