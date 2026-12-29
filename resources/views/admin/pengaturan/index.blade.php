@extends('layouts.admin')

@section('title', 'Pengaturan Situs')

@section('content')
    <x-admin.page-header
        title="Pengaturan Situs"
        description="Kelola identitas situs, kontak resmi, media sosial, dan konten profil kampus yang tampil di portal publik."
    />

    @php
        $val = static fn (string $key, string $default = '') => old($key, $settings[$key] ?? $default);
        $mediaDisk = \App\Support\MediaStorage::disk();
        $mediaReady = $mediaDisk !== 's3' || (
            filled(config('filesystems.disks.s3.key'))
            && filled(config('filesystems.disks.s3.secret'))
            && filled(config('filesystems.disks.s3.bucket'))
        );
        $mediaChecks = [
            'Disk aktif' => $mediaDisk,
            'S3_ACCESS_KEY_ID / AWS_ACCESS_KEY_ID' => filled(config('filesystems.disks.s3.key')) ? 'terbaca' : 'KOSONG',
            'S3_SECRET_ACCESS_KEY / AWS_SECRET_ACCESS_KEY' => filled(config('filesystems.disks.s3.secret')) ? 'terbaca' : 'KOSONG',
            'S3_DEFAULT_REGION / AWS_DEFAULT_REGION' => config('filesystems.disks.s3.region') ?: 'KOSONG',
            'S3_BUCKET / AWS_BUCKET' => config('filesystems.disks.s3.bucket') ?: 'KOSONG',
            'S3_ENDPOINT / AWS_ENDPOINT' => config('filesystems.disks.s3.endpoint') ?: 'KOSONG',
            'S3_URL / AWS_URL' => config('filesystems.disks.s3.url') ?: 'KOSONG',
            'Use path style' => config('filesystems.disks.s3.use_path_style_endpoint') ? 'ya' : 'tidak',
            'Verifikasi SSL' => config('filesystems.disks.s3.http.verify') === true ? 'sistem' : (config('filesystems.disks.s3.http.verify') === false ? 'nonaktif' : config('filesystems.disks.s3.http.verify')),
            'Config cache' => app()->configurationIsCached() ? 'AKTIF' : 'tidak',
        ];
    @endphp

    <div class="mb-6 rounded-2xl border {{ $mediaReady ? 'border-emerald-200 bg-emerald-50 text-emerald-900' : 'border-red-200 bg-red-50 text-red-900' }} px-4 py-3.5 text-sm" role="status">
        <div class="flex items-start gap-3">
            <x-icon name="{{ $mediaReady ? 'check-circle' : 'info' }}" class="mt-0.5 h-5 w-5 shrink-0 {{ $mediaReady ? 'text-emerald-500' : 'text-red-500' }}" />
            <div class="min-w-0">
                <p class="font-semibold">
                    {{ $mediaReady ? 'Penyimpanan media siap digunakan.' : 'Konfigurasi penyimpanan media belum lengkap.' }}
                </p>
                <ul class="mt-2 grid gap-x-6 gap-y-1 text-xs sm:grid-cols-2">
                    @foreach ($mediaChecks as $key => $value)
                        <li><span class="font-semibold">{{ $key }}</span>: {{ $value }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.pengaturan.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Identitas Situs --}}
        <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex items-start gap-3 border-b border-slate-100 pb-4">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FBF4E4] text-[#A87B22]">
                    <x-icon name="globe" class="h-5 w-5" />
                </span>
                <div>
                    <h2 class="text-base font-bold text-[#0F2A44]">Identitas Situs</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Nama, tagline, dan deskripsi yang digunakan pada judul halaman serta meta SEO.</p>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="site_name" class="field-label">Nama Situs <span class="text-red-500">*</span></label>
                    <input id="site_name" name="site_name" type="text" value="{{ $val('site_name') }}" required maxlength="100"
                        @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('site_name')])>
                    <x-admin.form-errors name="site_name" />
                </div>

                <div>
                    <label for="site_short_name" class="field-label">Nama Singkat Situs</label>
                    <input id="site_short_name" name="site_short_name" type="text" value="{{ $val('site_short_name') }}" maxlength="50"
                        @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('site_short_name')])>
                    <x-admin.form-errors name="site_short_name" />
                </div>

                <div class="sm:col-span-2">
                    <label for="site_tagline" class="field-label">Tagline</label>
                    <input id="site_tagline" name="site_tagline" type="text" value="{{ $val('site_tagline') }}" maxlength="200"
                        @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('site_tagline')])>
                    <x-admin.form-errors name="site_tagline" />
                </div>

                <div class="sm:col-span-2">
                    <label for="site_description" class="field-label">Deskripsi Situs</label>
                    <textarea id="site_description" name="site_description" rows="3" maxlength="500"
                        @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('site_description')])>{{ $val('site_description') }}</textarea>
                    <p class="mt-1.5 text-xs text-slate-400">Digunakan sebagai meta description bawaan halaman publik (maksimal 500 karakter).</p>
                    <x-admin.form-errors name="site_description" />
                </div>
            </div>
        </section>

        {{-- Kontak & Lokasi --}}
        <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex items-start gap-3 border-b border-slate-100 pb-4">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FBF4E4] text-[#A87B22]">
                    <x-icon name="map-pin" class="h-5 w-5" />
                </span>
                <div>
                    <h2 class="text-base font-bold text-[#0F2A44]">Kontak &amp; Lokasi</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Informasi kontak resmi humas, tautan layanan, dan peta lokasi kampus.</p>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="alamat_kampus" class="field-label">Alamat Kampus</label>
                    <input id="alamat_kampus" name="alamat_kampus" type="text" value="{{ $val('alamat_kampus') }}" maxlength="300"
                        @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('alamat_kampus')])>
                    <x-admin.form-errors name="alamat_kampus" />
                </div>

                <div>
                    <label for="nomor_wa_humas" class="field-label">Nomor WhatsApp Humas</label>
                    <input id="nomor_wa_humas" name="nomor_wa_humas" type="text" value="{{ $val('nomor_wa_humas') }}" maxlength="25"
                        placeholder="6281234567890"
                        @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('nomor_wa_humas')])>
                    <p class="mt-1.5 text-xs text-slate-400">Gunakan format internasional tanpa tanda plus atau spasi, contoh 6281234567890.</p>
                    <x-admin.form-errors name="nomor_wa_humas" />
                </div>

                <div>
                    <label for="email_resmi" class="field-label">Email Resmi</label>
                    <input id="email_resmi" name="email_resmi" type="email" value="{{ $val('email_resmi') }}" maxlength="150"
                        @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('email_resmi')])>
                    <x-admin.form-errors name="email_resmi" />
                </div>

                <div>
                    <label for="jam_layanan" class="field-label">Jam Layanan</label>
                    <input id="jam_layanan" name="jam_layanan" type="text" value="{{ $val('jam_layanan') }}" maxlength="150"
                        placeholder="Senin - Jumat, 08.00 - 16.00 WITA"
                        @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('jam_layanan')])>
                    <x-admin.form-errors name="jam_layanan" />
                </div>

                <div>
                    <label for="link_pmb" class="field-label">Tautan Portal PMB Eksternal (Opsional)</label>
                    <input id="link_pmb" name="link_pmb" type="url" value="{{ $val('link_pmb') }}" maxlength="255"
                        placeholder="https://portal-pmb.example.com"
                        @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('link_pmb')])>
                    <p class="mt-1.5 text-xs text-slate-400">Opsional. Jika diisi, tampil sebagai tautan referensi portal eksternal di halaman pendaftaran online. Formulir pendaftaran utama tersedia di halaman <span class="font-semibold text-slate-500">/pmb/daftar</span>.</p>
                    <x-admin.form-errors name="link_pmb" />
                </div>

                <div>
                    <label for="link_siakad" class="field-label">Tautan SIAKAD</label>
                    <input id="link_siakad" name="link_siakad" type="url" value="{{ $val('link_siakad') }}" maxlength="255"
                        placeholder="https://siakad.poltekpar.ac.id"
                        @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('link_siakad')])>
                    <x-admin.form-errors name="link_siakad" />
                </div>

                <div class="sm:col-span-2">
                    <label for="maps_embed_url" class="field-label">URL Embed Google Maps</label>
                    <input id="maps_embed_url" name="maps_embed_url" type="url" value="{{ $val('maps_embed_url') }}" maxlength="500"
                        placeholder="https://www.google.com/maps?q=...&output=embed"
                        @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('maps_embed_url')])>
                    <p class="mt-1.5 text-xs text-slate-400">Gunakan tautan embed Google Maps (diakhiri &amp;output=embed) untuk peta di halaman kontak.</p>
                    <x-admin.form-errors name="maps_embed_url" />
                </div>
            </div>
        </section>

        {{-- Media Sosial --}}
        <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex items-start gap-3 border-b border-slate-100 pb-4">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FBF4E4] text-[#A87B22]">
                    <x-icon name="sparkles" class="h-5 w-5" />
                </span>
                <div>
                    <h2 class="text-base font-bold text-[#0F2A44]">Media Sosial</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Tautan akun media sosial resmi yang tampil pada footer dan halaman kontak.</p>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-3">
                <div>
                    <label for="instagram_url" class="field-label">Instagram</label>
                    <input id="instagram_url" name="instagram_url" type="url" value="{{ $val('instagram_url') }}" maxlength="255"
                        placeholder="https://www.instagram.com/..."
                        @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('instagram_url')])>
                    <x-admin.form-errors name="instagram_url" />
                </div>
                <div>
                    <label for="facebook_url" class="field-label">Facebook</label>
                    <input id="facebook_url" name="facebook_url" type="url" value="{{ $val('facebook_url') }}" maxlength="255"
                        placeholder="https://www.facebook.com/..."
                        @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('facebook_url')])>
                    <x-admin.form-errors name="facebook_url" />
                </div>
                <div>
                    <label for="youtube_url" class="field-label">YouTube</label>
                    <input id="youtube_url" name="youtube_url" type="url" value="{{ $val('youtube_url') }}" maxlength="255"
                        placeholder="https://www.youtube.com/..."
                        @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('youtube_url')])>
                    <x-admin.form-errors name="youtube_url" />
                </div>
            </div>
        </section>

        {{-- Profil Kampus --}}
        <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex items-start gap-3 border-b border-slate-100 pb-4">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FBF4E4] text-[#A87B22]">
                    <x-icon name="building" class="h-5 w-5" />
                </span>
                <div>
                    <h2 class="text-base font-bold text-[#0F2A44]">Profil Kampus</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Konten halaman profil: sejarah, visi &amp; misi, serta sambutan direktur.</p>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="foto_direktur" class="field-label">Foto Direktur</label>

                    @if (filled($settings['foto_direktur'] ?? null))
                        <div class="mb-3 flex items-center gap-4 rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                            <x-img :src="$settings['foto_direktur']" alt="Foto {{ $settings['nama_direktur'] ?? 'Direktur' }}" fallback="images/placeholder-director.svg" class="h-24 w-20 rounded-lg object-cover ring-1 ring-slate-200" />
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-slate-700">Foto direktur saat ini</p>
                                <p class="mt-0.5 truncate text-[0.7rem] text-slate-400">{{ $settings['foto_direktur'] }}</p>
                                <label class="mt-2 inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-red-600">
                                    <input type="checkbox" name="hapus_foto_direktur" value="1" @checked(old('hapus_foto_direktur')) class="h-3.5 w-3.5 rounded border-slate-300 accent-red-600">
                                    Hapus foto direktur ini
                                </label>
                            </div>
                        </div>
                    @endif

                    <input id="foto_direktur" name="foto_direktur" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        @class(['block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-[#FBF4E4] file:px-4 file:py-3 file:text-sm file:font-semibold file:text-[#0F2A44] hover:file:bg-[#FFEFD6]', 'border-red-400' => $errors->has('foto_direktur')])>
                    <p class="mt-1.5 text-xs text-slate-400">Format JPG, PNG, atau WebP. Maksimal 2 MB. Biarkan kosong untuk mempertahankan foto saat ini.</p>
                    <x-admin.form-errors name="foto_direktur" />
                    <x-admin.form-errors name="hapus_foto_direktur" />
                </div>

                <div>
                    <label for="nama_direktur" class="field-label">Nama Direktur</label>
                    <input id="nama_direktur" name="nama_direktur" type="text" value="{{ $val('nama_direktur') }}" maxlength="150"
                        @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('nama_direktur')])>
                    <x-admin.form-errors name="nama_direktur" />
                </div>

                <div>
                    <label for="jabatan_direktur" class="field-label">Jabatan Direktur</label>
                    <input id="jabatan_direktur" name="jabatan_direktur" type="text" value="{{ $val('jabatan_direktur') }}" maxlength="150"
                        @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('jabatan_direktur')])>
                    <x-admin.form-errors name="jabatan_direktur" />
                </div>

                <div class="sm:col-span-2">
                    <label for="sejarah" class="field-label">Sejarah Kampus</label>
                    <textarea id="sejarah" name="sejarah" rows="8"
                        @class(['field-input leading-relaxed', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('sejarah')])>{{ $val('sejarah') }}</textarea>
                    <p class="mt-1.5 text-xs text-slate-400">Pisahkan antarparagraf dengan baris kosong.</p>
                    <x-admin.form-errors name="sejarah" />
                </div>

                <div class="sm:col-span-2">
                    <label for="visi" class="field-label">Visi</label>
                    <textarea id="visi" name="visi" rows="4"
                        @class(['field-input leading-relaxed', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('visi')])>{{ $val('visi') }}</textarea>
                    <x-admin.form-errors name="visi" />
                </div>

                <div class="sm:col-span-2">
                    <label for="misi" class="field-label">Misi</label>
                    <textarea id="misi" name="misi" rows="8"
                        @class(['field-input leading-relaxed', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('misi')])>{{ $val('misi') }}</textarea>
                    <p class="mt-1.5 text-xs text-slate-400">Tulis satu butir misi per baris.</p>
                    <x-admin.form-errors name="misi" />
                </div>

                <div class="sm:col-span-2">
                    <label for="sambutan_direktur" class="field-label">Sambutan Direktur</label>
                    <textarea id="sambutan_direktur" name="sambutan_direktur" rows="10"
                        @class(['field-input leading-relaxed', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('sambutan_direktur')])>{{ $val('sambutan_direktur') }}</textarea>
                    <p class="mt-1.5 text-xs text-slate-400">Pisahkan antarparagraf dengan baris kosong.</p>
                    <x-admin.form-errors name="sambutan_direktur" />
                </div>
            </div>
        </section>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition-colors hover:border-slate-300 hover:bg-slate-50">Batal</a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0F2A44] px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#163A5C]">
                <x-icon name="check" class="h-4 w-4" />
                Simpan Pengaturan
            </button>
        </div>
    </form>
@endsection
