@php
    $isEdit = isset($user) && $user->exists;
@endphp

<div class="space-y-5">
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="name" class="field-label">Nama Lengkap <span class="text-red-500">*</span></label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="100" autocomplete="name"
                placeholder="Contoh: Ni Made Ayu Lestari"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('name')])>
            <x-admin.form-errors name="name" />
        </div>

        <div>
            <label for="email" class="field-label">Alamat Email <span class="text-red-500">*</span></label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="150" autocomplete="email"
                placeholder="nama@poltekpar.ac.id"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('email')])>
            <x-admin.form-errors name="email" />
        </div>

        <div class="sm:col-span-2">
            <label for="role" class="field-label">Peran <span class="text-red-500">*</span></label>
            <select id="role" name="role" required
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('role')])>
                <option value="editor" @selected(old('role', $user->role ?? 'editor') === 'editor')>Editor / Humas &mdash; kelola berita, galeri, paket wisata, pesan kontak</option>
                <option value="admin" @selected(old('role', $user->role ?? 'editor') === 'admin')>Super Admin &mdash; akses penuh seluruh modul dan pengaturan</option>
            </select>
            <x-admin.form-errors name="role" />
        </div>

        <div>
            <label for="password" class="field-label">
                Kata Sandi
                @if (! $isEdit)
                    <span class="text-red-500">*</span>
                @endif
            </label>
            <input id="password" name="password" type="password" @if (! $isEdit) required @endif maxlength="100" autocomplete="new-password"
                placeholder="{{ $isEdit ? 'Kosongkan jika tidak ingin mengubah' : 'Minimal 8 karakter' }}"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('password')])>
            @if ($isEdit)
                <p class="mt-1.5 text-xs text-slate-400">Biarkan kosong untuk mempertahankan kata sandi saat ini.</p>
            @endif
            <x-admin.form-errors name="password" />
        </div>

        <div>
            <label for="password_confirmation" class="field-label">Konfirmasi Kata Sandi @if (! $isEdit) <span class="text-red-500">*</span> @endif</label>
            <input id="password_confirmation" name="password_confirmation" type="password" @if (! $isEdit) required @endif maxlength="100" autocomplete="new-password"
                placeholder="Ulangi kata sandi"
                class="field-input">
        </div>
    </div>
</div>
