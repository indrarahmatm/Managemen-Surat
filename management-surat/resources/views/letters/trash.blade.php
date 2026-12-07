@extends('layouts.app')

@section('title', 'Sampah Surat')
@section('subtitle', 'Surat yang dihapus (soft delete)')

@section('content')
    <div class="card overflow-hidden">
        <table class="min-w-full divide-y divide-slate-100">
            <thead>
                <tr>
                    <th class="table-head">No Surat</th>
                    <th class="table-head">Perihal</th>
                    <th class="table-head">Tipe</th>
                    <th class="table-head">Dihapus</th>
                    <th class="table-head text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($letters as $letter)
                    <tr>
                        <td class="table-cell">{{ $letter->nomor_surat }}</td>
                        <td class="table-cell">{{ $letter->perihal }}</td>
                        <td class="table-cell">{{ ucfirst($letter->type) }}</td>
                        <td class="table-cell">{{ $letter->deleted_at->locale('id')->translatedFormat('d M Y, H:i') }}</td>
                        <td class="table-cell text-right">
                            <form method="POST" action="{{ route('letters.restore', $letter->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="btn-secondary text-xs">Pulihkan</button>
                            </form>
                            @if (auth()->user()->canDeleteLetters())
                                <form method="POST" action="{{ route('letters.force-delete', $letter->id) }}" class="inline" onsubmit="return confirm('Hapus permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-secondary text-xs text-rose-600">Hapus Permanen</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-sm text-slate-500">Sampah kosong.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($letters->hasPages())
        <div class="mt-5">{{ $letters->links() }}</div>
    @endif
@endsection