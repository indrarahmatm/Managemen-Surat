@extends('layouts.app')

@section('title', 'Ubah Kata Sandi')
@section('subtitle', 'Perbarui kata sandi akun Anda')

@section('content')
    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-slate-800">
        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Kembali ke dashboard
    </a>

    <div class="mt-4 max-w-xl">
        <div class="card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <h2 class="text-lg font-semibold text-slate-900">Ubah Kata Sandi</h2>
                <p class="mt-1 text-sm text-slate-500">Masukkan kata sandi saat ini lalu tentukan kata sandi baru.</p>
            </div>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')
                <div class="space-y-5 px-5 py-6 sm:px-6">
                    <div>
                        <label for="current_password" class="form-label">Kata Sandi Saat Ini <span class="text-rose-500">*</span></label>
                        <input type="password" id="current_password" name="current_password" required autocomplete="current-password"
                               class="form-input @error('current_password') !border-rose-300 @enderror">
                        @error('current_password')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="password" class="form-label">Kata Sandi Baru <span class="text-rose-500">*</span></label>
                        <input type="password" id="password" name="password" required autocomplete="new-password"
                               placeholder="Minimal 8 karakter"
                               class="form-input @error('password') !border-rose-300 @enderror">
                        @error('password')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                               placeholder="Ulangi kata sandi"
                               class="form-input">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-4 sm:px-6">
                    <button type="submit" class="btn-primary">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75 10.5 18l9-13.5" />
                        </svg>
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
