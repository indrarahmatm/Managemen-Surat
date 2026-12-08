@php
    $canManageDispositions = auth()->user()->canManageDispositions();
    $openDispositions = $dispositions->whereIn('status', ['baru', 'diproses'])->count();
@endphp

<div id="disposisi" class="border-t border-slate-100 px-5 py-5 sm:px-6">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <h3 class="text-sm font-semibold text-slate-900">Disposisi</h3>
            <p class="mt-0.5 text-xs text-slate-500">
                {{ $dispositions->count() }} disposisi · {{ $openDispositions }} belum selesai
            </p>
        </div>
        @if ($canManageDispositions)
            <details class="w-full sm:w-auto">
                <summary class="btn-secondary cursor-pointer list-none text-xs">Tambah Disposisi</summary>
                <form method="POST" action="{{ route('dispositions.store', $letter) }}" class="mt-3 space-y-3 rounded-xl border border-slate-200 bg-slate-50/70 p-3.5">
                    @csrf
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="kepada" class="form-label">Kepada</label>
                            <input type="text" id="kepada" name="kepada" value="{{ old('kepada') }}" list="recipients" required
                                   placeholder="Nama penerima disposisi" class="form-input @error('kepada') !border-rose-300 @enderror">
                            <datalist id="recipients">
                                @foreach ($recipients as $recipient)
                                    <option value="{{ $recipient }}"></option>
                                @endforeach
                            </datalist>
                            @error('kepada')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="batas_waktu" class="form-label">Batas Waktu</label>
                            <input type="date" id="batas_waktu" name="batas_waktu" value="{{ old('batas_waktu') }}"
                                   class="form-input @error('batas_waktu') !border-rose-300 @enderror">
                            @error('batas_waktu')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label for="instruksi" class="form-label">Instruksi</label>
                        <textarea id="instruksi" name="instruksi" rows="3" required
                                  placeholder="Tindakan yang diminta kepada penerima disposisi"
                                  class="form-input @error('instruksi') !border-rose-300 @enderror">{{ old('instruksi') }}</textarea>
                        @error('instruksi')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="btn-primary text-xs">Simpan Disposisi</button>
                </form>
            </details>
        @endif
    </div>

    @if ($dispositions->isEmpty())
        <div class="mt-4 rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-6 text-center text-sm text-slate-400">
            Belum ada disposisi untuk surat ini.
        </div>
    @else
        <ul class="mt-4 space-y-3">
            @foreach ($dispositions as $disposition)
                <li class="rounded-xl border border-slate-200 bg-white px-3.5 py-3">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900">{{ $disposition->kepada }}</p>
                            <p class="mt-1 text-xs text-slate-500">
                                Oleh {{ $disposition->creator?->name ?? 'Pengguna dihapus' }} ·
                                {{ $disposition->created_at->locale('id')->translatedFormat('d M Y, H:i') }}
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5">
                            @if ($disposition->isOverdue())
                                <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-1 text-[11px] font-medium text-rose-700 ring-1 ring-rose-200 ring-inset">Lewat batas waktu</span>
                            @endif
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $disposition->statusClasses() }}">
                                <span class="size-1.5 rounded-full bg-current opacity-70"></span>
                                {{ $disposition->statusLabel() }}
                            </span>
                        </div>
                    </div>

                    <p class="mt-2 text-sm whitespace-pre-line text-slate-700">{{ $disposition->instruksi }}</p>

                    <p class="mt-1.5 text-xs text-slate-500">
                        Batas waktu:
                        <span class="{{ $disposition->isOverdue() ? 'font-semibold text-rose-600' : 'text-slate-700' }}">
                            {{ $disposition->batas_waktu?->locale('id')->translatedFormat('d F Y') ?? 'Tidak ditentukan' }}
                        </span>
                    </p>

                    @if ($disposition->catatan)
                        <p class="mt-2 rounded-lg bg-slate-50 px-3 py-2 text-xs whitespace-pre-line text-slate-600">{{ $disposition->catatan }}</p>
                    @endif

                    @if ($canManageDispositions)
                        <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-3">
                            <form method="POST" action="{{ route('dispositions.update', [$letter, $disposition]) }}" class="flex flex-wrap items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-input h-8 w-28 text-xs">
                                    @foreach (\App\Models\LetterDisposition::STATUSES as $value => $label)
                                        <option value="{{ $value }}" @selected($disposition->status === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="catatan" placeholder="Catatan tindak lanjut" class="form-input h-8 w-44 text-xs">
                                <button type="submit" class="btn-secondary text-xs">Perbarui</button>
                            </form>
                            <form method="POST" action="{{ route('dispositions.destroy', [$letter, $disposition]) }}" onsubmit="return confirm('Hapus disposisi untuk {{ $disposition->kepada }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-700">Hapus</button>
                            </form>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</div>
