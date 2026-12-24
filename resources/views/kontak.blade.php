@extends('layouts.app')

@section('title', 'Kontak')
@section('meta_description', 'Hubungi Politeknik Pariwisata Indonesia melalui formulir pesan, WhatsApp Humas, email resmi, atau kunjungi kampus di Nusa Dua, Badung, Bali.')
@section('og_image', asset('images/hero-campus.svg'))

@section('content')
    @php
        $emailResmi = $settings['email_resmi'] ?? 'humas@poltekpar.ac.id';
        $waNumber = \App\Support\WhatsApp::displayNumber($settings['nomor_wa_humas'] ?? null);
        $alamat = $settings['alamat_kampus'] ?? 'Jl. Pariwisata Raya No. 45, Nusa Dua, Badung, Bali 80363';
        $jamLayanan = $settings['jam_layanan'] ?? 'Senin – Jumat, 08.00 – 16.00 WITA';
    @endphp

    <x-page-header
        eyebrow="Layanan Informasi"
        title="Hubungi Kami"
        description="Punya pertanyaan seputar PMB, program studi, wisata edukasi, atau kerja sama? Tim Humas Politeknik Pariwisata Indonesia siap membantu Anda."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Kontak', 'url' => null],
        ]"
    >
        <x-button :href="$waLink" target="_blank" variant="gold" size="lg" icon="whatsapp">Chat WhatsApp</x-button>
        <x-button :href="'mailto:' . $emailResmi" variant="outline-light" size="lg" icon="mail">Kirim Email</x-button>
    </x-page-header>

    {{-- ================= KARTU KONTAK ================= --}}
    <section class="relative z-10 -mt-10 pb-2" aria-label="Informasi kontak">
        <div class="container-page">
            <div class="grid gap-px overflow-hidden rounded-3xl border border-slate-200/80 bg-slate-200 shadow-soft sm:grid-cols-2 lg:grid-cols-4">
                {{-- Alamat --}}
                <div class="flex flex-col bg-white p-6">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#FFEFD6] text-[#8A5A00]">
                        <x-icon name="map-pin" class="h-5 w-5" />
                    </span>
                    <h2 class="mt-4 font-sans text-sm font-bold text-[#0F2A44]">Alamat Kampus</h2>
                    <p class="mt-1.5 flex-1 text-sm leading-relaxed text-slate-600">{{ $alamat }}</p>
                    <a href="{{ $directionUrl }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-[#0F2A44] transition-colors hover:text-[#B4842A]">
                        Petunjuk Arah
                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                    </a>
                </div>

                {{-- WhatsApp --}}
                <div class="flex flex-col bg-white p-6">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#DCFCE7] text-[#15803D]">
                        <x-icon name="whatsapp" class="h-5 w-5" />
                    </span>
                    <h2 class="mt-4 font-sans text-sm font-bold text-[#0F2A44]">WhatsApp Humas</h2>
                    <p class="mt-1.5 flex-1 text-sm font-semibold text-slate-700">{{ $waNumber }}</p>
                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-[#15803D] transition-colors hover:text-[#166534]">
                        Mulai Percakapan
                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                    </a>
                </div>

                {{-- Email --}}
                <div class="flex flex-col bg-white p-6">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#FFEFD6] text-[#8A5A00]">
                        <x-icon name="mail" class="h-5 w-5" />
                    </span>
                    <h2 class="mt-4 font-sans text-sm font-bold text-[#0F2A44]">Email Resmi</h2>
                    <p class="mt-1.5 flex-1 break-all text-sm font-semibold text-slate-700">{{ $emailResmi }}</p>
                    <a href="mailto:{{ $emailResmi }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-[#0F2A44] transition-colors hover:text-[#B4842A]">
                        Kirim Email
                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                    </a>
                </div>

                {{-- Jam Layanan --}}
                <div class="flex flex-col bg-white p-6">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#FFEFD6] text-[#8A5A00]">
                        <x-icon name="clock" class="h-5 w-5" />
                    </span>
                    <h2 class="mt-4 font-sans text-sm font-bold text-[#0F2A44]">Jam Layanan</h2>
                    <p class="mt-1.5 flex-1 text-sm leading-relaxed text-slate-600">{{ $jamLayanan }}</p>
                    <p class="mt-4 text-xs text-slate-500">Sabtu, Minggu &amp; hari libur nasional tutup.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= FORM & PETA ================= --}}
    <section class="section-space bg-[#F8FAFC]" aria-labelledby="judul-form-kontak">
        <div class="container-page">
            <div class="grid gap-8 lg:grid-cols-12 lg:gap-10">
                {{-- Form Pesan --}}
                <div id="form-kontak" class="scroll-mt-28 lg:col-span-7">
                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-soft sm:p-8 lg:p-10">
                        <div class="flex items-center gap-3">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#C89B3C] text-[#0F2A44]">
                                <x-icon name="send" class="h-6 w-6" />
                            </span>
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#C89B3C]">Formulir Kontak</p>
                                <h2 id="judul-form-kontak" class="font-display text-2xl font-bold text-[#0F2A44]">Kirim Pesan</h2>
                            </div>
                        </div>

                        <p class="mt-4 text-sm leading-relaxed text-slate-600">
                            Lengkapi formulir di bawah ini. Pesan Anda akan diteruskan kepada tim Humas dan dijawab dalam 1–2 hari kerja.
                        </p>

                        {{-- Notifikasi Sukses --}}
                        @if (session('success'))
                            <div role="status" class="mt-6 flex items-start gap-3 rounded-2xl border border-[#BBF7D0] bg-[#F0FDF4] p-4 text-sm text-[#14532D]">
                                <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-[#15803D]" />
                                <p class="leading-relaxed">{{ session('success') }}</p>
                            </div>
                        @endif

                        {{-- Notifikasi Gagal --}}
                        @if (session('error'))
                            <div role="alert" class="mt-6 flex items-start gap-3 rounded-2xl border border-[#FECACA] bg-[#FEF2F2] p-4 text-sm text-[#7F1D1D]">
                                <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-[#B91C1C]" />
                                <p class="leading-relaxed">{{ session('error') }}</p>
                            </div>
                        @endif

                        {{-- Ringkasan Error Validasi --}}
                        @if ($errors->any())
                            <div role="alert" class="mt-6 flex items-start gap-3 rounded-2xl border border-[#FDE68A] bg-[#FFFBEB] p-4 text-sm text-[#78350F]">
                                <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-[#B45309]" />
                                <div>
                                    <p class="font-semibold">Mohon periksa kembali isian formulir Anda.</p>
                                    <ul class="mt-1.5 list-inside list-disc space-y-1 text-xs leading-relaxed">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('kontak.store') }}" class="mt-7 space-y-5" novalidate>
                            @csrf

                            {{-- Honeypot anti-spam --}}
                            <div class="hidden" aria-hidden="true">
                                <label for="website">Website</label>
                                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="nama_pengirim" class="field-label">Nama Lengkap <span class="text-[#C89B3C]" aria-hidden="true">*</span></label>
                                    <input type="text" id="nama_pengirim" name="nama_pengirim"
                                        value="{{ old('nama_pengirim') }}" required maxlength="100" autocomplete="name"
                                        placeholder="Contoh: I Putu Andika Pratama"
                                        aria-invalid="{{ $errors->has('nama_pengirim') ? 'true' : 'false' }}"
                                        @class([
                                            'field-input',
                                            'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('nama_pengirim'),
                                        ])>
                                    @error('nama_pengirim')
                                        <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                            <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email" class="field-label">Alamat Email <span class="text-[#C89B3C]" aria-hidden="true">*</span></label>
                                    <input type="email" id="email" name="email"
                                        value="{{ old('email') }}" required maxlength="150" autocomplete="email"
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
                            </div>

                            <div>
                                <label for="subjek" class="field-label">Subjek Pesan <span class="text-[#C89B3C]" aria-hidden="true">*</span></label>
                                <input type="text" id="subjek" name="subjek"
                                    value="{{ old('subjek') }}" required maxlength="150"
                                    placeholder="Contoh: Informasi Pendaftaran Program Studi Manajemen Perhotelan"
                                    aria-invalid="{{ $errors->has('subjek') ? 'true' : 'false' }}"
                                    @class([
                                        'field-input',
                                        'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('subjek'),
                                    ])>
                                @error('subjek')
                                    <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                        <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <div class="flex items-center justify-between gap-3">
                                    <label for="pesan" class="field-label">Isi Pesan <span class="text-[#C89B3C]" aria-hidden="true">*</span></label>
                                    <span class="mb-1.5 text-xs text-slate-400">Maksimal 3000 karakter</span>
                                </div>
                                <textarea id="pesan" name="pesan" rows="6" required maxlength="3000"
                                    placeholder="Tuliskan pertanyaan atau kebutuhan informasi Anda secara detail..."
                                    aria-invalid="{{ $errors->has('pesan') ? 'true' : 'false' }}"
                                    @class([
                                        'field-input resize-y',
                                        'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('pesan'),
                                    ])>{{ old('pesan') }}</textarea>
                                @error('pesan')
                                    <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                        <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="flex flex-col gap-4 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                                <p class="flex items-start gap-2 text-xs leading-relaxed text-slate-500 sm:max-w-sm">
                                    <x-icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-[#C89B3C]" />
                                    Data yang Anda kirim hanya digunakan untuk keperluan korespondensi resmi.
                                </p>
                                <x-button type="submit" variant="gold" size="lg" icon="send" icon-right="arrow-right" class="w-full shrink-0 sm:w-auto">
                                    Kirim Pesan
                                </x-button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Peta & Info --}}
                <div class="lg:col-span-5">
                    <div class="space-y-6 lg:sticky lg:top-28">
                        <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-soft">
                            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#0F2A44] text-[#E8C878]">
                                        <x-icon name="map" class="h-4 w-4" />
                                    </span>
                                    <h2 class="font-display text-lg font-bold text-[#0F2A44]">Lokasi Kampus</h2>
                                </div>
                                <a href="{{ $directionUrl }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0F2A44] transition-colors hover:text-[#B4842A]">
                                    Petunjuk Arah
                                    <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                                </a>
                            </div>

                            <div class="h-[340px] w-full bg-slate-100 sm:h-[380px]">
                                <iframe src="{{ $mapsEmbedUrl }}" title="Peta lokasi Politeknik Pariwisata Indonesia"
                                    class="h-full w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen></iframe>
                            </div>

                            <div class="flex items-start gap-3 px-6 py-5">
                                <x-icon name="map-pin" class="mt-0.5 h-5 w-5 shrink-0 text-[#C89B3C]" />
                                <address class="text-sm not-italic leading-relaxed text-slate-600">{{ $alamat }}</address>
                            </div>
                        </div>

                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                            <h2 class="font-display text-lg font-bold text-[#0F2A44]">Respon Cepat via WhatsApp</h2>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Untuk pertanyaan mendesak seputar PMB atau pemesanan wisata edukasi, hubungi kami melalui WhatsApp pada jam layanan.
                            </p>
                            <div class="mt-5 flex flex-col gap-2.5 sm:flex-row">
                                <x-button :href="$waLink" target="_blank" variant="whatsapp" size="md" icon="whatsapp" class="flex-1">WhatsApp Humas</x-button>
                                <x-button :href="route('pmb')" variant="outline" size="md" icon-right="arrow-right" class="flex-1">Info PMB</x-button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
