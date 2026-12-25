@php
    $isEdit = isset($mitraIndustri) && $mitraIndustri->exists;
@endphp

<div class="space-y-5">
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="nama_perusahaan" class="field-label">Nama Perusahaan <span class="text-red-500">*</span></label>
            <input id="nama_perusahaan" name="nama_perusahaan" type="text" value="{{ old('nama_perusahaan', $mitraIndustri->nama_perusahaan) }}" required maxlength="150"
                placeholder="Contoh: PT Hotel Nusantara Bali"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('nama_perusahaan')])>
            <x-admin.form-errors name="nama_perusahaan" />
        </div>

        <div>
            <label for="sektor" class="field-label">Sektor Industri</label>
            <input id="sektor" name="sektor" type="text" value="{{ old('sektor', $mitraIndustri->sektor) }}" maxlength="80"
                placeholder="Contoh: Perhotelan, Penerbangan, Kuliner"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('sektor')])>
            <x-admin.form-errors name="sektor" />
        </div>

        <div class="sm:col-span-2">
            <label for="website_url" class="field-label">Situs Web</label>
            <input id="website_url" name="website_url" type="url" value="{{ old('website_url', $mitraIndustri->website_url) }}" maxlength="255"
                placeholder="https://www.perusahaan.com"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('website_url')])>
            <p class="mt-1.5 text-xs text-slate-400">Opsional. Gunakan alamat lengkap dengan http:// atau https://.</p>
            <x-admin.form-errors name="website_url" />
        </div>

        <div class="sm:col-span-2">
            <label for="logo" class="field-label">Logo Perusahaan</label>

            @if ($isEdit && $mitraIndustri->logo_path)
                <div class="mb-3 flex items-center gap-4 rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                    <div class="flex h-20 w-28 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-white p-2">
                        <x-img :src="$mitraIndustri->logo_path" :alt="'Logo ' . $mitraIndustri->nama_perusahaan" fallback="images/placeholder-logo.svg" class="max-h-full max-w-full object-contain" />
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-700">Logo saat ini</p>
                        <p class="mt-0.5 truncate text-[0.7rem] text-slate-400">{{ $mitraIndustri->logo_path }}</p>
                        <label class="mt-2 inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-red-600">
                            <input type="checkbox" name="hapus_logo" value="1" @checked(old('hapus_logo')) class="h-3.5 w-3.5 rounded border-slate-300 accent-red-600">
                            Hapus logo ini
                        </label>
                    </div>
                </div>
            @endif

            <input id="logo" name="logo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                @class(['block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-[#FBF4E4] file:px-4 file:py-3 file:text-sm file:font-semibold file:text-[#0F2A44] hover:file:bg-[#FFEFD6]', 'border-red-400' => $errors->has('logo')])>
            <p class="mt-1.5 text-xs text-slate-400">Format JPG, PNG, atau WebP. Maksimal 1 MB. Biarkan kosong untuk mempertahankan logo saat ini.</p>
            <x-admin.form-errors name="logo" />
            <x-admin.form-errors name="hapus_logo" />
        </div>
    </div>
</div>
