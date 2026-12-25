@php
    $isEdit = isset($fasilitas) && $fasilitas->exists;
@endphp

<div class="space-y-5">
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="nama" class="field-label">Nama Fasilitas <span class="text-red-500">*</span></label>
            <input id="nama" name="nama" type="text" value="{{ old('nama', $fasilitas->nama) }}" required maxlength="150"
                placeholder="Contoh: Teaching Hotel & Restoran Praktik"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('nama')])>
            <x-admin.form-errors name="nama" />
        </div>

        <div>
            <label for="kategori" class="field-label">Kategori</label>
            <input id="kategori" name="kategori" type="text" value="{{ old('kategori', $fasilitas->kategori) }}" maxlength="60"
                placeholder="Contoh: Laboratorium, Akomodasi, Kuliner"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('kategori')])>
            <x-admin.form-errors name="kategori" />
        </div>

        <div class="sm:col-span-2">
            <label for="program_studi_id" class="field-label">Program Studi Terkait</label>
            <select id="program_studi_id" name="program_studi_id"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('program_studi_id')])>
                <option value="">Lintas program / fasilitas umum kampus</option>
                @foreach ($prodis as $prodi)
                    <option value="{{ $prodi->id }}" @selected((string) old('program_studi_id', $fasilitas->program_studi_id) === (string) $prodi->id)>{{ $prodi->nama }}</option>
                @endforeach
            </select>
            <x-admin.form-errors name="program_studi_id" />
        </div>

        <div class="sm:col-span-2">
            <label for="deskripsi" class="field-label">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="5" maxlength="3000"
                placeholder="Jelaskan fungsi, kapasitas, dan standar fasilitas."
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('deskripsi')])>{{ old('deskripsi', $fasilitas->deskripsi) }}</textarea>
            <x-admin.form-errors name="deskripsi" />
        </div>

        <div class="sm:col-span-2">
            <label for="gambar" class="field-label">Gambar Fasilitas</label>

            @if ($isEdit && $fasilitas->gambar_path)
                <div class="mb-3 flex items-center gap-4 rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                    <x-img :src="$fasilitas->gambar_path" :alt="$fasilitas->nama" fallback="images/placeholder.svg" class="h-20 w-28 rounded-lg object-cover ring-1 ring-slate-200" />
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-700">Gambar saat ini</p>
                        <p class="mt-0.5 truncate text-[0.7rem] text-slate-400">{{ $fasilitas->gambar_path }}</p>
                        <label class="mt-2 inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-red-600">
                            <input type="checkbox" name="hapus_gambar" value="1" @checked(old('hapus_gambar')) class="h-3.5 w-3.5 rounded border-slate-300 accent-red-600">
                            Hapus gambar ini
                        </label>
                    </div>
                </div>
            @endif

            <input id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                @class(['block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-[#FBF4E4] file:px-4 file:py-3 file:text-sm file:font-semibold file:text-[#0F2A44] hover:file:bg-[#FFEFD6]', 'border-red-400' => $errors->has('gambar')])>
            <p class="mt-1.5 text-xs text-slate-400">Format JPG, PNG, atau WebP. Maksimal 2 MB. Biarkan kosong untuk mempertahankan gambar saat ini.</p>
            <x-admin.form-errors name="gambar" />
            <x-admin.form-errors name="hapus_gambar" />
        </div>
    </div>
</div>
