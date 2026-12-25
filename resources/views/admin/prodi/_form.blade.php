@php
    $isEdit = isset($programStudi) && $programStudi->exists;
@endphp

<div class="space-y-5">
    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="nama" class="field-label">Nama Program Studi <span class="text-red-500">*</span></label>
            <input id="nama" name="nama" type="text" value="{{ old('nama', $programStudi->nama) }}" required maxlength="150"
                placeholder="Contoh: Manajemen Perhotelan"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('nama')])>
            <x-admin.form-errors name="nama" />
        </div>

        <div>
            <label for="slug" class="field-label">Slug URL</label>
            <input id="slug" name="slug" type="text" value="{{ old('slug', $programStudi->slug) }}" maxlength="180"
                placeholder="otomatis-dari-nama"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('slug')])>
            <p class="mt-1.5 text-xs text-slate-400">Opsional. Kosongkan agar slug dibuat otomatis dan unik dari nama program studi.</p>
            <x-admin.form-errors name="slug" />
        </div>

        <div>
            <label for="jenjang" class="field-label">Jenjang <span class="text-red-500">*</span></label>
            <select id="jenjang" name="jenjang" required
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('jenjang')])>
                @foreach (config('portal.jenjang', ['D3', 'D4']) as $jenjang)
                    <option value="{{ $jenjang }}" @selected(old('jenjang', $programStudi->jenjang ?? 'D4') === $jenjang)>{{ $jenjang }}</option>
                @endforeach
            </select>
            <x-admin.form-errors name="jenjang" />
        </div>

        <div>
            <label for="akreditasi" class="field-label">Akreditasi</label>
            <input id="akreditasi" name="akreditasi" type="text" value="{{ old('akreditasi', $programStudi->akreditasi) }}" maxlength="50"
                placeholder="Contoh: Unggul / Baik Sekali"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('akreditasi')])>
            <x-admin.form-errors name="akreditasi" />
        </div>

        <div class="sm:col-span-2">
            <label for="deskripsi" class="field-label">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="5" maxlength="5000"
                placeholder="Jelaskan profil program studi, keunggulan, dan pengalaman belajar."
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('deskripsi')])>{{ old('deskripsi', $programStudi->deskripsi) }}</textarea>
            <p class="mt-1.5 text-xs text-slate-400">Pisahkan antarparagraf dengan baris kosong.</p>
            <x-admin.form-errors name="deskripsi" />
        </div>

        <div class="sm:col-span-2">
            <label for="prospek_karier" class="field-label">Prospek Karier</label>
            <textarea id="prospek_karier" name="prospek_karier" rows="4" maxlength="5000"
                placeholder="Satu peluang karier per baris"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('prospek_karier')])>{{ old('prospek_karier', $programStudi->prospek_karier) }}</textarea>
            <p class="mt-1.5 text-xs text-slate-400">Tulis satu peluang karier per baris agar tampil sebagai daftar.</p>
            <x-admin.form-errors name="prospek_karier" />
        </div>

        <div class="sm:col-span-2">
            <input type="hidden" name="is_active" value="0">
            <label class="inline-flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $programStudi->is_active ?? true))
                    class="h-4 w-4 rounded border-slate-300 accent-[#0F2A44]">
                <span class="text-sm font-semibold text-[#0F2A44]">Tampilkan program studi di situs publik</span>
            </label>
            <x-admin.form-errors name="is_active" />
        </div>
    </div>
</div>
