@extends('layouts.app')

@php
    $isMasuk = $type === 'masuk';
    $partyLabel = $isMasuk ? 'Pengirim' : 'Tujuan';
    $canUpdate = auth()->user()->canUpdateLetters();
    $canDelete = auth()->user()->canDeleteLetters();
    $canBulk = $canUpdate || $canDelete;
    $exportQuery = array_filter(
        ['type' => $type, 'q' => request('q'), 'status' => request('status'), 'from' => request('from'), 'to' => request('to')],
        fn ($value) => filled($value)
    );
@endphp

@section('title', $isMasuk ? 'Surat Masuk' : 'Surat Keluar')
@section('subtitle', $isMasuk ? 'Arsip surat yang diterima perusahaan' : 'Arsip surat yang dikirim perusahaan')

@section('content')
    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm text-slate-500">Arsip surat</p>
            <h2 class="mt-0.5 text-2xl font-semibold tracking-tight text-slate-900">{{ $isMasuk ? 'Surat Masuk' : 'Surat Keluar' }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $letters->total() }} surat ditemukan{{ request('q') ? ' untuk "'.request('q').'"' : '' }}.</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <details class="group relative">
                <summary class="btn-secondary w-full cursor-pointer list-none sm:w-auto">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    Ekspor
                    <svg class="size-4 text-slate-400 transition group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </summary>
                <div class="card absolute right-0 z-20 mt-2 w-56 p-1.5">
                    <a href="{{ route('letters.export.excel', $exportQuery) }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
                        <span class="flex size-7 items-center justify-center rounded-md bg-emerald-50 text-emerald-600">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                        </span>
                        <span class="flex-1">
                            <span class="block font-medium">Excel (.xlsx)</span>
                            <span class="block text-xs text-slate-400">Data sesuai filter aktif</span>
                        </span>
                    </a>
                    <a href="{{ route('letters.export.pdf', $exportQuery) }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
                        <span class="flex size-7 items-center justify-center rounded-md bg-rose-50 text-rose-600">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                        </span>
                        <span class="flex-1">
                            <span class="block font-medium">PDF (.pdf)</span>
                            <span class="block text-xs text-slate-400">Siap cetak</span>
                        </span>
                    </a>
                </div>
            </details>

            @if (auth()->user()->canCreateLetters())
                <a href="{{ route('letters.create', $type) }}" class="btn-primary w-full sm:w-auto">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Surat
                </a>
            @endif
        </div>
    </div>

    <form method="GET" action="{{ route('letters.index', $type) }}" class="card flex flex-col gap-3 p-3.5 sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <svg class="size-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </span>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor, perihal, {{ strtolower($partyLabel) }}, alamat, keterangan, lampiran..."
                   class="form-input pl-10">
        </div>
        <div class="flex gap-3">
            <select name="status" class="form-input sm:w-44">
                <option value="">Semua status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ \App\Models\Letter::STATUSES[$status] }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-secondary shrink-0">Filter</button>
            <input type="date" name="from" value="{{ request('from') }}" class="form-input sm:w-36" title="Dari tanggal">
            <input type="date" name="to" value="{{ request('to') }}" class="form-input sm:w-36" title="Sampai tanggal">
            @if (request()->hasAny(['q', 'status', 'from', 'to']))
                <a href="{{ route('letters.index', $type) }}" class="btn-secondary shrink-0" title="Reset filter">Reset</a>
            @endif
        </div>
        <div class="flex gap-3 md:hidden">
            <select name="sort" class="form-input flex-1" aria-label="Urutkan tabel">
                <option value="tanggal" @selected($sort === 'tanggal')>Tanggal</option>
                <option value="nomor_surat" @selected($sort === 'nomor_surat')>Nomor surat</option>
                <option value="perihal" @selected($sort === 'perihal')>Perihal</option>
                <option value="party" @selected($sort === 'party')>{{ $partyLabel }}</option>
                <option value="alamat" @selected($sort === 'alamat')>Alamat</option>
                <option value="status" @selected($sort === 'status')>Status</option>
            </select>
            <select name="dir" class="form-input w-32" aria-label="Arah urutan">
                <option value="desc" @selected($dir === 'desc')>Menurun</option>
                <option value="asc" @selected($dir === 'asc')>Menaik</option>
            </select>
        </div>
    </form>

    @if (auth()->user()->canImportLetters())
        <details class="card mt-4 p-3.5">
            <summary class="cursor-pointer text-sm font-medium text-slate-700">Impor surat dari CSV</summary>
            <form method="POST" action="{{ route('letters.import', $type) }}" enctype="multipart/form-data" class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center">
                @csrf
                <input type="file" name="file" accept=".csv,.txt" required class="form-input flex-1">
                <button type="submit" class="btn-primary shrink-0">Impor</button>
            </form>
            <p class="mt-2 text-xs text-slate-400">Header kolom: nomor_surat, tanggal, perihal, {{ $isMasuk ? 'pengirim' : 'tujuan' }}, alamat, status, keterangan.</p>
        </details>
    @endif

    <form method="POST" action="{{ route('letters.bulk', $type) }}" class="card mt-4 overflow-hidden">
        @csrf
        @if ($canBulk)
            <div class="hidden flex-col gap-2 border-b border-slate-100 bg-slate-50/60 px-4 py-3 md:flex md:flex-row md:items-center md:gap-3">
                <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                    <input type="checkbox" id="bulk-select-all" class="size-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    Pilih semua
                </label>
                <span id="bulk-count" class="text-xs text-slate-400">0 dipilih</span>
                <div class="flex flex-1 flex-wrap items-center gap-2 md:justify-end">
                    <select name="action" id="bulk-action" class="form-input md:w-44">
                        @if ($canUpdate)
                            <option value="status">Ubah status</option>
                        @endif
                        @if ($canDelete)
                            <option value="delete">Hapus (ke sampah)</option>
                        @endif
                    </select>
                    @if ($canUpdate)
                        <select name="status" id="bulk-status" class="form-input md:w-40">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}">{{ \App\Models\Letter::STATUSES[$status] }}</option>
                            @endforeach
                        </select>
                    @endif
                    <button type="submit" class="btn-primary" id="bulk-submit" disabled>Terapkan</button>
                </div>
            </div>
        @endif

        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-slate-100">
                <thead>
                    <tr>
                        @if ($canBulk)
                            <th class="table-head w-10"><span class="sr-only">Pilih</span></th>
                        @endif
                        <x-sort-th column="nomor_surat" label="No Surat" :type="$type" :sort="$sort" :dir="$dir" />
                        <x-sort-th column="perihal" label="Perihal" :type="$type" :sort="$sort" :dir="$dir" />
                        <x-sort-th column="party" :label="$partyLabel" :type="$type" :sort="$sort" :dir="$dir" />
                        <x-sort-th column="alamat" label="Alamat" :type="$type" :sort="$sort" :dir="$dir" />
                        <x-sort-th column="tanggal" label="Tanggal" :type="$type" :sort="$sort" :dir="$dir" />
                        <x-sort-th column="status" label="Status" :type="$type" :sort="$sort" :dir="$dir" />
                        <th class="table-head text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($letters as $letter)
                        <tr class="transition hover:bg-slate-50/80">
                            @if ($canBulk)
                                <td class="table-cell w-10">
                                    <input type="checkbox" name="ids[]" value="{{ $letter->id }}" class="bulk-checkbox size-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" aria-label="Pilih surat {{ $letter->nomor_surat }}">
                                </td>
                            @endif
                            <td class="table-cell whitespace-nowrap">
                                <a href="{{ route('letters.show', $letter) }}" class="font-medium text-slate-900 hover:text-indigo-600">{{ $letter->nomor_surat }}</a>
                            </td>
                            <td class="table-cell max-w-xs">
                                <p class="truncate font-medium text-slate-800">{{ $letter->perihal }}</p>
                            </td>
                            <td class="table-cell max-w-[14rem]">
                                <p class="truncate">{{ $letter->party() }}</p>
                            </td>
                            <td class="table-cell max-w-[12rem]">
                                <p class="truncate text-slate-500">{{ $letter->alamat ?: '—' }}</p>
                            </td>
                            <td class="table-cell whitespace-nowrap text-slate-500">{{ $letter->tanggal->locale('id')->translatedFormat('d M Y') }}</td>
                            <td class="table-cell whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $letter->statusClasses() }}">
                                    <span class="size-1.5 rounded-full bg-current opacity-70"></span>
                                    {{ $letter->statusLabel() }}
                                </span>
                            </td>
                            <td class="table-cell whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('letters.show', $letter) }}" class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" title="Lihat detail">
                                        <svg class="size-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                    </a>
                                    @if (auth()->user()->canUpdateLetters())
                                        <a href="{{ route('letters.edit', $letter) }}" class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" title="Ubah">
                                            <svg class="size-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.862 4.487Zm0 0L19.5 7.125" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $canBulk ? 8 : 7 }}" class="px-4 py-16 text-center">
                                <svg class="mx-auto size-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m6 4.125 2.25 2.25m0 0 2.25 2.25M12 13.875l2.25-2.25M12 13.875l-2.25 2.25M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                </svg>
                                <p class="mt-3 text-sm font-medium text-slate-700">Surat tidak ditemukan</p>
                                <p class="mt-1 text-sm text-slate-500">Coba ubah kata kunci atau tambahkan surat baru.</p>
                                @if (auth()->user()->canCreateLetters())
                                    <a href="{{ route('letters.create', $type) }}" class="btn-primary mt-4">Tambah Surat</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="divide-y divide-slate-100 md:hidden">
            @forelse ($letters as $letter)
                <a href="{{ route('letters.show', $letter) }}" class="block px-4 py-4 transition active:bg-slate-50">
                    <div class="flex items-start justify-between gap-3">
                        <p class="text-xs font-medium text-slate-500">{{ $letter->nomor_surat }}</p>
                        <span class="inline-flex shrink-0 items-center rounded-full px-2 py-0.5 text-[11px] font-medium ring-1 ring-inset {{ $letter->statusClasses() }}">{{ $letter->statusLabel() }}</span>
                    </div>
                    <p class="mt-1 text-sm font-semibold text-slate-900">{{ $letter->perihal }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $partyLabel }}: {{ $letter->party() }}</p>
                    <div class="mt-2 flex items-center justify-between text-xs text-slate-400">
                        <span class="truncate">{{ $letter->alamat ?: '—' }}</span>
                        <span class="shrink-0">{{ $letter->tanggal->locale('id')->translatedFormat('d M Y') }}</span>
                    </div>
                </a>
            @empty
                <div class="px-4 py-12 text-center">
                    <p class="text-sm font-medium text-slate-700">Surat tidak ditemukan</p>
                    <p class="mt-1 text-sm text-slate-500">Coba ubah kata kunci atau tambahkan surat baru.</p>
                    @if (auth()->user()->canCreateLetters())
                        <a href="{{ route('letters.create', $type) }}" class="btn-primary mt-4">Tambah Surat</a>
                    @endif
                </div>
            @endforelse
        </div>
    </form>

    @if ($letters->hasPages())
        <div class="mt-5">
            {{ $letters->links('pagination.app') }}
        </div>
    @endif
