<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiLetterController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->canViewLetters(), 403, 'Token tidak memiliki izin melihat surat.');

        $letters = Letter::query()
            ->when($request->filled('type'), fn ($q) => $q->ofType($request->input('type')))
            ->search($request->string('q')->trim()->toString())
            ->orderByDesc('tanggal')
            ->paginate($request->integer('per_page', 15));

        return response()->json($letters);
    }

    public function show(Request $request, Letter $letter): JsonResponse
    {
        abort_unless($request->user()->canViewLetters(), 403, 'Token tidak memiliki izin melihat surat.');

        return response()->json([
            'letter' => $letter,
            'attachments' => $letter->attachments,
        ]);
    }
}
