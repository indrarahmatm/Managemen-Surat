<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Letter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LetterExportController extends Controller
{
    public function excel(Request $request, string $type): StreamedResponse
    {
        abort_unless($request->user()->canExport(), 403, 'Anda tidak memiliki izin ekspor.');

        $this->ensureType($type);

        $letters = $this->letters($request, $type)->get();
        $partyLabel = $type === 'masuk' ? 'Pengirim' : 'Tujuan';

        ActivityLog::record('export_excel', "Mengekspor surat {$type} ke Excel");

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle($type === 'masuk' ? 'Surat Masuk' : 'Surat Keluar');

        $headers = ['No', 'Nomor Surat', 'Tanggal', 'Perihal', $partyLabel, 'Alamat', 'Status'];
        $sheet->fromArray($headers, null, 'A1');

        foreach ($letters as $index => $letter) {
            $sheet->fromArray([
                $index + 1,
                $letter->nomor_surat,
                $letter->tanggal->format('d/m/Y'),
                $letter->perihal,
                $letter->party(),
                $letter->alamat,
                $letter->statusLabel(),
            ], null, 'A'.($index + 2));
        }

        $lastRow = max(1, $letters->count() + 1);
        $sheet->getStyle('A1:G1')->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
        $sheet->getStyle('A1:G1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF4F46E5');
        $sheet->getStyle('A1:G1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle("A1:G{$lastRow}")->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
        $sheet->freezePane('A2');
        $sheet->setAutoFilter("A1:G{$lastRow}");

        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet): void {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $this->filename($type, 'xlsx'), [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function pdf(Request $request, string $type)
    {
        abort_unless($request->user()->canExport(), 403, 'Anda tidak memiliki izin ekspor.');

        $this->ensureType($type);

        $letters = $this->letters($request, $type)->get();

        ActivityLog::record('export_pdf', "Mengekspor surat {$type} ke PDF");

        return Pdf::loadView('letters.export-pdf', [
            'type' => $type,
            'letters' => $letters,
            'partyLabel' => $type === 'masuk' ? 'Pengirim' : 'Tujuan',
            'filters' => [
                'q' => $request->string('q')->trim()->toString(),
                'status' => $request->input('status'),
            ],
            'generatedAt' => now(),
        ])
            ->setPaper('a4', 'landscape')
            ->download($this->filename($type, 'pdf'));
    }

    /**
     * @return Builder<Letter>
     */
    private function letters(Request $request, string $type): Builder
    {
        return Letter::query()
            ->ofType($type)
            ->search($request->string('q')->trim()->toString())
            ->when($request->filled('status'), fn (Builder $query) => $query->where('status', $request->input('status')))
            ->orderBy('tanggal')
            ->orderBy('id');
    }

    private function filename(string $type, string $extension): string
    {
        return sprintf('surat-%s-%s.%s', $type, now()->format('Ymd'), $extension);
    }

    private function ensureType(string $type): void
    {
        abort_unless(array_key_exists($type, Letter::TYPES), 404);
    }
}
