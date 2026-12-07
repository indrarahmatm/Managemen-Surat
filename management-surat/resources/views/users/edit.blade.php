@extends('layouts.app')

@section('title', 'Ubah Pengguna')
@section('subtitle', $user->name)

@section('content')
    <a href="{{ route('users.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-slate-800">
        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Kembali ke kelola pengguna
    </a>

    <div class="mt-4 max-w-2xl space-y-5">
        <div class="card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <h2 class="text-lg font-semibold text-slate-900">Data Pengguna</h2>
                <p class="mt-1 text-sm text-slate-500">Peran menentukan hak akses pengguna di aplikasi.</p>
            </div>

            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PUT')
                <div class="px-5 py-6 sm:px-6">
                    @include('users._form')
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-4 sm:px-6">
                    <a href="{{ route('users.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75 10.5 18l9-13.5" />
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <div class="card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <h2 class="text-lg font-semibold text-slate-900">Reset Kata Sandi</h2>
                <p class="mt-1 text-sm text-slate-500">Atur kata sandi baru untuk pengguna ini. Pengguna perlu masuk ulang dengan kata sandi baru.</p>
            </div>

            <form method="POST" action="{{ route('users.reset-password', $user) }}">
                @csrf
                <div class="grid gap-5 px-5 py-6 sm:grid-cols-2 sm:px-6">
                    <div>
                        <label for="reset_password" class="form-label">Kata Sandi Baru <span class="text-rose-500">*</span></label>
                        <input type="password" id="reset_password" name="password" required autocomplete="new-password"
                               placeholder="Minimal 8 karakter"
                               class="form-input @error('password') !border-rose-300 @enderror">
                        @error('password')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="reset_password_confirmation" class="form-label">Konfirmasi <span class="text-rose-500">*</span></label>
                        <input type="password" id="reset_password_confirmation" name="password_confirmation" required autocomplete="new-password"
                               placeholder="Ulangi kata sandi"
                               class="form-input">
                    </div>
                </div>

                <div class="flex items-center justify-end border-t border-slate-100 bg-slate-50/70 px-5 py-4 sm:px-6">
                    <button type="submit" class="btn-primary"
                            onclick="return confirm('Reset kata sandi {{ $user->name }}?');">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        Reset Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
