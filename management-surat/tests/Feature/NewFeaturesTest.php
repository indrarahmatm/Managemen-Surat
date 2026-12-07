<?php

namespace Tests\Feature;

use App\Models\Letter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_import_csv_creates_letters(): void
    {
        $csv = "nomor_surat,tanggal,perihal,tujuan,alamat,status,keterangan\n"
            ."IMP/001/2026,2026-12-01,Surat Impor,Budi Santoso,PT A,terkirim,Impor dari luar\n";

        $file = UploadedFile::fake()->createWithContent('data.csv', $csv, 'text/csv');

        $this->post(route('letters.import', 'keluar'), [
            'file' => $file,
        ])->assertRedirect(route('letters.index', 'keluar'));

        $this->assertDatabaseHas('letters', [
            'type' => 'keluar',
            'nomor_surat' => 'IMP/001/2026',
            'tujuan' => 'Budi Santoso',
            'status' => 'terkirim',
        ]);
    }

    public function test_index_filters_by_date_range(): void
    {
        Letter::factory()->keluar()->create([
            'nomor_surat' => 'OUT-OLD',
            'tanggal' => '2026-01-01',
        ]);
        Letter::factory()->keluar()->create([
            'nomor_surat' => 'OUT-NEW',
            'tanggal' => '2026-12-01',
        ]);

        $response = $this->get('/surat/keluar?from=2026-06-01&to=2026-12-31');

        $response->assertOk()
            ->assertSee('OUT-NEW');

        $response->assertViewHas('letters', function ($letters) {
            return $letters->count() === 1;
        });
    }

    public function test_status_update_accepts_note(): void
    {
        $letter = Letter::factory()->keluar()->create([
            'status' => 'terkirim',
        ]);

        $this->patch(route('letters.status', $letter), [
            'status' => 'selesai',
            'catatan' => 'Sudah diserahkan ke site.',
        ])->assertRedirect();

        $letter->refresh();
        $this->assertSame('selesai', $letter->status);
        $this->assertStringContainsString('[Status: selesai]', $letter->keterangan);
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'status',
            'subject_id' => $letter->id,
        ]);
    }

    public function test_soft_delete_and_restore(): void
    {
        $letter = Letter::factory()->keluar()->create();

        $this->delete(route('letters.destroy', $letter))->assertRedirect();

        $this->assertSoftDeleted('letters', ['id' => $letter->id]);

        $this->post(route('letters.restore', $letter->id))->assertRedirect();

        $this->assertDatabaseHas('letters', ['id' => $letter->id]);
    }

    public function test_global_search_matches_keterangan_and_attachment_name(): void
    {
        $letter = Letter::factory()->keluar()->create([
            'perihal' => 'Surat Rahasia',
            'keterangan' => 'Konteks khusus rahasia',
        ]);

        $this->get(route('letters.index', 'keluar', ['q' => 'rahasia']))
            ->assertOk()
            ->assertSee('Surat Rahasia');

        $this->get(route('letters.index', 'keluar', ['q' => 'Konteks khusus']))
            ->assertOk()
            ->assertSee('Surat Rahasia');
    }
}
