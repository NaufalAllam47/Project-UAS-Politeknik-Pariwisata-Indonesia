@php
    $isEdit = isset($tourPackage) && $tourPackage->exists;
    $fasilitasValue = old('fasilitas_termasuk', $tourPackage->fasilitas_termasuk ?? []);
    $fasilitasText = is_array($fasilitasValue) ? implode("\n", $fasilitasValue) : (string) $fasilitasValue;
@endphp

<div class="space-y-5">
    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="nama_paket" class="field-label">Nama Paket <span class="text-red-500">*</span></label>
            <input id="nama_paket" name="nama_paket" type="text" value="{{ old('nama_paket', $tourPackage->nama_paket) }}" required maxlength="180"
                placeholder="Contoh: Jelajah Gastronomi & Budaya Bali 3D2N"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('nama_paket')])>
            <x-admin.form-errors name="nama_paket" />
        </div>

        <div>
            <label for="slug" class="field-label">Slug URL</label>
            <input id="slug" name="slug" type="text" value="{{ old('slug', $tourPackage->slug) }}" maxlength="200"
                placeholder="otomatis-dari-nama-paket"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('slug')])>
            <p class="mt-1.5 text-xs text-slate-400">Opsional. Kosongkan agar slug dibuat otomatis dan unik dari nama paket.</p>
            <x-admin.form-errors name="slug" />
        </div>

        <div>
            <label for="program_studi_id" class="field-label">Program Studi Terkait</label>
            <select id="program_studi_id" name="program_studi_id"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('program_studi_id')])>
                <option value="">Lintas program studi</option>
                @foreach ($prodis as $prodi)
                    <option value="{{ $prodi->id }}" @selected((string) old('program_studi_id', $tourPackage->program_studi_id) === (string) $prodi->id)>{{ $prodi->nama }}</option>
                @endforeach
            </select>
            <x-admin.form-errors name="program_studi_id" />
        </div>

        <div>
            <label for="durasi" class="field-label">Durasi</label>
            <input id="durasi" name="durasi" type="text" value="{{ old('durasi', $tourPackage->durasi) }}" maxlength="50"
                placeholder="Contoh: 2 Hari 1 Malam"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('durasi')])>
            <x-admin.form-errors name="durasi" />
        </div>

        <div>
            <label for="harga" class="field-label">Harga per Peserta (Rp) <span class="text-red-500">*</span></label>
            <input id="harga" name="harga" type="number" min="0" step="0.01" value="{{ old('harga', $tourPackage->harga ?? 0) }}" required
                @class(['field-input tabular-nums', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('harga')])>
            <p class="mt-1.5 text-xs text-slate-400">Contoh: 250000 untuk Rp 250.000.</p>
            <x-admin.form-errors name="harga" />
        </div>

        <div>
            <label for="kapasitas_min" class="field-label">Kapasitas Minimal (orang)</label>
            <input id="kapasitas_min" name="kapasitas_min" type="number" min="1" step="1" value="{{ old('kapasitas_min', $tourPackage->kapasitas_min) }}"
                placeholder="Contoh: 15"
                @class(['field-input tabular-nums', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('kapasitas_min')])>
            <x-admin.form-errors name="kapasitas_min" />
        </div>

        <div>
            <label for="kapasitas_max" class="field-label">Kapasitas Maksimal (orang)</label>
            <input id="kapasitas_max" name="kapasitas_max" type="number" min="1" step="1" value="{{ old('kapasitas_max', $tourPackage->kapasitas_max) }}"
                placeholder="Contoh: 40"
                @class(['field-input tabular-nums', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('kapasitas_max')])>
            <p class="mt-1.5 text-xs text-slate-400">Harus lebih besar atau sama dengan kapasitas minimal.</p>
            <x-admin.form-errors name="kapasitas_max" />
        </div>

        <div class="sm:col-span-2">
            <label for="deskripsi" class="field-label">Deskripsi Paket</label>
            <textarea id="deskripsi" name="deskripsi" rows="6" maxlength="10000"
                placeholder="Jelaskan pengalaman belajar, destinasi, dan aktivitas dalam paket wisata edukasi ini."
                @class(['field-input leading-relaxed', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('deskripsi')])>{{ old('deskripsi', $tourPackage->deskripsi) }}</textarea>
            <x-admin.form-errors name="deskripsi" />
        </div>

        <div class="sm:col-span-2">
            <label for="fasilitas_termasuk" class="field-label">Fasilitas Termasuk</label>
            <textarea id="fasilitas_termasuk" name="fasilitas_termasuk" rows="6"
                placeholder="Satu fasilitas per baris, contoh:&#10;Tiket masuk destinasi&#10;Makan siang di restoran lokal&#10;Pemandu wisata berlisensi"
                @class(['field-input leading-relaxed', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('fasilitas_termasuk')])>{{ $fasilitasText }}</textarea>
            <p class="mt-1.5 text-xs text-slate-400">Tulis satu item fasilitas per baris (maksimal 30 item, masing-masing 150 karakter).</p>
            <x-admin.form-errors name="fasilitas_termasuk" />
            @error('fasilitas_termasuk.*')
                <p class="mt-1.5 flex items-start gap-1.5 text-xs font-medium text-red-600">
                    <x-icon name="info" class="mt-px h-3.5 w-3.5 shrink-0" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="thumbnail" class="field-label">Gambar Sampul (Thumbnail)</label>

            @if ($isEdit && $tourPackage->thumbnail_path)
                <div class="mb-3 flex items-center gap-4 rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                    <x-img :src="$tourPackage->thumbnail_path" :alt="$tourPackage->nama_paket" fallback="images/placeholder-package.svg" class="h-20 w-28 rounded-lg object-cover ring-1 ring-slate-200" />
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-700">Gambar sampul saat ini</p>
                        <p class="mt-0.5 truncate text-[0.7rem] text-slate-400">{{ $tourPackage->thumbnail_path }}</p>
                        <label class="mt-2 inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-red-600">
                            <input type="checkbox" name="hapus_thumbnail" value="1" @checked(old('hapus_thumbnail')) class="h-3.5 w-3.5 rounded border-slate-300 accent-red-600">
                            Hapus gambar sampul ini
                        </label>
                    </div>
                </div>
            @endif

            <input id="thumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                @class(['block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-[#FBF4E4] file:px-4 file:py-3 file:text-sm file:font-semibold file:text-[#0F2A44] hover:file:bg-[#FFEFD6]', 'border-red-400' => $errors->has('thumbnail')])>
            <p class="mt-1.5 text-xs text-slate-400">Format JPG, PNG, atau WebP. Maksimal 2 MB. Biarkan kosong untuk mempertahankan gambar saat ini.</p>
            <x-admin.form-errors name="thumbnail" />
            <x-admin.form-errors name="hapus_thumbnail" />
        </div>

        <div class="sm:col-span-2">
            <input type="hidden" name="is_active" value="0">
            <label class="inline-flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $tourPackage->is_active ?? true))
                    class="h-4 w-4 rounded border-slate-300 accent-[#0F2A44]">
                <span class="text-sm font-semibold text-[#0F2A44]">Tampilkan paket wisata di situs publik</span>
            </label>
            <x-admin.form-errors name="is_active" />
        </div>
    </div>
</div>
