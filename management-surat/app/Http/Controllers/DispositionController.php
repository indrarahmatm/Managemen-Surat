<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Letter;
use App\Models\LetterDisposition;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DispositionController extends Controller
{
    public function store(Request $request, Letter $letter): RedirectResponse
    {
        $this->authorizeManage($request);
        $this->ensureIncoming($letter);

        $validated = $request->validate([
            'kepada' => ['required', 'string', 'max:255'],
            'instruksi' => ['required', 'string', 'max:2000'],
            'batas_waktu' => ['nullable', 'date'],
        ], [], [
            'kepada' => 'tujuan disposisi',
            'instruksi' => 'instruksi',
            'batas_waktu' => 'batas waktu',
        ]);

        $disposition = $letter->dispositions()->create([
            ...$validated,
            'status' => 'baru',
            'created_by' => $request->user()->id,
        ]);

        ActivityLog::record(
            'disposition_create',
            "Menambahkan disposisi surat {$letter->nomor_surat} kepada {$disposition->kepada}",
            $letter,
            ['disposition_id' => $disposition->id],
        );

        return back()->with('success', 'Disposisi berhasil ditambahkan.');
    }

    public function update(Request $request, Letter $letter, LetterDisposition $disposition): RedirectResponse
    {
        $this->authorizeManage($request);
        $this->ensureIncoming($letter);
        abort_unless($disposition->letter_id === $letter->id, 404);

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(LetterDisposition::STATUSES))],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'status' => 'status disposisi',
            'catatan' => 'catatan tindak lanjut',
        ]);

        $oldStatus = $disposition->status;
        $disposition->update(['status' => $validated['status']]);

        if (! empty($validated['catatan'])) {
            $disposition->update([
                'catatan' => trim(($disposition->catatan ?? '')."\n[Status: {$validated['status']}] ".$validated['catatan']),
            ]);
        }

        ActivityLog::record(
            'disposition_update',
            "Mengubah status disposisi surat {$letter->nomor_surat} kepada {$disposition->kepada} dari {$oldStatus} ke {$validated['status']}",
            $letter,
            ['disposition_id' => $disposition->id],
        );

        return back()->with('success', 'Status disposisi diperbarui.');
    }

    public function destroy(Request $request, Letter $letter, LetterDisposition $disposition): RedirectResponse
    {
        $this->authorizeManage($request);
        $this->ensureIncoming($letter);
        abort_unless($disposition->letter_id === $letter->id, 404);

        $disposition->delete();

        ActivityLog::record(
            'disposition_delete',
            "Menghapus disposisi surat {$letter->nomor_surat} kepada {$disposition->kepada}",
            $letter,
            ['disposition_id' => $disposition->id],
        );

        return back()->with('success', 'Disposisi berhasil dihapus.');
    }

    private function authorizeManage(Request $request): void
    {
        abort_unless($request->user()->canManageDispositions(), 403, 'Anda tidak memiliki izin mengelola disposisi.');
    }

    private function ensureIncoming(Letter $letter): void
    {
        abort_unless($letter->type === 'masuk', 404);
    }
}
