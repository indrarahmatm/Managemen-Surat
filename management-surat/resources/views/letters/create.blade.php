@extends('layouts.app')

@php
    $isMasuk = $type === 'masuk';
    $typeLabel = $isMasuk ? 'Surat Masuk' : 'Surat Keluar';
@endphp

@section('title', 'Tambah ' . $typeLabel)
@section('subtitle', 'Catat surat baru ke dalam arsip')

@section('content')
    <a href="{{ route('letters.index', $type) }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-slate-800">
        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Kembali ke {{ $typeLabel }}
    </a>

    <div class="mt-4 max-w-3xl">
        <div class="card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <h2 class="text-lg font-semibold text-slate-900">Tambah {{ $typeLabel }}</h2>
                <p class="mt-1 text-sm text-slate-500">Isi data surat dengan lengkap. Kolom bertanda <span class="text-rose-500">*</span> wajib diisi.</p>
            </div>

            <form method="POST" action="{{ route('letters.store', $type) }}" enctype="multipart/form-data">
                @csrf
                <div class="px-5 py-6 sm:px-6">
                    @include('letters._form')
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-4 sm:px-6">
                    <a href="{{ route('letters.index', $type) }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75 10.5 18l9-13.5" />
                        </svg>
                        Simpan Surat
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
