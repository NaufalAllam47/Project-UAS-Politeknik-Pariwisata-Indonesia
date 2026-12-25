@php
    $isEdit = isset($galeri) && $galeri->exists;
    $kategoriLabels = [
        'fasilitas' => 'Fasilitas',
        'praktik' => 'Praktik',
        'event' => 'Event',
        'wisata_edukasi' => 'Wisata Edukasi',
    ];
    $currentMediaType = old('media_type', $galeri->media_type ?? 'image');
    $existingVideoUrl = ($galeri->media_type ?? '') === 'video' && preg_match('#^https?://#i', (string) $galeri->file_path)
        ? $galeri->file_path
        : null;
    $existingPreview = $galeri->file_path ?? null;
@endphp

<div class="space-y-5" x-data="{ mediaType: '{{ $currentMediaType }}' }">
    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="judul" class="field-label">Judul Media <span class="text-red-500">*</span></label>
            <input id="judul" name="judul" type="text" value="{{ old('judul', $galeri->judul) }}" required maxlength="180"
                placeholder="Contoh: Praktik Table Manner di Teaching Restaurant"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('judul')])>
            <x-admin.form-errors name="judul" />
        </div>

        <div>
            <label for="kategori" class="field-label">Kategori <span class="text-red-500">*</span></label>
            <select id="kategori" name="kategori" required
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('kategori')])>
                @foreach (config('portal.kategori_galeri', ['fasilitas', 'praktik', 'event', 'wisata_edukasi']) as $item)
                    <option value="{{ $item }}" @selected(old('kategori', $galeri->kategori ?? 'fasilitas') === $item)>{{ $kategoriLabels[$item] ?? ucfirst($item) }}</option>
                @endforeach
            </select>
            <x-admin.form-errors name="kategori" />
        </div>

        <div>
            <label for="media_type" class="field-label">Jenis Media <span class="text-red-500">*</span></label>
            <select id="media_type" name="media_type" required x-model="mediaType"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('media_type')])>
                <option value="image" @selected($currentMediaType === 'image')>Gambar</option>
                <option value="video" @selected($currentMediaType === 'video')>Video</option>
            </select>
            <x-admin.form-errors name="media_type" />
        </div>

        <div>
            <label for="tour_package_id" class="field-label">Paket Wisata Terkait</label>
            <select id="tour_package_id" name="tour_package_id"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('tour_package_id')])>
                <option value="">Tidak terkait paket tertentu</option>
                @foreach ($packages as $package)
                    <option value="{{ $package->id }}" @selected((string) old('tour_package_id', $galeri->tour_package_id) === (string) $package->id)>{{ $package->nama_paket }}</option>
                @endforeach
            </select>
            <x-admin.form-errors name="tour_package_id" />
        </div>

        <div class="sm:col-span-2">
            <label for="caption" class="field-label">Keterangan (Caption)</label>
            <textarea id="caption" name="caption" rows="3" maxlength="1000"
                placeholder="Keterangan singkat yang tampil di bawah media pada galeri."
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('caption')])>{{ old('caption', $galeri->caption) }}</textarea>
            <x-admin.form-errors name="caption" />
        </div>

        @if ($isEdit && $existingPreview)
            <div class="sm:col-span-2">
                <p class="field-label">Media Saat Ini</p>
                <div class="flex items-center gap-4 rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                    <x-img
                        :src="\App\Support\Media::galleryThumbnail($existingPreview, $galeri->media_type)"
                        :alt="$galeri->judul"
                        :fallback="$galeri->media_type === 'video' ? 'images/placeholder-video.svg' : 'images/placeholder-gallery.svg'"
                        class="h-20 w-28 rounded-lg object-cover ring-1 ring-slate-200"
                    />
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-700">{{ $galeri->media_type === 'video' ? 'Video saat ini' : 'Gambar saat ini' }}</p>
                        <p class="mt-0.5 truncate text-[0.7rem] text-slate-400">{{ $galeri->file_path }}</p>
                        @if ($existingVideoUrl)
                            <a href="{{ $existingVideoUrl }}" target="_blank" rel="noopener" class="mt-1.5 inline-flex items-center gap-1 text-[0.7rem] font-semibold text-[#0F2A44] hover:text-[#C89B3C]">
                                <x-icon name="external-link" class="h-3 w-3" />
                                Buka tautan video
                            </a>
                        @endif
                    </div>
                </div>
                <p class="mt-1.5 text-xs text-slate-400">Biarkan berkas kosong untuk mempertahankan media ini, atau unggah berkas/tautan baru untuk menggantinya.</p>
            </div>
        @endif

        <div class="sm:col-span-2">
            <label for="file" class="field-label">
                <span x-show="mediaType === 'image'">Berkas Gambar</span>
                <span x-show="mediaType === 'video'" x-cloak>Berkas Video (opsional)</span>
            </label>
            <input id="file" name="file" type="file"
                accept=".jpg,.jpeg,.png,.webp,.mp4,.webm,image/jpeg,image/png,image/webp,video/mp4,video/webm"
                @class(['block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-[#FBF4E4] file:px-4 file:py-3 file:text-sm file:font-semibold file:text-[#0F2A44] hover:file:bg-[#FFEFD6]', 'border-red-400' => $errors->has('file')])>
            <p class="mt-1.5 text-xs text-slate-400" x-show="mediaType === 'image'">Format JPG, PNG, atau WebP. Maksimal 4 MB.</p>
            <p class="mt-1.5 text-xs text-slate-400" x-show="mediaType === 'video'" x-cloak>Format MP4 atau WebM. Maksimal 50 MB. Untuk video, Anda juga dapat mengisi tautan YouTube/Vimeo di bawah.</p>
            <x-admin.form-errors name="file" />
        </div>

        <div class="sm:col-span-2" x-show="mediaType === 'video'" x-cloak>
            <label for="video_url" class="field-label">Tautan Video (YouTube / Vimeo)</label>
            <input id="video_url" name="video_url" type="url" value="{{ old('video_url', $existingVideoUrl) }}" maxlength="255"
                placeholder="https://www.youtube.com/watch?v=xxxxxxxxxxx"
                @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('video_url')])>
            <p class="mt-1.5 text-xs text-slate-400">Isi tautan video apabila tidak mengunggah berkas video. Salah satu dari berkas atau tautan video wajib tersedia.</p>
            <x-admin.form-errors name="video_url" />
        </div>

        <div class="sm:col-span-2">
            <input type="hidden" name="is_featured" value="0">
            <label class="inline-flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3">
                <input id="is_featured" name="is_featured" type="checkbox" value="1" @checked(old('is_featured', $galeri->is_featured ?? false))
                    class="h-4 w-4 rounded border-slate-300 accent-[#0F2A44]">
                <span class="text-sm font-semibold text-[#0F2A44]">Tandai sebagai media unggulan</span>
            </label>
            <x-admin.form-errors name="is_featured" />
        </div>
    </div>
</div>