@endsection

@if ($canBulk)
    @push('scripts')
        <script>
            (function () {
                const selectAll = document.getElementById('bulk-select-all');
                const boxes = Array.from(document.querySelectorAll('.bulk-checkbox'));
                const count = document.getElementById('bulk-count');
                const submit = document.getElementById('bulk-submit');
                const action = document.getElementById('bulk-action');
                const status = document.getElementById('bulk-status');
                const form = submit.closest('form');

                function refresh() {
                    const selected = boxes.filter((box) => box.checked).length;
                    count.textContent = selected + ' dipilih';
                    submit.disabled = selected === 0;
                    if (selectAll) {
                        selectAll.checked = boxes.length > 0 && selected === boxes.length;
                    }
                    submit.textContent = action.value === 'delete' && selected > 0 ? 'Hapus ' + selected : 'Terapkan';
                }

                boxes.forEach((box) => box.addEventListener('change', refresh));

                if (selectAll) {
                    selectAll.addEventListener('change', function () {
                        boxes.forEach((box) => { box.checked = selectAll.checked; });
                        refresh();
                    });
                }

                if (status && action) {
                    action.addEventListener('change', function () {
                        const deleting = action.value === 'delete';
                        status.disabled = deleting;
                        status.classList.toggle('opacity-50', deleting);
                        refresh();
                    });
                }

                form.addEventListener('submit', function (event) {
                    if (action.value === 'delete' && !confirm('Pindahkan surat terpilih ke sampah?')) {
                        event.preventDefault();
                    }
                });

                refresh();
            })();
        </script>
    @endpush
@endif
