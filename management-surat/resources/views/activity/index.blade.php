@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('subtitle', 'Riwayat perubahan data surat')

@section('content')
    <div class="card overflow-hidden">
        <table class="min-w-full divide-y divide-slate-100">
            <thead>
                <tr>
                    <th class="table-head">Waktu</th>
                    <th class="table-head">Pengguna</th>
                    <th class="table-head">Aksi</th>
                    <th class="table-head">Deskripsi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($logs as $log)
                    <tr>
                        <td class="table-cell whitespace-nowrap">{{ $log->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</td>
                        <td class="table-cell">{{ $log->user?->name ?? 'Sistem' }}</td>
                        <td class="table-cell"><span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium">{{ $log->action }}</span></td>
                        <td class="table-cell">{{ $log->description }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada log.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($logs->hasPages())
        <div class="mt-5">{{ $logs->links() }}</div>
    @endif
@endsection