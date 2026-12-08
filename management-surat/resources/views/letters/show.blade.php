@extends('layouts.app')

@php
    $isMasuk = $letter->type === 'masuk';
    $typeLabel = $isMasuk ? 'Surat Masuk' : 'Surat Keluar';
    $attachments = $letter->attachments()->oldest('id')->get();
    $preview = $attachments->firstWhere('id', (int) request('preview')) ?? $attachments->first();
@endphp

@section('title', 'Detail Surat')
@section('subtitle', $letter->nomor_surat)

@section('content')
    <a href="{{ route('letters.index', $letter->type) }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-slate-800">
        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Kembali ke {{ $typeLabel }}
    </a>

    <div class="mt-4 max-w-4xl">
        <div class="card overflow-hidden">
            <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-start sm:justify-between sm:px-6">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600 ring-1 ring-slate-200 ring-inset">{{ $typeLabel }}</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $letter->statusClasses() }}">
                            <span class="size-1.5 rounded-full bg-current opacity-70"></span>
                            {{ $letter->statusLabel() }}
                        </span>
                    </div>
                    <h2 class="mt-3 text-xl font-semibold tracking-tight break-words text-slate-900 sm:text-2xl">{{ $letter->nomor_surat }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $letter->perihal }}</p>
                </div>

                @if (auth()->user()->canUpdateLetters() || auth()->user()->canDeleteLetters())
                    <div class="flex shrink-0 items-center gap-2">
                        @if (auth()->user()->canUpdateLetters())
                        <a href="{{ route('letters.edit', $letter) }}" class="btn-secondary">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.862 4.487Zm0 0L19.5 7.125" />
                            </svg>
                            Ubah
                        </a>
                        @endif
                        @if (auth()->user()->canDeleteLetters())
                            <form method="POST" action="{{ route('letters.destroy', $letter) }}" onsubmit="return confirm('Hapus surat {{ $letter->nomor_surat }}? Tindakan ini tidak bisa dibatalkan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                                                @endif

                        @if (auth()->user()->canUpdateLetters())
                        <form method="POST" action="{{ route('letters.status', $letter) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-input w-32 text-xs">
                                @foreach (\App\Models\Letter::statusesFor($letter->type) as $status)
                                    <option value="{{ $status }}" @selected($letter->status === $status)>{{ \App\Models\Letter::STATUSES[$status] }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="catatan" placeholder="Catatan" class="form-input w-32 text-xs">
                            <button type="submit" class="btn-secondary text-xs">Ubah Status</button>
                        </form>
                        @endif
                    </div>
                @endif
            </div>

            <dl class="grid gap-x-8 gap-y-6 px-5 py-6 sm:grid-cols-2 sm:px-6">
                <div>
                    <dt class="text-xs font-semibold tracking-wide text-slate-400 uppercase">Tanggal Surat</dt>
                    <dd class="mt-1.5 text-sm font-medium text-slate-900">{{ $letter->tanggal->locale('id')->translatedFormat('d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold tracking-wide text-slate-400 uppercase">{{ $letter->partyLabel() }}</dt>
                    <dd class="mt-1.5 text-sm font-medium text-slate-900">{{ $letter->party() }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold tracking-wide text-slate-400 uppercase">Alamat</dt>
                    <dd class="mt-1.5 text-sm font-medium text-slate-900">{{ $letter->alamat ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold tracking-wide text-slate-400 uppercase">Perihal</dt>
                    <dd class="mt-1.5 text-sm font-medium text-slate-900">{{ $letter->perihal }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold tracking-wide text-slate-400 uppercase">Keterangan</dt>
                    <dd class="mt-1.5 text-sm whitespace-pre-line text-slate-700">{{ $letter->keterangan ?: '—' }}</dd>
                </div>
            </dl>

            @if ($isMasuk)
                @include('letters._dispositions')
            @endif

            <div id="lampiran" class="border-t border-slate-100 px-5 py-5 sm:px-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Lampiran</h3>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $attachments->count() }} file PDF · maksimal 30 MB per file</p>
                    </div>
                </div>

                @if (auth()->user()->canManageAttachments())
                    <form method="POST" action="{{ route('letters.attachments.store', $letter) }}" enctype="multipart/form-data" class="mt-3 rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-3.5">
                        @csrf
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                            <div class="flex-1">
                                <label for="lampiran" class="form-label">Tambah Lampiran PDF</label>
                                <input type="file" id="lampiran" name="lampiran[]" accept="application/pdf,.pdf" multiple required
                                       class="form-input !py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 @error('lampiran') !border-rose-300 @enderror @error('lampiran.*') !border-rose-300 @enderror">
                                <p class="mt-1.5 text-xs text-slate-400">Dapat memilih beberapa file sekaligus (maksimal 5 per unggahan, 30 MB per file).</p>
                                @error('lampiran')<p class="form-error">{{ $message }}</p>@enderror
                                @error('lampiran.*')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <button type="submit" class="btn-primary w-full sm:w-auto">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                </svg>
                                Unggah
                            </button>
                        </div>
                    </form>
                @endif

                @if ($attachments->isEmpty())
                    <div class="mt-4 rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center text-sm text-slate-400">
                        Belum ada lampiran. @if (auth()->user()->canManageAttachments()) Unggah file PDF di atas. @endif
                    </div>
                @else
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($attachments as $attachment)
                            <li class="flex flex-wrap items-center gap-3 rounded-xl border border-slate-200 bg-white px-3.5 py-3">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-rose-600">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                    </svg>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-slate-900">{{ $attachment->nama }}</p>
                                    <p class="text-xs text-slate-500">{{ $attachment->sizeLabel() }} · diunggah {{ $attachment->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 text-sm font-medium">
                                    <a href="{{ route('letters.show', ['letter' => $letter, 'preview' => $attachment->id]) }}#lampiran" class="text-indigo-600 hover:text-indigo-700">Pratinjau</a>
                                    <a href="{{ $attachment->url() }}" target="_blank" rel="noopener" class="text-slate-600 hover:text-slate-800">Buka</a>
                                    <a href="{{ $attachment->url() }}" download="{{ $attachment->nama }}" class="text-slate-600 hover:text-slate-800">Unduh</a>
                                    @if (auth()->user()->canManageAttachments())
                                        <form method="POST" action="{{ route('letters.attachments.rename', [$letter, $attachment]) }}" class="flex items-center gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="nama" value="{{ $attachment->nama }}" class="form-input h-8 w-32 text-xs">
                                            <button type="submit" class="rounded-lg px-2 py-1 text-xs text-slate-500 hover:bg-slate-100">Rename</button>
                                        </form>
                                        <form method="POST" action="{{ route('letters.attachments.destroy', [$letter, $attachment]) }}" onsubmit="return confirm('Hapus lampiran {{ $attachment->nama }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-700">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    @if ($preview)
                        <div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                            <div class="flex items-center justify-between border-b border-slate-200 bg-white px-3.5 py-2 text-xs text-slate-500">
                                <span class="truncate font-medium text-slate-700">Pratinjau: {{ $preview->nama }}</span>
                                <a href="{{ $preview->url() }}#toolbar=0" target="_blank" rel="noopener" class="text-indigo-600 hover:text-indigo-700">Buka di tab baru</a>
                            </div>
                            @if ($preview->isImage())
                                <img src="{{ $preview->url() }}" alt="{{ $preview->nama }}" class="max-h-[620px] w-full object-contain bg-white">
                            @else
                                <iframe src="{{ $preview->url() }}#toolbar=0&navpanes=0" title="Preview {{ $preview->nama }}" class="h-[520px] w-full sm:h-[620px]"></iframe>
                            @endif
                        </div>
                        <p class="mt-2 text-xs text-slate-400">Jika pratinjau tidak tampil, buka lampiran di tab baru.</p>
                    @endif
                @endif
            </div>

            <div class="flex flex-wrap gap-x-6 gap-y-1 border-t border-slate-100 bg-slate-50/70 px-5 py-3.5 text-xs text-slate-400 sm:px-6">
                <span>Dibuat: {{ $letter->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                <span>Diperbarui: {{ $letter->updated_at->locale('id')->translatedFormat('d M Y, H:i') }}</span>
            </div>
        </div>
    </div>
@endsection
