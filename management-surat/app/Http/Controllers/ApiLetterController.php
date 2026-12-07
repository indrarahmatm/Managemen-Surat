<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiLetterController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $letters = Letter::query()
            ->when($request->filled('type'), fn ($q) => $q->ofType($request->input('type')))
            ->search($request->string('q')->trim()->toString())
            ->orderByDesc('tanggal')
            ->paginate($request->integer('per_page', 15));

        return response()->json($letters);
    }

    public function show(Letter $letter): JsonResponse
    {
        return response()->json([
            'letter' => $letter,
            'attachments' => $letter->attachments,
        ]);
    }
}
