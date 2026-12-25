@php
    $isEdit = isset($jadwalPmb) && $jadwalPmb->exists;
    $tanggalBuka = old('tanggal_buka', $jadwalPmb->tanggal_buka?->format('Y-m-d'));
    $tanggalTutup = old('tanggal_tutup', $jadwalPmb->tanggal_tutup?->format('Y-m-d'));
@endphp

<div class="space-y-5">
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="gelombang" class="field-label">Gelombang <span class="text-red-500">*</span></label>
            <input id="gelombang" name="gelombang" type="text" value="{{ old('gelombang', $jadwalPmb->gelombang) }}" required maxlength="80"
                placeholder="Contoh: Gelombang I 2026"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('gelombang')])>
            <x-admin.form-errors name="gelombang" />
        </div>

        <div>
            <label for="jalur_masuk" class="field-label">Jalur Masuk <span class="text-red-500">*</span></label>
            <input id="jalur_masuk" name="jalur_masuk" type="text" value="{{ old('jalur_masuk', $jadwalPmb->jalur_masuk) }}" required maxlength="100"
                placeholder="Contoh: Jalur Prestasi / Reguler"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('jalur_masuk')])>
            <x-admin.form-errors name="jalur_masuk" />
        </div>

        <div>
            <label for="tanggal_buka" class="field-label">Tanggal Buka <span class="text-red-500">*</span></label>
            <input id="tanggal_buka" name="tanggal_buka" type="date" value="{{ $tanggalBuka }}" required
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('tanggal_buka')])>
            <x-admin.form-errors name="tanggal_buka" />
        </div>

        <div>
            <label for="tanggal_tutup" class="field-label">Tanggal Tutup <span class="text-red-500">*</span></label>
            <input id="tanggal_tutup" name="tanggal_tutup" type="date" value="{{ $tanggalTutup }}" required
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('tanggal_tutup')])>
            <p class="mt-1.5 text-xs text-slate-400">Harus sama dengan atau setelah tanggal buka.</p>
            <x-admin.form-errors name="tanggal_tutup" />
        </div>

        <div>
            <label for="biaya_daftar" class="field-label">Biaya Pendaftaran (Rp) <span class="text-red-500">*</span></label>
            <input id="biaya_daftar" name="biaya_daftar" type="number" min="0" step="0.01" value="{{ old('biaya_daftar', $jadwalPmb->biaya_daftar ?? 0) }}" required
                @class(['field-input tabular-nums', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('biaya_daftar')])>
            <p class="mt-1.5 text-xs text-slate-400">Isi 0 untuk jalur gratis. Contoh: 250000 untuk Rp 250.000.</p>
            <x-admin.form-errors name="biaya_daftar" />
        </div>

        <div class="sm:col-span-2">
            <label for="brosur_url" class="field-label">Tautan Brosur</label>
            <input id="brosur_url" name="brosur_url" type="text" value="{{ old('brosur_url', $jadwalPmb->brosur_url) }}" maxlength="255"
                placeholder="https://... atau /brosur/nama-brosur.pdf"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('brosur_url')])>
            <p class="mt-1.5 text-xs text-slate-400">Opsional. Anda dapat mengisi tautan brosur eksternal/publik atau mengunggah berkas PDF di bawah.</p>
            <x-admin.form-errors name="brosur_url" />
        </div>

        <div class="sm:col-span-2">
            <label for="brosur_file" class="field-label">Unggah Brosur PDF</label>

            @if ($isEdit && $jadwalPmb->brosur_url)
                <div class="mb-3 flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-700">Brosur saat ini</p>
                        <p class="mt-0.5 truncate text-[0.7rem] text-slate-400">{{ $jadwalPmb->brosur_url }}</p>
                    </div>
                    <a href="{{ \App\Support\Media::url($jadwalPmb->brosur_url) }}" target="_blank" rel="noopener" class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44]">
                        <x-icon name="external-link" class="h-3.5 w-3.5" />
                        Lihat
                    </a>
                </div>
            @endif

            <input id="brosur_file" name="brosur_file" type="file" accept=".pdf,application/pdf"
                @class(['block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-[#FBF4E4] file:px-4 file:py-3 file:text-sm file:font-semibold file:text-[#0F2A44] hover:file:bg-[#FFEFD6]', 'border-red-400' => $errors->has('brosur_file')])>
            <p class="mt-1.5 text-xs text-slate-400">Format PDF, maksimal 5 MB. Mengunggah berkas baru akan menggantikan brosur sebelumnya.</p>
            <x-admin.form-errors name="brosur_file" />
        </div>

        <div class="sm:col-span-2">
            <input type="hidden" name="is_active" value="0">
            <label class="inline-flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $jadwalPmb->is_active ?? true))
                    class="h-4 w-4 rounded border-slate-300 accent-[#0F2A44]">
                <span class="text-sm font-semibold text-[#0F2A44]">Aktifkan gelombang pendaftaran ini</span>
            </label>
            <x-admin.form-errors name="is_active" />
        </div>
    </div>
</div>
