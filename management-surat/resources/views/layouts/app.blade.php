<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Management Surat</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#4f46e5">
    <script>
        (function () {
            const stored = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (stored === 'dark' || (!stored && prefersDark)) {
                document.documentElement.classList.add('dark');
            }

            if (localStorage.getItem('sidebar') === 'collapsed') {
                document.documentElement.dataset.sidebar = 'collapsed';
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $currentType = request()->route('type') ?? optional(request()->route('letter'))->type;
    $addType = in_array($currentType, ['keluar', 'masuk'], true) ? $currentType : 'keluar';
@endphp
<body class="min-h-full bg-slate-100 font-sans text-slate-800 antialiased">
    <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-slate-200 bg-white transition-[width] duration-200 ease-out lg:flex">
        <div class="sidebar-header flex h-16 items-center gap-3 border-b border-slate-100 px-5">
            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-sm">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                </svg>
            </span>
            <div class="sidebar-text leading-tight">
                <p class="text-sm font-semibold text-slate-900">Management Surat</p>
                <p class="text-xs text-slate-500">Arsip digital perusahaan</p>
            </div>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
            <p class="sidebar-section-title px-3 pb-2 text-xs font-semibold tracking-wide text-slate-400 uppercase">Menu</p>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                </svg>
                <span class="sidebar-text">Dashboard</span>
            </a>
            <a href="{{ route('letters.index', 'keluar') }}" class="nav-link {{ $currentType === 'keluar' ? 'nav-link-active' : '' }}">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.126A59.768 59.768 0 0 1 21.485 12 59.77 59.77 0 0 1 3.27 20.876L5.999 12Zm0 0h7.5" />
                </svg>
                <span class="sidebar-text">Surat Keluar</span>
            </a>
            <a href="{{ route('letters.index', 'masuk') }}" class="nav-link {{ $currentType === 'masuk' ? 'nav-link-active' : '' }}">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 3.75H6.912a2.25 2.25 0 0 0-2.15 1.588L2.35 13.177a2.25 2.25 0 0 0-.1.661V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 0 0-2.15-1.588H15M2.25 13.5h3.86a2.25 2.25 0 0 1 2.012 1.244l.256.512a2.25 2.25 0 0 0 2.013 1.244h3.218a2.25 2.25 0 0 0 2.013-1.244l.256-.512a2.25 2.25 0 0 1 2.013-1.244h3.859" />
                </svg>
                <span class="sidebar-text">Surat Masuk</span>
            </a>

                            <p class="sidebar-section-title px-3 pt-5 pb-2 text-xs font-semibold tracking-wide text-slate-400 uppercase">Status Surat Masuk</p>
            <div class="space-y-1 px-3 text-sm">
                <a href="{{ route('letters.index', ['type' => 'masuk', 'status' => 'baru']) }}" title="Baru" class="sidebar-status-link flex items-center justify-between rounded-lg px-2 py-1.5 text-slate-600 hover:bg-slate-50">
                    <span class="flex items-center gap-2"><span class="size-2 rounded-full bg-amber-400"></span><span class="sidebar-text">Baru</span></span>
                    <span class="sidebar-status-count text-xs font-semibold text-slate-400">{{ \App\Models\Letter::ofType('masuk')->where('status', 'baru')->count() }}</span>
                </a>
                <a href="{{ route('letters.index', ['type' => 'masuk', 'status' => 'diproses']) }}" title="Diproses" class="sidebar-status-link flex items-center justify-between rounded-lg px-2 py-1.5 text-slate-600 hover:bg-slate-50">
                    <span class="flex items-center gap-2"><span class="size-2 rounded-full bg-indigo-400"></span><span class="sidebar-text">Diproses</span></span>
                    <span class="sidebar-status-count text-xs font-semibold text-slate-400">{{ \App\Models\Letter::ofType('masuk')->where('status', 'diproses')->count() }}</span>
                </a>
                <a href="{{ route('letters.index', ['type' => 'masuk', 'status' => 'selesai']) }}" title="Selesai" class="sidebar-status-link flex items-center justify-between rounded-lg px-2 py-1.5 text-slate-600 hover:bg-slate-50">
                    <span class="flex items-center gap-2"><span class="size-2 rounded-full bg-emerald-400"></span><span class="sidebar-text">Selesai</span></span>
                    <span class="sidebar-status-count text-xs font-semibold text-slate-400">{{ \App\Models\Letter::ofType('masuk')->where('status', 'selesai')->count() }}</span>
                </a>
            </div>

            <p class="sidebar-section-title px-3 pt-5 pb-2 text-xs font-semibold tracking-wide text-slate-400 uppercase">Pengaturan</p>
            <a href="{{ route('password.edit') }}" class="nav-link {{ request()->routeIs('password.edit') ? 'nav-link-active' : '' }}">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                </svg>
                <span class="sidebar-text">Kata Sandi</span>
            </a>
            @if (auth()->user()->canManageApiToken())
            <a href="{{ route('api-token.edit') }}" class="nav-link {{ request()->routeIs('api-token.*') ? 'nav-link-active' : '' }}">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5" />
                </svg>
                <span class="sidebar-text">Token API</span>
            </a>
            @endif
            @if (auth()->user()->canManageUsers())
                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'nav-link-active' : '' }}">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                    <span class="sidebar-text">Kelola Pengguna</span>
                </a>
            @endif
            @if (auth()->user()->canDeleteLetters())
                <a href="{{ route('letters.trash') }}" class="nav-link {{ request()->routeIs('letters.trash') ? 'nav-link-active' : '' }}">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />                    </svg>
                    <span class="sidebar-text">Sampah</span>
                </a>
            @endif
            @if (auth()->user()->canViewActivity())
                <a href="{{ route('activity.index') }}" class="nav-link {{ request()->routeIs('activity.*') ? 'nav-link-active' : '' }}">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />                    </svg>
                    <span class="sidebar-text">Log Aktivitas</span>
                </a>
            @endif
            @if (auth()->user()->canBackup())
                <a href="{{ route('backup.download') }}" class="nav-link">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />                    </svg>
                    <span class="sidebar-text">Backup DB</span>
                </a>
            @endif
        </nav>

        <div class="border-t border-slate-100 p-4">
            @if (auth()->user()->canCreateLetters())
                <div class="sidebar-footer rounded-xl bg-slate-50 p-3">
                    <p class="text-xs font-semibold text-slate-700">Butuh surat baru?</p>
                    <p class="mt-0.5 text-xs text-slate-500">Catat surat keluar dan masuk di satu tempat.</p>
                    <a href="{{ route('letters.create', $addType) }}" class="mt-2.5 inline-flex text-xs font-semibold text-indigo-600 hover:text-indigo-700">
                        Tambah data &rarr;
                    </a>
                </div>
            @else
                <div class="sidebar-footer rounded-xl bg-slate-50 p-3">
                    <p class="text-xs font-semibold text-slate-700">Mode lihat saja</p>
                    <p class="mt-0.5 text-xs text-slate-500">Akun Pimpinan dapat melihat dan mengekspor arsip surat.</p>
                </div>
            @endif
        </div>
    </aside>

    <div id="app-content" class="flex min-h-screen flex-col transition-[padding] duration-200 ease-out lg:pl-64">
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/85 backdrop-blur">
            <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" onclick="toggleSidebar()" class="hidden rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 lg:inline-flex" title="Ciutkan / lebarkan menu samping" aria-label="Ciutkan atau lebarkan menu samping" aria-controls="app-sidebar" aria-expanded="true" id="sidebar-toggle">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                        </svg>
                    </button>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-indigo-600 text-white lg:hidden">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <h1 class="truncate text-base font-semibold text-slate-900">@yield('title', 'Dashboard')</h1>
                        <p class="hidden text-xs text-slate-500 sm:block">@yield('subtitle', 'Kelola arsip surat perusahaan')</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 sm:gap-3">
                    <span class="hidden items-center gap-1.5 text-xs font-medium text-slate-500 md:flex">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                        {{ now()->locale('id')->translatedFormat('d F Y') }}
                    </span>
                    @if (auth()->user()->canCreateLetters())
                        <a href="{{ route('letters.create', $addType) }}" class="btn-primary !px-3.5 !py-2 text-xs sm:text-sm">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span class="hidden sm:inline">Tambah Surat</span>
                            <span class="sm:hidden">Tambah</span>
                        </a>
                    @endif

                    <div class="flex items-center gap-2 border-l border-slate-200 pl-2 sm:gap-2.5 sm:pl-3">
                        <div class="hidden min-w-0 text-right md:block">
                            <p class="max-w-[9rem] truncate text-xs font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-slate-500">{{ auth()->user()->roleLabel() }}</p>
                        </div>
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-semibold text-indigo-700 ring-2 ring-white" title="{{ auth()->user()->name }} · {{ auth()->user()->roleLabel() }}">
                            {{ auth()->user()->initials() }}
                        </span>
                        <button type="button" onclick="toggleTheme()" class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" title="Ganti tema">
                            <svg class="size-5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                            </svg>
                            <svg class="hidden size-5 dark:block" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                            </svg>
                        </button>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-rose-600" title="Keluar dari aplikasi">
                                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-7.5A2.25 2.25 0 0 0 3.75 5.25v13.5A2.25 2.25 0 0 0 6 21h7.5a2.25 2.25 0 0 0 2.25-2.25V15M12 9l3 3m0 0-3 3m3-3H2.25" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <nav class="flex gap-1 overflow-x-auto border-t border-slate-100 px-4 py-2 sm:px-6 lg:hidden">
                <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-1.5 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600' }}">Dashboard</a>
                <a href="{{ route('letters.index', 'keluar') }}" class="rounded-lg px-3 py-1.5 text-sm font-medium {{ $currentType === 'keluar' ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600' }}">Surat Keluar</a>
                <a href="{{ route('letters.index', 'masuk') }}" class="rounded-lg px-3 py-1.5 text-sm font-medium {{ $currentType === 'masuk' ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600' }}">Surat Masuk</a>
            </nav>
        </header>

        <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            @if (session('success'))
                <div id="flash-message" class="mb-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    <svg class="mt-0.5 size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <svg class="mt-0.5 size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                    <p class="font-medium">{{ session('error') }}</p>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-slate-200 px-4 py-4 text-center text-xs text-slate-400 sm:px-6 lg:px-8">
            Management Surat · {{ now()->year }} · Arsip digital surat keluar &amp; masuk
        </footer>
    </div>

    <script>
        const flash = document.getElementById('flash-message');
        if (flash) {
            setTimeout(() => {
                flash.classList.add('transition', 'opacity-0');
                setTimeout(() => flash.remove(), 500);
            }, 4000);
        }
    </script>
    @stack('scripts')
    <script>
        function toggleTheme() {
            const html = document.documentElement;
            html.classList.toggle('dark');
            localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
        }

        function syncSidebarToggle() {
            const button = document.getElementById('sidebar-toggle');
            if (button) {
                button.setAttribute('aria-expanded', document.documentElement.dataset.sidebar === 'collapsed' ? 'false' : 'true');
            }
        }

        function toggleSidebar() {
            const html = document.documentElement;
            const collapse = html.dataset.sidebar !== 'collapsed';
            if (collapse) {
                html.dataset.sidebar = 'collapsed';
            } else {
                delete html.dataset.sidebar;
            }
            localStorage.setItem('sidebar', collapse ? 'collapsed' : 'expanded');
            syncSidebarToggle();
        }

        syncSidebarToggle();
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        }
    </script>
</body>
</html>
