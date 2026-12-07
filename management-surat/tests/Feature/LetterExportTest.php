<?php

namespace Tests\Feature;

use App\Models\Letter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LetterExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_excel_export_downloads_filtered_letters(): void
    {
        Letter::factory()->keluar()->create(['nomor_surat' => '600/HRD/PSP/SMI/XII/2026', 'status' => 'terkirim']);
        Letter::factory()->keluar()->create(['nomor_surat' => '601/HRD/PSP/SMI/XII/2026', 'status' => 'draft']);

        $this->get(route('letters.export.excel', ['type' => 'keluar', 'status' => 'terkirim']))
            ->assertOk()
            ->assertDownload('surat-keluar-'.now()->format('Ymd').'.xlsx');
    }

    public function test_pdf_export_downloads_letters(): void
    {
        Letter::factory()->masuk()->create(['nomor_surat' => 'INT/901/XII/2026']);

        $response = $this->get(route('letters.export.pdf', 'masuk'));

        $response->assertOk()
            ->assertDownload('surat-masuk-'.now()->format('Ymd').'.pdf');

        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
    }
}
