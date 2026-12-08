<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Letter;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LetterController extends Controller
{
    public function dashboard(): View
    {
        $startOfMonth = now()->startOfMonth();

        $monthly = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthly[] = [
                'label' => $month->locale('id')->translatedFormat('M Y'),
                'keluar' => Letter::ofType('keluar')->whereYear('tanggal', $month->year)->whereMonth('tanggal', $month->month)->count(),
                'masuk' => Letter::ofType('masuk')->whereYear('tanggal', $month->year)->whereMonth('tanggal', $month->month)->count(),
            ];
        }

        return view('dashboard', [
            'total' => Letter::count(),
            'totalKeluar' => Letter::ofType('keluar')->count(),
            'totalMasuk' => Letter::ofType('masuk')->count(),
            'bulanIni' => Letter::where('tanggal', '>=', $startOfMonth)->count(),
            'recentKeluar' => Letter::ofType('keluar')->orderByDesc('tanggal')->orderByDesc('id')->take(5)->get(),
            'recentMasuk' => Letter::ofType('masuk')->orderByDesc('tanggal')->orderByDesc('id')->take(5)->get(),
            'monthly' => $monthly,
            'statusCounts' => [
                'baru' => Letter::ofType('masuk')->where('status', 'baru')->count(),
                'diproses' => Letter::ofType('masuk')->where('status', 'diproses')->count(),
                'selesai' => Letter::ofType('masuk')->where('status', 'selesai')->count(),
            ],
            'recentActivities' => ActivityLog::with('user')->latest()->take(6)->get(),
        ]);
    }

    public function index(Request $request, string $type): View
    {
        $this->ensureType($type);
        $this->authorizeView($request);

        $sortable = [
            'nomor_surat' => 'nomor_surat',
            'perihal' => 'perihal',
            'party' => $type === 'masuk' ? 'pengirim' : 'tujuan',
            'alamat' => 'alamat',
            'tanggal' => 'tanggal',
            'status' => 'status',
        ];

        $sort = $request->string('sort')->toString();
        $sort = array_key_exists($sort, $sortable) ? $sort : 'tanggal';
        $direction = $request->string('dir')->toString() === 'asc' ? 'asc' : 'desc';
        $column = $sortable[$sort];

        $letters = Letter::query()
            ->ofType($type)
            ->search($request->string('q')->trim()->toString())
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->when($request->filled('from'), fn ($query) => $query->whereDate('tanggal', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('tanggal', '<=', $request->input('to')))
            ->when(
                $column === 'status',
                fn ($query) => $query->orderByRaw(
                    $this->statusOrderSql($type, $direction),
                    Letter::statusesFor($type),
                ),
                fn ($query) => $query->orderBy($column, $direction),
            )
            ->orderBy('id', $direction)
            ->paginate(10)
            ->withQueryString();

        return view('letters.index', [
            'type' => $type,
            'letters' => $letters,
            'statuses' => Letter::statusesFor($type),
            'sort' => $sort,
            'dir' => $direction,
        ]);
    }

    /**
     * Order statuses by their workflow position instead of alphabetically.
     */
    private function statusOrderSql(string $type, string $direction): string
    {
        $cases = collect(Letter::statusesFor($type))
            ->map(fn (string $status, int $index): string => 'when ? then '.$index)
            ->implode(' ');

        return "case status {$cases} else 99 end {$direction}";
    }

    public function create(Request $request, string $type): View
    {
        $this->ensureType($type);
        $this->authorizeCreate($request);

        return view('letters.create', [
            'type' => $type,
            'letter' => new Letter(['type' => $type, 'status' => Letter::statusesFor($type)[0], 'tanggal' => now()]),
            'statuses' => Letter::statusesFor($type),
        ]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $this->ensureType($type);
        $this->authorizeCreate($request);

        $data = $this->validated($request, $type);
        $data['type'] = $type;

        $letter = Letter::create($data);
        ActivityLog::record('create', "Menambahkan surat {$type} {$letter->nomor_surat}", $letter);

        return redirect()
            ->route('letters.index', $type)
            ->with('success', 'Surat berhasil ditambahkan.');
    }

    public function show(Request $request, Letter $letter): View
    {
        $this->authorizeView($request);

        return view('letters.show', [
            'letter' => $letter,
            'dispositions' => $letter->type === 'masuk'
                ? $letter->dispositions()->with('creator')->orderByDesc('id')->get()
                : collect(),
            'recipients' => $letter->type === 'masuk'
                ? User::orderBy('name')->pluck('name')
                : collect(),
        ]);
    }

    public function edit(Request $request, Letter $letter): View
    {
        $this->authorizeUpdate($request);

        return view('letters.edit', [
            'type' => $letter->type,
            'letter' => $letter,
            'statuses' => Letter::statusesFor($letter->type),
        ]);
    }

    public function update(Request $request, Letter $letter): RedirectResponse
    {
        $this->authorizeUpdate($request);

        $letter->update($this->validated($request, $letter->type));
        ActivityLog::record('update', "Memperbarui surat {$letter->type} {$letter->nomor_surat}", $letter);

        return redirect()
            ->route('letters.show', $letter)
            ->with('success', 'Surat berhasil diperbarui.');
    }

    public function destroy(Request $request, Letter $letter): RedirectResponse
    {
        abort_unless($request->user()->canDeleteLetters(), 403);

        $type = $letter->type;

        $letter->delete();
        ActivityLog::record('delete', "Menghapus surat {$type} {$letter->nomor_surat}", $letter);

        return redirect()
            ->route('letters.index', $type)
            ->with('success', 'Surat berhasil dihapus (masuk sampah).');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, string $type): array
    {
        $partyField = $type === 'masuk' ? 'pengirim' : 'tujuan';
        $otherPartyField = $type === 'masuk' ? 'tujuan' : 'pengirim';

        $data = $request->validate([
            'nomor_surat' => ['required', 'string', 'max:100'],
            'tanggal' => ['required', 'date'],
            'perihal' => ['required', 'string', 'max:255'],
            $partyField => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(Letter::statusesFor($type))],
            'keterangan' => ['nullable', 'string', 'max:2000'],
        ], [], [
            'nomor_surat' => 'nomor surat',
            $partyField => $type === 'masuk' ? 'pengirim' : 'tujuan',
        ]);

        $data[$otherPartyField] = null;

        return $data;
    }

    private function authorizeView(Request $request): void
    {
        abort_unless($request->user()->canViewLetters(), 403, 'Anda tidak memiliki izin melihat surat.');
    }

    private function authorizeCreate(Request $request): void
    {
        abort_unless($request->user()->canCreateLetters(), 403, 'Anda tidak memiliki izin menambah surat.');
    }

    private function authorizeUpdate(Request $request): void
    {
        abort_unless($request->user()->canUpdateLetters(), 403, 'Anda tidak memiliki izin mengubah surat.');
    }

    public function trash(Request $request): View
    {
        abort_unless($request->user()->canDeleteLetters(), 403, 'Anda tidak memiliki izin mengelola sampah surat.');

        $letters = Letter::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->paginate(10)
            ->withQueryString();

        return view('letters.trash', ['letters' => $letters]);
    }

    public function restore(Request $request, int $id): RedirectResponse
    {
        abort_unless($request->user()->canDeleteLetters(), 403, 'Anda tidak memiliki izin memulihkan surat.');

        $letter = Letter::onlyTrashed()->findOrFail($id);
        $letter->restore();
        ActivityLog::record('restore', "Memulihkan surat {$letter->type} {$letter->nomor_surat}", $letter);

        return redirect()->route('letters.trash')->with('success', 'Surat berhasil dipulihkan.');
    }

    public function forceDelete(Request $request, int $id): RedirectResponse
    {
        abort_unless($request->user()->canDeleteLetters(), 403);
        $letter = Letter::onlyTrashed()->findOrFail($id);

        $letter->attachments->each(function ($attachment): void {
            $attachment->deleteFile();
            $attachment->delete();
        });

        $letter->forceDelete();
        ActivityLog::record('force_delete', "Menghapus permanen surat {$letter->type} {$letter->nomor_surat}");

        return redirect()->route('letters.trash')->with('success', 'Surat dihapus permanen.');
    }

    public function updateStatus(Request $request, Letter $letter): RedirectResponse
    {
        $this->authorizeUpdate($request);

        $validated = $request->validate([
            'status' => ['required', Rule::in(Letter::statusesFor($letter->type))],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $oldStatus = $letter->status;
        $letter->update(['status' => $validated['status']]);

        if (! empty($validated['catatan'])) {
            $letter->update(['keterangan' => trim(($letter->keterangan ?? '')."\n[Status: {$validated['status']}] ".$validated['catatan'])]);
        }

        ActivityLog::record('status', "Mengubah status surat {$letter->type} {$letter->nomor_surat} dari {$oldStatus} ke {$validated['status']}", $letter);

        return back()->with('success', 'Status surat diperbarui.');
    }

    public function bulk(Request $request, string $type): RedirectResponse
    {
        $this->ensureType($type);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
            'action' => ['required', Rule::in(['status', 'delete'])],
            'status' => ['nullable', Rule::in(Letter::statusesFor($type))],
        ]);

        $letters = Letter::ofType($type)->whereIn('id', $validated['ids'])->get();

        if ($letters->isEmpty()) {
            return back()->with('error', 'Tidak ada surat yang dipilih.');
        }

        if ($validated['action'] === 'delete') {
            abort_unless($request->user()->canDeleteLetters(), 403, 'Anda tidak memiliki izin menghapus surat.');

            $letters->each(fn (Letter $letter) => $letter->delete());
            ActivityLog::record('bulk_delete', "Menghapus {$letters->count()} surat {$type}");

            return back()->with('success', "{$letters->count()} surat dipindahkan ke sampah.");
        }

        abort_unless($request->user()->canUpdateLetters(), 403, 'Anda tidak memiliki izin mengubah surat.');

        if (blank($validated['status'] ?? null)) {
            return back()->withErrors(['status' => 'Pilih status tujuan.']);
        }

        $letters->each(fn (Letter $letter) => $letter->update(['status' => $validated['status']]));
        ActivityLog::record('bulk_status', "Mengubah status {$letters->count()} surat {$type} ke {$validated['status']}");

        return back()->with('success', "Status {$letters->count()} surat diperbarui.");
    }

    public function import(Request $request, string $type): RedirectResponse
    {
        $this->ensureType($type);
        abort_unless($request->user()->canImportLetters(), 403, 'Anda tidak memiliki izin mengimpor surat.');

        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        if ($handle === false) {
            return back()->with('error', 'File tidak dapat dibaca.');
        }

        $header = fgetcsv($handle);
        $imported = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 3) {
                continue;
            }

            $data = array_combine($header ?: [], $row);
            if ($data === false) {
                continue;
            }

            Letter::create([
                'type' => $type,
                'nomor_surat' => $data['nomor_surat'] ?? $data['nomor'] ?? '- ',
                'tanggal' => $data['tanggal'] ?? now()->toDateString(),
                'perihal' => $data['perihal'] ?? '-',
                'tujuan' => $type === 'keluar' ? ($data['tujuan'] ?? null) : null,
                'pengirim' => $type === 'masuk' ? ($data['pengirim'] ?? null) : null,
                'alamat' => $data['alamat'] ?? null,
                'status' => $data['status'] ?? Letter::statusesFor($type)[0],
                'keterangan' => $data['keterangan'] ?? null,
            ]);
            $imported++;
        }

        fclose($handle);
        ActivityLog::record('import', "Mengimpor {$imported} surat {$type} dari CSV");

        return redirect()
            ->route('letters.index', $type)
            ->with('success', "{$imported} surat berhasil diimpor.");
    }

    private function ensureType(string $type): void
    {
        abort_unless(array_key_exists($type, Letter::TYPES), 404);
    }
}
