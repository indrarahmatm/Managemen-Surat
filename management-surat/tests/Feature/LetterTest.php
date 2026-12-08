<?php

namespace Tests\Feature;

use App\Models\Letter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LetterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_dashboard_shows_letter_summary(): void
    {
        Letter::factory()->keluar()->create(['nomor_surat' => '001/HRD/PSP/SMI/XII/2026']);
        Letter::factory()->masuk()->create(['nomor_surat' => 'INT/001/XII/2026']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Management Surat')
            ->assertSee('001/HRD/PSP/SMI/XII/2026')
            ->assertSee('INT/001/XII/2026');
    }

    public function test_letter_index_only_lists_the_requested_type(): void
    {
        Letter::factory()->keluar()->create(['nomor_surat' => 'OUT-001']);
        Letter::factory()->masuk()->create(['nomor_surat' => 'IN-001']);

        $this->get(route('letters.index', 'keluar'))
            ->assertOk()
            ->assertSee('OUT-001')
            ->assertDontSee('IN-001');

        $this->get(route('letters.index', 'masuk'))
            ->assertOk()
            ->assertSee('IN-001')
            ->assertDontSee('OUT-001');
    }

    public function test_invalid_letter_type_returns_not_found(): void
    {
        $this->get('/surat/lainnya')->assertNotFound();
        $this->get('/surat/lainnya/tambah')->assertNotFound();
    }

    public function test_user_can_create_outgoing_letter(): void
    {
        $response = $this->post(route('letters.store', 'keluar'), [
            'nomor_surat' => '423/HRD/PSP/SMI/XII/2026',
            'tanggal' => '2026-12-07',
            'perihal' => 'Surat Keterangan Kerja',
            'tujuan' => 'Budi Santoso',
            'alamat' => 'Site Rumpin',
            'status' => 'terkirim',
            'keterangan' => 'Dikirim via kurir.',
        ]);

        $response->assertRedirect(route('letters.index', 'keluar'));

        $this->assertDatabaseHas('letters', [
            'type' => 'keluar',
            'nomor_surat' => '423/HRD/PSP/SMI/XII/2026',
            'tujuan' => 'Budi Santoso',
            'pengirim' => null,
            'status' => 'terkirim',
        ]);
    }

    public function test_incoming_letter_requires_pengirim_and_allowed_status(): void
    {
        $this->post(route('letters.store', 'masuk'), [
            'nomor_surat' => 'INT/999/XII/2026',
            'tanggal' => '2026-12-07',
            'perihal' => 'Penawaran Harga',
            'status' => 'terkirim',
        ])->assertSessionHasErrors('pengirim');

        $this->post(route('letters.store', 'masuk'), [
            'nomor_surat' => 'INT/999/XII/2026',
            'tanggal' => '2026-12-07',
            'perihal' => 'Penawaran Harga',
            'pengirim' => 'PT Mitra Tambang',
            'status' => 'draft',
        ])->assertSessionHasErrors('status');

        $this->assertDatabaseCount('letters', 0);
    }

    public function test_user_can_view_and_update_letter(): void
    {
        $letter = Letter::factory()->keluar()->create(['perihal' => 'Perihal Lama']);

        $this->get(route('letters.show', $letter))
            ->assertOk()
            ->assertSee('Perihal Lama');

        $this->put(route('letters.update', $letter), [
            'nomor_surat' => $letter->nomor_surat,
            'tanggal' => '2026-12-01',
            'perihal' => 'Perihal Baru',
            'tujuan' => 'Divisi Produksi',
            'alamat' => 'HO - Manggarai',
            'status' => 'selesai',
        ])->assertRedirect(route('letters.show', $letter));

        $this->assertDatabaseHas('letters', [
            'id' => $letter->id,
            'perihal' => 'Perihal Baru',
            'status' => 'selesai',
        ]);
    }

    public function test_user_can_delete_letter(): void
    {
        $letter = Letter::factory()->masuk()->create();

        $this->delete(route('letters.destroy', $letter))
            ->assertRedirect(route('letters.index', 'masuk'));

        $this->assertSoftDeleted('letters', ['id' => $letter->id]);
    }

    public function test_search_filters_letters_by_number_or_party(): void
    {
        Letter::factory()->keluar()->create(['nomor_surat' => '400/HRD/PSP/SMI/XII/2026', 'perihal' => 'Keterangan Kerja', 'tujuan' => 'Andhi', 'alamat' => 'Site A']);
        Letter::factory()->keluar()->create(['nomor_surat' => '401/PROC/PSP/SMI/XII/2026', 'perihal' => 'Kontrak DT', 'tujuan' => 'PT Buana']);

        $this->get(route('letters.index', ['type' => 'keluar', 'q' => 'Buana']))
            ->assertOk()
            ->assertSee('401/PROC/PSP/SMI/XII/2026')
            ->assertDontSee('400/HRD/PSP/SMI/XII/2026');
    }

    public function test_letter_index_can_be_sorted_by_column(): void
    {
        Letter::factory()->keluar()->create(['nomor_surat' => 'B-002', 'tanggal' => '2026-12-02']);
        Letter::factory()->keluar()->create(['nomor_surat' => 'A-001', 'tanggal' => '2026-12-01']);

        $this->get(route('letters.index', ['type' => 'keluar', 'sort' => 'nomor_surat', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['A-001', 'B-002']);
    }

    public function test_unknown_sort_parameter_falls_back_to_latest_date(): void
    {
        Letter::factory()->keluar()->create(['nomor_surat' => 'LAMA-001', 'tanggal' => '2026-11-01']);
        Letter::factory()->keluar()->create(['nomor_surat' => 'BARU-002', 'tanggal' => '2026-12-01']);

        $this->get(route('letters.index', ['type' => 'keluar', 'sort' => 'keterangan desc; drop table letters']))
            ->assertOk()
            ->assertSeeInOrder(['BARU-002', 'LAMA-001']);
    }

    public function test_sort_is_applied_to_incoming_letter_party_column(): void
    {
        Letter::factory()->masuk()->create(['pengirim' => 'PT Zulu']);
        Letter::factory()->masuk()->create(['pengirim' => 'PT Alpha']);

        $this->get(route('letters.index', ['type' => 'masuk', 'sort' => 'party', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['PT Alpha', 'PT Zulu']);
    }

    public function test_pagination_shows_letter_summary_and_keeps_sort(): void
    {
        Letter::factory()->keluar()->count(12)->create(['tanggal' => '2026-12-01']);

        $this->get(route('letters.index', ['type' => 'keluar', 'sort' => 'perihal', 'dir' => 'asc']))
            ->assertOk()
            ->assertSee('Menampilkan')
            ->assertSee('<span class="font-semibold text-slate-700">12</span>', false)
            ->assertSee('Navigasi halaman')
            ->assertSee('sort=perihal');
    }
}
