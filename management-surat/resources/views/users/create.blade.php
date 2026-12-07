@extends('layouts.app')

@section('title', 'Tambah Pengguna')
@section('subtitle', 'Buat akun baru dan tentukan perannya')

@section('content')
    <a href="{{ route('users.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-slate-800">
        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Kembali ke kelola pengguna
    </a>

    <div class="mt-4 max-w-2xl">
        <div class="card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <h2 class="text-lg font-semibold text-slate-900">Tambah Pengguna</h2>
                <p class="mt-1 text-sm text-slate-500">Akun langsung aktif dan dapat digunakan untuk masuk.</p>
            </div>

            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                <div class="px-5 py-6 sm:px-6">
                    @include('users._form')
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-4 sm:px-6">
                    <a href="{{ route('users.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75 10.5 18l9-13.5" />
                        </svg>
                        Simpan Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
