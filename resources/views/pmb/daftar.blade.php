@extends('layouts.app')

@section('title', 'Pendaftaran Online PMB 2027/2028')
@section('meta_description', 'Formulir pendaftaran online mahasiswa baru Politeknik Pariwisata Indonesia tahun akademik 2027/2028. Pilih gelombang, program studi, dan lengkapi data diri Anda.')

@section('content')
    <x-page-header
        eyebrow="Pendaftaran Online"
        title="Formulir Pendaftaran Mahasiswa Baru"
        description="Lengkapi data diri dan pilihan program studi Anda. Setelah formulir dikirim, Anda akan memperoleh nomor pendaftaran untuk komunikasi dengan tim PMB."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'PMB', 'url' => route('pmb')],
            ['label' => 'Pendaftaran Online', 'url' => null],
        ]"
    >
        <x-button :href="route('pmb')" variant="outline-light" size="sm" icon="chevron-left">Kembali ke Info PMB</x-button>
    </x-page-header>

    <section class="section-space bg-[#F8FAFC]" aria-labelledby="judul-formulir-pendaftaran">
        <div class="container-page">
            <div class="grid gap-8 lg:grid-cols-12 lg:gap-10">
                {{-- Formulir --}}
                <div class="lg:col-span-8">
                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-soft sm:p-8">
                        @if (! $hasOpenSchedule)
                            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3.5 text-sm text-amber-800" role="alert">
                                <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-amber-500" />
                                <div class="leading-relaxed">
                                    <p class="font-semibold">Pendaftaran online sedang ditutup.</p>
                                    <p class="mt-1 text-xs text-amber-700">Belum ada gelombang yang dibuka saat ini. Silakan hubungi tim PMB melalui WhatsApp untuk informasi jadwal berikutnya.</p>
                                </div>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800" role="alert">
                                <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-red-500" />
                                <div>
                                    <p class="font-semibold text-red-900">Periksa kembali isian Anda.</p>
                                    <ul class="mt-1.5 list-disc space-y-1 pl-4 text-xs leading-relaxed text-red-700">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800" role="alert">
                                <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-red-500" />
                                <p class="leading-relaxed">{{ session('error') }}</p>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('pmb.daftar.store') }}" class="space-y-8" novalidate>
                            @csrf

                            {{-- Honeypot anti-spam --}}
                            <div class="hidden" aria-hidden="true">
                                <label for="website">Website</label>
                                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                            </div>

                            {{-- Pilihan Pendaftaran --}}
                            <fieldset class="space-y-5">
                                <legend id="judul-pilihan" class="flex items-center gap-2.5 text-base font-bold text-[#0F2A44]">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#FFEFD6] text-[#8A5A00]">
                                        <x-icon name="calendar" class="h-4 w-4" />
                                    </span>
                                    1. Pilihan Pendaftaran
                                </legend>

                                <div class="grid gap-5 sm:grid-cols-2">
                                    <div>
                                        <label for="jadwal_pmb_id" class="field-label">Gelombang Pendaftaran <span class="text-[#C89B3C]" aria-hidden="true">*</span></label>
                                        <select id="jadwal_pmb_id" name="jadwal_pmb_id" required
                                            aria-invalid="{{ $errors->has('jadwal_pmb_id') ? 'true' : 'false' }}"
                                            @class([
                                                'field-input',
                                                'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('jadwal_pmb_id'),
                                            ])>
                                            <option value="">-- Pilih gelombang --</option>
                                            @foreach ($jadwals as $jadwal)
                                                @php $jadwalStatus = $jadwal->status(); $isOpen = $jadwalStatus['label'] === 'Sedang Dibuka'; @endphp
                                                <option value="{{ $jadwal->id }}" @selected((string) old('jadwal_pmb_id') === (string) $jadwal->id) @disabled(! $isOpen)>
                                                    {{ $jadwal->gelombang }} &mdash; {{ $jadwal->jalur_masuk }} ({{ \App\Support\Format::tanggal($jadwal->tanggal_buka, 'short') }} s.d. {{ \App\Support\Format::tanggal($jadwal->tanggal_tutup, 'short') }}) &middot; {{ $jadwalStatus['label'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <p class="mt-1.5 text-xs text-slate-400">Hanya gelombang berstatus "Sedang Dibuka" yang dapat dipilih.</p>
                                        @error('jadwal_pmb_id')
                                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                                <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="program_studi_id" class="field-label">Program Studi Pilihan <span class="text-[#C89B3C]" aria-hidden="true">*</span></label>
                                        <select id="program_studi_id" name="program_studi_id" required
                                            aria-invalid="{{ $errors->has('program_studi_id') ? 'true' : 'false' }}"
                                            @class([
                                                'field-input',
                                                'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('program_studi_id'),
                                            ])>
                                            <option value="">-- Pilih program studi --</option>
                                            @foreach ($prodis as $prodi)
                                                <option value="{{ $prodi->id }}" @selected((string) old('program_studi_id') === (string) $prodi->id)>
                                                    {{ $prodi->nama }} ({{ $prodi->jenjang }}){{ $prodi->akreditasi ? ' — Akreditasi ' . $prodi->akreditasi : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('program_studi_id')
                                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                                <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                </div>
                            </fieldset>

                            {{-- Data Diri --}}
                            <fieldset class="space-y-5 border-t border-slate-100 pt-8">
                                <legend class="flex items-center gap-2.5 pr-4 text-base font-bold text-[#0F2A44]">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#FFEFD6] text-[#8A5A00]">
                                        <x-icon name="users" class="h-4 w-4" />
                                    </span>
                                    2. Data Diri Calon Mahasiswa
                                </legend>

                                <div class="grid gap-5 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label for="nama_lengkap" class="field-label">Nama Lengkap (sesuai ijazah) <span class="text-[#C89B3C]" aria-hidden="true">*</span></label>
                                        <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required minlength="3" maxlength="150" autocomplete="name"
                                            placeholder="Contoh: I Kadek Dwi Permana"
                                            aria-invalid="{{ $errors->has('nama_lengkap') ? 'true' : 'false' }}"
                                            @class([
                                                'field-input',
                                                'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('nama_lengkap'),
                                            ])>
                                        @error('nama_lengkap')
                                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                                <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="nik" class="field-label">NIK (Nomor Induk Kependudukan) <span class="text-[#C89B3C]" aria-hidden="true">*</span></label>
                                        <input type="text" id="nik" name="nik" value="{{ old('nik') }}" required inputmode="numeric" pattern="[0-9]{16}" maxlength="16" autocomplete="off"
                                            placeholder="16 digit angka sesuai KTP"
                                            aria-invalid="{{ $errors->has('nik') ? 'true' : 'false' }}"
                                            @class([
                                                'field-input tabular-nums',
                                                'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('nik'),
                                            ])>
                                        @error('nik')
                                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                                <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="jenis_kelamin" class="field-label">Jenis Kelamin <span class="text-[#C89B3C]" aria-hidden="true">*</span></label>
                                        <select id="jenis_kelamin" name="jenis_kelamin" required
                                            aria-invalid="{{ $errors->has('jenis_kelamin') ? 'true' : 'false' }}"
                                            @class([
                                                'field-input',
                                                'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('jenis_kelamin'),
                                            ])>
                                            <option value="">-- Pilih jenis kelamin --</option>
                                            <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                                            <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                                        </select>
                                        @error('jenis_kelamin')
                                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                                <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="tempat_lahir" class="field-label">Tempat Lahir <span class="text-[#C89B3C]" aria-hidden="true">*</span></label>
                                        <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required minlength="2" maxlength="100" autocomplete="address-level2"
                                            placeholder="Contoh: Denpasar"
                                            aria-invalid="{{ $errors->has('tempat_lahir') ? 'true' : 'false' }}"
                                            @class([
                                                'field-input',
                                                'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('tempat_lahir'),
                                            ])>
                                        @error('tempat_lahir')
                                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                                <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="tanggal_lahir" class="field-label">Tanggal Lahir <span class="text-[#C89B3C]" aria-hidden="true">*</span></label>
                                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required max="{{ now()->toDateString() }}" autocomplete="bday"
                                            aria-invalid="{{ $errors->has('tanggal_lahir') ? 'true' : 'false' }}"
                                            @class([
                                                'field-input',
                                                'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('tanggal_lahir'),
                                            ])>
                                        @error('tanggal_lahir')
                                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                                <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="email" class="field-label">Alamat Email Aktif <span class="text-[#C89B3C]" aria-hidden="true">*</span></label>
                                        <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="150" autocomplete="email"
                                            placeholder="nama@email.com"
                                            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                            @class([
                                                'field-input',
                                                'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('email'),
                                            ])>
                                        @error('email')
                                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                                <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="no_hp" class="field-label">Nomor HP / WhatsApp <span class="text-[#C89B3C]" aria-hidden="true">*</span></label>
                                        <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required maxlength="25" autocomplete="tel" inputmode="tel"
                                            placeholder="Contoh: 081234567890"
                                            aria-invalid="{{ $errors->has('no_hp') ? 'true' : 'false' }}"
                                            @class([
                                                'field-input tabular-nums',
                                                'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('no_hp'),
                                            ])>
                                        <p class="mt-1.5 text-xs text-slate-400">Gunakan nomor aktif yang terdaftar di WhatsApp untuk verifikasi.</p>
                                        @error('no_hp')
                                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                                <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label for="alamat" class="field-label">Alamat Lengkap Domisili <span class="text-[#C89B3C]" aria-hidden="true">*</span></label>
                                        <textarea id="alamat" name="alamat" rows="3" required minlength="10" maxlength="500"
                                            placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kabupaten/kota, provinsi, kode pos"
                                            aria-invalid="{{ $errors->has('alamat') ? 'true' : 'false' }}"
                                            @class([
                                                'field-input resize-y',
                                                'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('alamat'),
                                            ])>{{ old('alamat') }}</textarea>
                                        @error('alamat')
                                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                                <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                </div>
                            </fieldset>

                            {{-- Asal Pendidikan --}}
                            <fieldset class="space-y-5 border-t border-slate-100 pt-8">
                                <legend class="flex items-center gap-2.5 pr-4 text-base font-bold text-[#0F2A44]">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#FFEFD6] text-[#8A5A00]">
                                        <x-icon name="graduation-cap" class="h-4 w-4" />
                                    </span>
                                    3. Asal Pendidikan
                                </legend>

                                <div class="grid gap-5 sm:grid-cols-2">
                                    <div>
                                        <label for="asal_sekolah" class="field-label">Nama Sekolah Asal <span class="text-[#C89B3C]" aria-hidden="true">*</span></label>
                                        <input type="text" id="asal_sekolah" name="asal_sekolah" value="{{ old('asal_sekolah') }}" required minlength="3" maxlength="150"
                                            placeholder="Contoh: SMK Pariwisata Denpasar"
                                            aria-invalid="{{ $errors->has('asal_sekolah') ? 'true' : 'false' }}"
                                            @class([
                                                'field-input',
                                                'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('asal_sekolah'),
                                            ])>
                                        @error('asal_sekolah')
                                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                                <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="tahun_lulus" class="field-label">Tahun Lulus <span class="text-[#C89B3C]" aria-hidden="true">*</span></label>
                                        <input type="number" id="tahun_lulus" name="tahun_lulus" value="{{ old('tahun_lulus') }}" required min="1990" max="{{ now()->year + 1 }}" step="1" inputmode="numeric"
                                            placeholder="Contoh: {{ now()->year }}"
                                            aria-invalid="{{ $errors->has('tahun_lulus') ? 'true' : 'false' }}"
                                            @class([
                                                'field-input tabular-nums',
                                                'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('tahun_lulus'),
                                            ])>
                                        @error('tahun_lulus')
                                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                                <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                </div>
                            </fieldset>

                            {{-- Pernyataan & Kirim --}}
                            <div class="border-t border-slate-100 pt-8">
                                <input type="hidden" name="setuju" value="0">
                                <label for="setuju" class="flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                                    <input type="checkbox" id="setuju" name="setuju" value="1" @checked(old('setuju') === '1' || old('setuju') === 1 || old('setuju') === true) required
                                        class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#0F2A44]"
                                        aria-invalid="{{ $errors->has('setuju') ? 'true' : 'false' }}">
                                    <span class="text-sm leading-relaxed text-slate-700">
                                        Saya menyatakan bahwa seluruh data yang saya isikan adalah benar dan dapat dipertanggungjawabkan, serta bersedia dihubungi oleh tim PMB untuk verifikasi dokumen dan informasi seleksi.
                                    </span>
                                </label>
                                @error('setuju')
                                    <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                        <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                                        {{ $message }}
                                    </p>
                                @enderror

                                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <a href="{{ route('pmb') }}" class="inline-flex items-center justify-center gap-1.5 rounded-full border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition-colors hover:border-slate-300 hover:bg-slate-50">
                                        <x-icon name="chevron-left" class="h-4 w-4" />
                                        Batal
                                    </a>
                                    <x-button type="submit" variant="gold" size="lg" icon="send" icon-right="arrow-right" class="w-full sm:w-auto" :disabled="! $hasOpenSchedule">
                                        Kirim Pendaftaran
                                    </x-button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Sidebar informasi --}}
                <aside class="lg:col-span-4">
                    <div class="space-y-6 lg:sticky lg:top-28">
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                            <h2 class="font-display text-lg font-bold text-[#0F2A44]">Setelah Mengirim Formulir</h2>
                            <ol class="mt-5 space-y-4">
                                <li class="flex items-start gap-3">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#FFEFD6] text-xs font-bold text-[#8A5A00]">1</span>
                                    <p class="text-sm leading-relaxed text-slate-600">Simpan <strong class="font-semibold text-[#0F2A44]">nomor pendaftaran</strong> yang tampil setelah formulir dikirim.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#FFEFD6] text-xs font-bold text-[#8A5A00]">2</span>
                                    <p class="text-sm leading-relaxed text-slate-600">Tim PMB memverifikasi data Anda dan menghubungi melalui WhatsApp atau email.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#FFEFD6] text-xs font-bold text-[#8A5A00]">3</span>
                                    <p class="text-sm leading-relaxed text-slate-600">Siapkan dokumen persyaratan (ijazah/SKL, rapor, KTP, KK, pasfoto) dalam format PDF/JPG.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#FFEFD6] text-xs font-bold text-[#8A5A00]">4</span>
                                    <p class="text-sm leading-relaxed text-slate-600">Ikuti jadwal seleksi dan pantau pengumuman sesuai gelombang yang dipilih.</p>
                                </li>
                            </ol>
                        </div>

                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#DCFCE7] text-[#15803D]">
                                <x-icon name="whatsapp" class="h-5 w-5" />
                            </span>
                            <h2 class="mt-4 font-display text-lg font-bold text-[#0F2A44]">Butuh Bantuan?</h2>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Hubungi tim Humas PMB melalui WhatsApp untuk pertanyaan seputar pendaftaran, biaya, atau kendala pengisian formulir.</p>
                            <x-button :href="$waKonsultasi" target="_blank" variant="whatsapp" size="md" icon="whatsapp" class="mt-5 w-full">Konsultasi via WhatsApp</x-button>
                            @if ($portalEksternal)
                                <a href="{{ $portalEksternal }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex w-full items-center justify-center gap-1.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:text-[#C89B3C]">
                                    <x-icon name="external-link" class="h-3.5 w-3.5" />
                                    Portal PMB Eksternal
                                </a>
                            @endif
                        </div>

                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                            <h2 class="font-display text-lg font-bold text-[#0F2A44]">Informasi PMB</h2>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Pelajari jalur masuk, syarat dokumen, biaya pendidikan, dan jadwal seleksi sebelum mendaftar.</p>
                            <a href="{{ route('pmb') }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-[#0F2A44] transition-colors hover:text-[#C89B3C]">
                                Lihat halaman PMB
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
