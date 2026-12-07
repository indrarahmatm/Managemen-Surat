<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Management Surat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-100 font-sans text-slate-800 antialiased">
    <div class="flex min-h-screen">
        <section class="relative hidden w-1/2 flex-col justify-between overflow-hidden bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 p-10 text-white lg:flex">
            <div class="absolute -top-24 -left-16 size-72 rounded-full bg-white/10"></div>
            <div class="absolute -right-20 bottom-10 size-96 rounded-full bg-white/5"></div>

            <div class="relative flex items-center gap-3">
                <span class="flex size-11 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/25 ring-inset">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                    </svg>
                </span>
                <div>
                    <p class="font-semibold">Management Surat</p>
                    <p class="text-xs text-indigo-200">Arsip digital perusahaan</p>
                </div>
            </div>

            <div class="relative max-w-md">
                <h2 class="text-3xl leading-tight font-semibold">Satu tempat untuk seluruh surat perusahaan.</h2>
                <p class="mt-3 text-sm leading-relaxed text-indigo-100">
                    Catat surat keluar dan masuk, lampirkan dokumen PDF, pantau status, dan ekspor laporan kapan saja.
                </p>
                <ul class="mt-8 space-y-3 text-sm text-indigo-100">
                    <li class="flex items-center gap-3">
                        <span class="flex size-6 items-center justify-center rounded-full bg-white/15">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75 10.5 18l9-13.5" /></svg>
                        </span>
                        Arsip surat keluar &amp; masuk terpusat
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex size-6 items-center justify-center rounded-full bg-white/15">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75 10.5 18l9-13.5" /></svg>
                        </span>
                        Hak akses sesuai peran pengguna
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex size-6 items-center justify-center rounded-full bg-white/15">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75 10.5 18l9-13.5" /></svg>
                        </span>
                        Ekspor daftar surat ke Excel &amp; PDF
                    </li>
                </ul>
            </div>

            <p class="relative text-xs text-indigo-200/80">&copy; {{ now()->year }} Management Surat</p>
        </section>

        <section class="flex flex-1 items-center justify-center px-4 py-10 sm:px-6">
            <div class="w-full max-w-md">
                <div class="mb-6 flex items-center gap-3 lg:hidden">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-indigo-600 text-white">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Management Surat</p>
                        <p class="text-xs text-slate-500">Arsip digital perusahaan</p>
                    </div>
                </div>

                <div class="card p-6 sm:p-8">
                    <h1 class="text-xl font-semibold tracking-tight text-slate-900">Masuk ke akun Anda</h1>
                    <p class="mt-1 text-sm text-slate-500">Gunakan email dan kata sandi yang terdaftar.</p>

                    @if (session('success'))
                        <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                        @csrf
                        <div>
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                   placeholder="nama@perusahaan.com"
                                   class="form-input @error('email') !border-rose-300 @enderror">
                        </div>

                        <div>
                            <label for="password" class="form-label">Kata Sandi</label>
                            <input type="password" id="password" name="password" required autocomplete="current-password"
                                   placeholder="••••••••"
                                   class="form-input @error('password') !border-rose-300 @enderror">
                        </div>

                        <label class="flex items-center gap-2.5 text-sm text-slate-600">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                                   class="size-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            Ingat saya
                        </label>

                        <button type="submit" class="btn-primary w-full">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-7.5A2.25 2.25 0 0 0 3.75 5.25v13.5A2.25 2.25 0 0 0 6 21h7.5a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            Masuk
                        </button>
                    </form>
                </div>

                @unless (app()->environment('production'))
                    <div class="mt-4 rounded-2xl border border-slate-200 bg-white/70 p-4">
                        <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Akun demo</p>
                    <ul class="mt-2.5 space-y-1.5 text-xs text-slate-600">
                        <li class="flex items-center justify-between gap-2"><span>admin@surat.test</span><span class="font-medium text-indigo-600">Administrator</span></li>
                        <li class="flex items-center justify-between gap-2"><span>operator@surat.test</span><span class="font-medium text-emerald-600">Operator</span></li>
                        <li class="flex items-center justify-between gap-2"><span>viewer@surat.test</span><span class="font-medium text-slate-500">Pimpinan</span></li>
                    </ul>
                    <p class="mt-2 text-xs text-slate-400">Kata sandi semua akun: <span class="font-mono font-medium text-slate-600">password</span></p>
                    </div>
                @endunless
            </div>
        </section>
    </div>
</body>
</html>
