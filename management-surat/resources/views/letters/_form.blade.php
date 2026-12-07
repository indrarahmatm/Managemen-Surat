@php
    $isMasuk = $type === 'masuk';
    $partyField = $isMasuk ? 'pengirim' : 'tujuan';
    $partyLabel = $isMasuk ? 'Pengirim' : 'Tujuan';
    $partyPlaceholder = $isMasuk ? 'Contoh: PT Sucofindo' : 'Contoh: Andhi S Wibisono';
@endphp

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="nomor_surat" class="form-label">Nomor Surat <span class="text-rose-500">*</span></label>
        <input type="text" id="nomor_surat" name="nomor_surat" required autofocus
               value="{{ old('nomor_surat', $letter->nomor_surat) }}"
               placeholder="422/HRD/PSP/SMI/XII/2026"
               class="form-input @error('nomor_surat') !border-rose-300 @enderror">
        @error('nomor_surat')<p class="form-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="tanggal" class="form-label">Tanggal Surat <span class="text-rose-500">*</span></label>
        <input type="date" id="tanggal" name="tanggal" required
               value="{{ old('tanggal', $letter->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
               class="form-input @error('tanggal') !border-rose-300 @enderror">
        @error('tanggal')<p class="form-error">{{ $message }}</p>@enderror
    </div>

    <div class="sm:col-span-2">
        <label for="perihal" class="form-label">Perihal <span class="text-rose-500">*</span></label>
        <input type="text" id="perihal" name="perihal" required
               value="{{ old('perihal', $letter->perihal) }}"
               placeholder="Contoh: Surat Keterangan Kerja"
               class="form-input @error('perihal') !border-rose-300 @enderror">
        @error('perihal')<p class="form-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="{{ $partyField }}" class="form-label">{{ $partyLabel }} <span class="text-rose-500">*</span></label>
        <input type="text" id="{{ $partyField }}" name="{{ $partyField }}" required
               value="{{ old($partyField, $letter->{$partyField}) }}"
               placeholder="{{ $partyPlaceholder }}"
               class="form-input @error($partyField) !border-rose-300 @enderror">
        @error($partyField)<p class="form-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="alamat" class="form-label">Alamat</label>
        <input type="text" id="alamat" name="alamat"
               value="{{ old('alamat', $letter->alamat) }}"
               placeholder="Contoh: Site ITP - Cirebon"
               class="form-input @error('alamat') !border-rose-300 @enderror">
        @error('alamat')<p class="form-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="status" class="form-label">Status <span class="text-rose-500">*</span></label>
        <select id="status" name="status" required class="form-input @error('status') !border-rose-300 @enderror">
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(old('status', $letter->status) === $status)>
                    {{ \App\Models\Letter::STATUSES[$status] }}
                </option>
            @endforeach
        </select>
        @error('status')<p class="form-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="keterangan" class="form-label">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="3"
                  placeholder="Catatan tambahan (opsional)"
                  class="form-input @error('keterangan') !border-rose-300 @enderror">{{ old('keterangan', $letter->keterangan) }}</textarea>
        @error('keterangan')<p class="form-error">{{ $message }}</p>@enderror
    </div>

    <div class="sm:col-span-2">
        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
            Lampiran PDF dapat ditambahkan setelah surat disimpan, melalui halaman detail surat. Satu surat dapat memiliki beberapa lampiran.
        </div>
    </div>
</div>
