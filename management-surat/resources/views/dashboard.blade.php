@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan arsip surat perusahaan')

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-500 via-indigo-600 to-violet-700 px-6 py-8 text-white shadow-xl shadow-indigo-900/20 sm:px-8 sm:py-10">
        <div class="absolute -top-20 -right-16 size-72 rounded-full bg-white/10 blur-2xl"></div>
        <div class="absolute -bottom-24 right-32 size-56 rounded-full bg-violet-400/20 blur-2xl"></div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="text-sm font-medium text-indigo-100">Selamat datang kembali</p>
                <h2 class="mt-1 text-3xl font-bold tracking-tight sm:text-4xl">{{ auth()->user()->name }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-indigo-100/90">
                    Kelola surat keluar dan surat masuk perusahaan dalam satu arsip digital. Pantau status, lampiran, dan aktivitas terbaru dari satu tempat.
                </p>
            </div>

            @if (auth()->user()->canCreateLetters())
                <div class="flex flex-wrap gap-2.5">
                    <a href="{{ route('letters.create', 'keluar') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-indigo-700 shadow-sm transition hover:bg-indigo-50">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        Surat Keluar
                    </a>
                    <a href="{{ route('letters.create', 'masuk') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/25 ring-inset transition hover:bg-white/25">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        Surat Masuk
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- KPI cards --}}
    <section class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @php
            $kpis = [
                ['label' => 'Total Surat', 'value' => $total, 'hint' => 'Seluruh arsip', 'color' => 'from-slate-500 to-slate-700', 'icon' => 'M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z'],
                ['label' => 'Surat Keluar', 'value' => $totalKeluar, 'hint' => 'Terkirim & draft', 'color' => 'from-indigo-500 to-indigo-700', 'icon' => 'M6 12 3.269 3.126A59.768 59.768 0 0 1 21.485 12 59.77 59.77 0 0 1 3.27 20.876L5.999 12Zm0 0h7.5'],
                ['label' => 'Surat Masuk', 'value' => $totalMasuk, 'hint' => 'Perlu ditindaklanjuti', 'color' => 'from-emerald-500 to-emerald-700', 'icon' => 'M9 3.75H6.912a2.25 2.25 0 0 0-2.15 1.588L2.35 13.177a2.25 2.25 0 0 0-.1.661V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 0 0-2.15-1.588H15M2.25 13.5h3.86a2.25 2.25 0 0 1 2.012 1.244l.256.512a2.25 2.25 0 0 0 2.013 1.244h3.218a2.25 2.25 0 0 0 2.013-1.244l.256-.512a2.25 2.25 0 0 1 2.013-1.244h3.859'],
                ['label' => 'Bulan Ini', 'value' => $bulanIni, 'hint' => 'Surat tercatat', 'color' => 'from-amber-500 to-amber-600', 'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5'],
            ];
        @endphp

        @foreach ($kpis as $kpi)
            <div class="card group p-5 transition hover:-translate-y-0.5 hover:shadow-lg">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">{{ $kpi['label'] }}</p>
                        <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $kpi['value'] }}</p>
                    </div>
                    <span class="flex size-11 items-center justify-center rounded-2xl bg-gradient-to-br {{ $kpi['color'] }} text-white shadow-sm">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $kpi['icon'] }}" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-xs text-slate-400">{{ $kpi['hint'] }}</p>
            </div>
        @endforeach
    </section>

    {{-- Analytics + status --}}
    <section class="mt-6 grid gap-5 lg:grid-cols-5">
        <div class="card p-6 lg:col-span-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Tren Surat</h2>
                    <p class="text-xs text-slate-500">6 bulan terakhir (keluar vs masuk)</p>
                </div>
                <div class="flex items-center gap-3 text-xs text-slate-500">
                    <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-full bg-indigo-500"></span>Keluar</span>
                    <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-full bg-emerald-500"></span>Masuk</span>
                </div>
            </div>

            <div class="mt-6 flex h-44 items-end justify-between gap-3">
                @foreach ($monthly as $m)
                    @php
                        $max = max(1, collect($monthly)->max(fn ($x) => max($x['keluar'], $x['masuk'])));
                        $hOut = max(4, round(($m['keluar'] / $max) * 140));
                        $hIn = max(4, round(($m['masuk'] / $max) * 140));
                    @endphp
                    <div class="flex flex-1 flex-col items-center gap-2">
                        <div class="flex w-full items-end justify-center gap-1.5">
                            <div class="w-3 rounded-t-lg bg-gradient-to-t from-indigo-600 to-indigo-400 transition hover:from-indigo-700" style="height: {{ $hOut }}px" title="Keluar: {{ $m['keluar'] }}"></div>
                            <div class="w-3 rounded-t-lg bg-gradient-to-t from-emerald-600 to-emerald-400 transition hover:from-emerald-700" style="height: {{ $hIn }}px" title="Masuk: {{ $m['masuk'] }}"></div>
                        </div>
                        <span class="text-[11px] font-medium text-slate-400">{{ $m['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card p-6 lg:col-span-2">
            <h2 class="text-base font-semibold text-slate-900">Status Surat Masuk</h2>
            <p class="text-xs text-slate-500">Distribusi status saat ini</p>

            <div class="mt-5 space-y-4">
                @php
                    $statusItems = [
                        ['label' => 'Baru', 'value' => $statusCounts['baru'], 'color' => 'bg-amber-400', 'text' => 'text-amber-600'],
                        ['label' => 'Diproses', 'value' => $statusCounts['diproses'], 'color' => 'bg-indigo-500', 'text' => 'text-indigo-600'],
                        ['label' => 'Selesai', 'value' => $statusCounts['selesai'], 'color' => 'bg-emerald-500', 'text' => 'text-emerald-600'],
                    ];
                    $statusTotal = max(1, array_sum(array_column($statusItems, 'value')));
                @endphp
                @foreach ($statusItems as $item)
                    <div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="flex items-center gap-2 font-medium text-slate-700">
                                <span class="size-2.5 rounded-full {{ $item['color'] }}"></span>
                                {{ $item['label'] }}
                            </span>
                            <span class="font-semibold text-slate-900">{{ $item['value'] }}</span>
                        </div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full {{ $item['color'] }}" style="width: {{ round(($item['value'] / $statusTotal) * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 rounded-2xl bg-slate-50 p-4">
                <p class="text-xs font-medium text-slate-500">Total surat masuk</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $totalMasuk }}</p>
            </div>
        </div>
    </section>

    {{-- Recent letters --}}
    <section class="mt-6 grid gap-5 xl:grid-cols-2">
        @foreach ([
            ['type' => 'keluar', 'title' => 'Surat Keluar Terbaru', 'letters' => $recentKeluar, 'accent' => 'indigo'],
            ['type' => 'masuk', 'title' => 'Surat Masuk Terbaru', 'letters' => $recentMasuk, 'accent' => 'emerald'],
        ] as $section)
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">{{ $section['title'] }}</h2>
                        <p class="text-xs text-slate-500">5 surat dengan tanggal terbaru</p>
                    </div>
                    <a href="{{ route('letters.index', $section['type']) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Lihat semua &rarr;</a>
                </div>

                @if ($section['letters']->isEmpty())
                    <div class="px-6 py-12 text-center">
                        <p class="text-sm font-medium text-slate-700">Belum ada surat</p>
                        <p class="mt-1 text-xs text-slate-500">Tambahkan surat pertama Anda.</p>
                    </div>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($section['letters'] as $letter)
                            <li>
                                <a href="{{ route('letters.show', $letter) }}" class="flex items-center gap-4 px-6 py-4 transition hover:bg-slate-50">
                                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-{{ $section['accent'] }}-50 text-sm font-bold text-{{ $section['accent'] }}-600">
                                        {{ strtoupper(substr($letter->nomor_surat, 0, 2)) }}
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-slate-900">{{ $letter->perihal }}</p>
                                        <p class="mt-0.5 truncate text-xs text-slate-500">{{ $letter->party() }} · {{ $letter->nomor_surat }}</p>
                                    </div>
                                    <div class="flex shrink-0 flex-col items-end gap-1.5">
                                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-medium ring-1 ring-inset {{ $letter->statusClasses() }}">{{ $letter->statusLabel() }}</span>
                                        <span class="text-[11px] text-slate-400">{{ $letter->tanggal->locale('id')->translatedFormat('d M Y') }}</span>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    </section>

    {{-- Recent activity --}}
    <section class="mt-6 card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Aktivitas Terbaru</h2>
                <p class="text-xs text-slate-500">Perubahan data surat terakhir</p>
            </div>
            <a href="{{ route('activity.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Lihat semua &rarr;</a>
        </div>

        @if ($recentActivities->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-slate-500">Belum ada aktivitas.</p>
        @else
            <ul class="divide-y divide-slate-100">
                @foreach ($recentActivities as $log)
                    <li class="flex items-center gap-4 px-6 py-3.5">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-xs font-semibold text-indigo-700">
                            {{ $log->user?->initials() ?? 'S' }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-slate-900">{{ $log->description }}</p>
                            <p class="text-xs text-slate-500">{{ $log->user?->name ?? 'Sistem' }} · {{ $log->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600">{{ $log->action }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
EOF
echo done