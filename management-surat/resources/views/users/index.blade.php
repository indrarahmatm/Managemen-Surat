@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('subtitle', 'Akun dan hak akses aplikasi')

@section('content')
    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm text-slate-500">Administrasi</p>
            <h2 class="mt-0.5 text-2xl font-semibold tracking-tight text-slate-900">Kelola Pengguna</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $filteredTotal }} dari {{ $total }} akun terdaftar · {{ $adminCount }} Administrator · {{ $operatorCount }} Operator · {{ $viewerCount }} Pimpinan</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn-primary w-full sm:w-auto">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Pengguna
        </a>
    </div>

    <form method="GET" action="{{ route('users.index') }}" class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end">
        <div class="flex-1">
            <label for="q" class="form-label">Cari pengguna</label>
            <input type="text" id="q" name="q" value="{{ $search }}"
                   placeholder="Nama atau email"
                   class="form-input">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary w-full sm:w-auto">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                Cari
            </button>
            @if ($search !== '')
                <a href="{{ route('users.index') }}" class="btn-secondary w-full sm:w-auto">Reset</a>
            @endif
        </div>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead>
                    <tr>
                        <th class="table-head">Pengguna</th>
                        <th class="table-head">Peran</th>
                        <th class="table-head">Dibuat</th>
                        <th class="table-head text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $user)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="table-cell">
                                <div class="flex items-center gap-3">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-semibold text-indigo-700">
                                        {{ $user->initials() }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="flex items-center gap-2 font-medium text-slate-900">
                                            {{ $user->name }}
                                            @if ($user->is(auth()->user()))
                                                <span class="rounded-full bg-slate-100 px-1.5 py-0.5 text-[10px] font-medium text-slate-500">Anda</span>
                                            @endif
                                        </p>
                                        <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="table-cell whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $user->roleClasses() }}">
                                    {{ $user->roleLabel() }}
                                </span>
                            </td>
                            <td class="table-cell whitespace-nowrap text-slate-500">{{ $user->created_at->locale('id')->translatedFormat('d M Y') }}</td>
                            <td class="table-cell whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('users.edit', $user) }}" class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" title="Ubah pengguna">
                                        <svg class="size-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.862 4.487Zm0 0L19.5 7.125" />
                                        </svg>
                                    </a>
                                    @if (! $user->is(auth()->user()) && ! ($user->isAdmin() && $adminCount <= 1))
                                        <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ $user->name }}? Akses akun ini akan dicabut.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg p-2 text-slate-400 transition hover:bg-rose-50 hover:text-rose-600" title="Hapus pengguna">
                                                <svg class="size-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if ($users->hasPages())
        <div class="mt-5">
            {{ $users->links() }}
        </div>
    @endif

    <div class="mt-5 grid gap-4 sm:grid-cols-3">
        <div class="card p-4">
            <p class="text-xs font-semibold tracking-wide text-indigo-600 uppercase">Administrator</p>
            <p class="mt-1.5 text-sm text-slate-600">Akses penuh: kelola surat, lampiran, ekspor, dan akun pengguna.</p>
        </div>
        <div class="card p-4">
            <p class="text-xs font-semibold tracking-wide text-emerald-600 uppercase">Operator</p>
            <p class="mt-1.5 text-sm text-slate-600">Menambah dan mengubah surat beserta lampiran, tanpa hapus.</p>
        </div>
        <div class="card p-4">
            <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Pimpinan</p>
            <p class="mt-1.5 text-sm text-slate-600">Melihat arsip dan mengekspor laporan tanpa mengubah data.</p>
        </div>
    </div>
@endsection
