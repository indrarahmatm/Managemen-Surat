@extends('layouts.app')

@section('title', 'Token API')
@section('subtitle', 'Akses data surat melalui API')

@section('content')
    <div class="card max-w-2xl p-6">
        <h2 class="text-lg font-semibold text-slate-900">Token API</h2>
        <p class="mt-1 text-sm text-slate-500">Gunakan token ini pada header <code>Authorization: Bearer &lt;token&gt;</code> untuk endpoint <code>/api/letters</code>.</p>

        @if (session('token'))
            <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                Token baru (salin sekarang, tidak akan ditampilkan lagi):<br>
                <span class="font-mono font-medium break-all">{{ session('token') }}</span>
            </div>
        @endif

        @if (session('success'))
            <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="mt-5 flex gap-3">
            <form method="POST" action="{{ route('api-token.store') }}">
                @csrf
                <button type="submit" class="btn-primary">Generate / Regenerate Token</button>
            </form>

            @if ($hasToken)
                <form method="POST" action="{{ route('api-token.destroy') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">Cabut Token</button>
                </form>
            @endif
        </div>

        <p class="mt-4 text-xs text-slate-400">Status token: {{ $hasToken ? 'Aktif' : 'Belum dibuat' }}</p>
    </div>
@endsection
