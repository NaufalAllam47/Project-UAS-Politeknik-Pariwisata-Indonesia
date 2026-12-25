@php
    $isEdit = isset($berita) && $berita->exists;
    $kategoriLabels = [
        'berita' => 'Berita',
        'pengumuman' => 'Pengumuman',
        'agenda' => 'Agenda',
    ];
    $publishedValue = old('published_at', $berita->published_at?->format('Y-m-d\TH:i'));
@endphp

<div class="space-y-5">
    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="judul" class="field-label">Judul <span class="text-red-500">*</span></label>
            <input id="judul" name="judul" type="text" value="{{ old('judul', $berita->judul) }}" required maxlength="200"
                placeholder="Contoh: Politeknik Pariwisata Indonesia Jalin Kerja Sama dengan Hotel Bintang Lima"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('judul')])>
            <x-admin.form-errors name="judul" />
        </div>

        <div>
            <label for="slug" class="field-label">Slug URL</label>
            <input id="slug" name="slug" type="text" value="{{ old('slug', $berita->slug) }}" maxlength="220"
                placeholder="otomatis-dari-judul"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('slug')])>
            <p class="mt-1.5 text-xs text-slate-400">Opsional. Kosongkan agar slug dibuat otomatis dan unik dari judul.</p>
            <x-admin.form-errors name="slug" />
        </div>

        <div>
            <label for="kategori" class="field-label">Kategori <span class="text-red-500">*</span></label>
            <select id="kategori" name="kategori" required
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('kategori')])>
                @foreach (config('portal.kategori_berita', ['berita', 'pengumuman', 'agenda']) as $item)
                    <option value="{{ $item }}" @selected(old('kategori', $berita->kategori ?? 'berita') === $item)>{{ $kategoriLabels[$item] ?? ucfirst($item) }}</option>
                @endforeach
            </select>
            <x-admin.form-errors name="kategori" />
        </div>

        <div>
            <label for="published_at" class="field-label">Tanggal &amp; Waktu Terbit</label>
            <input id="published_at" name="published_at" type="datetime-local" value="{{ $publishedValue }}"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('published_at')])>
            <p class="mt-1.5 text-xs text-slate-400">Kosongkan untuk menyimpan sebagai draft. Isi waktu di masa depan untuk menjadwalkan publikasi.</p>
            <x-admin.form-errors name="published_at" />
        </div>

        <div class="sm:col-span-2">
            <label for="konten" class="field-label">Isi Berita <span class="text-red-500">*</span></label>
            <textarea id="konten" name="konten" rows="14" required maxlength="30000"
                placeholder="Tulis isi berita di sini. Pisahkan antarparagraf dengan baris kosong."
                @class(['field-input leading-relaxed', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('konten')])>{{ old('konten', $berita->konten) }}</textarea>
            <p class="mt-1.5 text-xs text-slate-400">Teks ditampilkan sebagai paragraf di halaman publik. Minimal 20 karakter.</p>
            <x-admin.form-errors name="konten" />
        </div>

        <div class="sm:col-span-2">
            <label for="thumbnail" class="field-label">Gambar Sampul (Thumbnail)</label>

            @if ($isEdit && $berita->thumbnail_path)
                <div class="mb-3 flex items-center gap-4 rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                    <x-img :src="$berita->thumbnail_path" :alt="$berita->judul" fallback="images/placeholder-news.svg" class="h-20 w-28 rounded-lg object-cover ring-1 ring-slate-200" />
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-700">Gambar sampul saat ini</p>
                        <p class="mt-0.5 truncate text-[0.7rem] text-slate-400">{{ $berita->thumbnail_path }}</p>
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
    </div>
</div>
