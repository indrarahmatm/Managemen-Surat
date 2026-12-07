<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="name" class="form-label">Nama Lengkap <span class="text-rose-500">*</span></label>
        <input type="text" id="name" name="name" required autofocus
               value="{{ old('name', $user->name) }}"
               placeholder="Contoh: Budi Santoso"
               class="form-input @error('name') !border-rose-300 @enderror">
        @error('name')<p class="form-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="email" class="form-label">Email <span class="text-rose-500">*</span></label>
        <input type="email" id="email" name="email" required
               value="{{ old('email', $user->email) }}"
               placeholder="nama@perusahaan.com"
               class="form-input @error('email') !border-rose-300 @enderror">
        @error('email')<p class="form-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="role" class="form-label">Peran <span class="text-rose-500">*</span></label>
        <select id="role" name="role" required class="form-input @error('role') !border-rose-300 @enderror">
            @foreach ($roles as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('role')<p class="form-error">{{ $message }}</p>@enderror
        <p class="mt-1.5 text-xs text-slate-400">Administrator dapat mengelola pengguna; Operator mengubah surat; Pimpinan hanya melihat &amp; ekspor.</p>
    </div>

    <div class="sm:col-span-2">
        <p class="form-label">Izin Granular</p>
        <p class="mb-2 text-xs text-slate-400">Kosongkan untuk menggunakan izin bawaan peran.</p>
        <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
            @php
                $selectedPermissions = old('permissions', $user->permissions);
                $selectedPermissions = is_array($selectedPermissions) ? $selectedPermissions : [];
            @endphp
            @foreach (\App\Models\User::PERMISSIONS as $value => $label)
                <label class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <input type="checkbox" name="permissions[]" value="{{ $value }}"
                           @checked(in_array($value, $selectedPermissions, true))
                           class="size-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span>{{ $label }}</span>
                </label>
            @endforeach
        </div>
        @error('permissions')<p class="form-error">{{ $message }}</p>@enderror
    </div>

    @if (! $user->exists)
        <div>
            <label for="password" class="form-label">Kata Sandi <span class="text-rose-500">*</span></label>
            <input type="password" id="password" name="password" required autocomplete="new-password"
                   placeholder="Minimal 8 karakter"
                   class="form-input @error('password') !border-rose-300 @enderror">
            @error('password')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi <span class="text-rose-500">*</span></label>
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                   placeholder="Ulangi kata sandi"
                   class="form-input">
        </div>
    @endif
</div>
