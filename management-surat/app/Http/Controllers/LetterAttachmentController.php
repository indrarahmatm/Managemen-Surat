<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\LetterAttachment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LetterAttachmentController extends Controller
{
    public function store(Request $request, Letter $letter): RedirectResponse
    {
        abort_unless($request->user()->canManageLetters(), 403, 'Anda tidak memiliki hak untuk mengubah surat.');

        $request->validate([
            'lampiran' => ['required', 'array', 'max:5'],
            'lampiran.*' => ['file', 'mimes:pdf,jpg,jpeg,png,gif,webp', 'max:30720'],
        ], [
            'lampiran.max' => 'Maksimal 5 file per unggahan.',
            'lampiran.*.mimes' => 'Lampiran harus PDF atau gambar (JPG, PNG, GIF, WebP).',
            'lampiran.*.max' => 'Ukuran setiap lampiran maksimal 30 MB.',
        ], [
            'lampiran' => 'lampiran',
            'lampiran.*' => 'lampiran',
        ]);

        $stored = 0;

        foreach ($request->file('lampiran') as $file) {
            $letter->attachments()->create([
                'path' => $file->store('lampiran', 'public'),
                'nama' => $file->getClientOriginalName(),
                'ukuran' => $file->getSize(),
            ]);

            $stored++;
        }

        return back()->with('success', $stored.' lampiran berhasil diunggah.');
    }

    public function destroy(Request $request, Letter $letter, LetterAttachment $attachment): RedirectResponse
    {
        abort_unless($request->user()->canManageLetters(), 403, 'Anda tidak memiliki hak untuk mengubah surat.');
        abort_unless($attachment->letter_id === $letter->id, 404);

        $attachment->deleteFile();
        $attachment->delete();

        return back()->with('success', 'Lampiran berhasil dihapus.');
    }

    public function rename(Request $request, Letter $letter, LetterAttachment $attachment): RedirectResponse
    {
        abort_unless($request->user()->canManageLetters(), 403, 'Anda tidak memiliki hak untuk mengubah surat.');
        abort_unless($attachment->letter_id === $letter->id, 404);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
        ]);

        $attachment->update(['nama' => $validated['nama']]);

        return back()->with('success', 'Nama lampiran diperbarui.');
    }
}
