@extends('layouts.app')

@section('title', 'Paket Wisata Edukasi')
@section('meta_description', 'Paket wisata edukasi Politeknik Pariwisata Indonesia: table manner, kelas kuliner junior chef, career camp, dan eksplorasi budaya Bali bersama instruktur profesional. Pesan mudah via WhatsApp.')
@section('og_image', asset('images/hero-campus.svg'))

@section('content')
    @php
        $hasFilter = $prodiFilter !== '' || $durasiFilter !== '';
    @endphp

    <x-page-header
        eyebrow="Belajar Sambil Menjelajah"
        title="Paket Wisata Edukasi"
        description="Rasakan pengalaman belajar langsung di Teaching Hotel, dapur profesional, dan destinasi wisata edukatif. Dirancang untuk rombongan sekolah, kampus, instansi, dan masyarakat umum."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Wisata Edukasi', 'url' => null],
        ]"
    >
        <x-button :href="$waKonsultasi" target="_blank" variant="gold" size="lg" icon="whatsapp">Konsultasi via WhatsApp</x-button>
        <x-button :href="route('prodi.index')" variant="outline-light" size="lg" icon-right="arrow-right">Lihat Program Studi</x-button>
    </x-page-header>

    {{-- ================= FILTER & KATALOG ================= --}}
    <section class="section-space bg-[#F8FAFC]" aria-labelledby="judul-katalog">
        <div class="container-page">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <x-section-header
                    id="judul-katalog"
                    eyebrow="Katalog Paket"
                    title="Pilih Pengalaman Edukasi yang Sesuai"
                    description="Setiap paket telah mencakup fasilitas, instruktur, dan materi kegiatan. Harga tertera per peserta."
                />
                <p class="inline-flex items-center gap-2 self-start rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 lg:self-auto">
                    <x-icon name="layers" class="h-4 w-4 text-[#C89B3C]" />
                    {{ $packages->count() }} paket tersedia
                </p>
            </div>

            {{-- Form Filter --}}
            <form method="GET" action="{{ route('wisata-edukasi.index') }}"
                class="mt-9 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6"
                aria-label="Filter paket wisata edukasi">
                <div class="grid gap-4 md:grid-cols-12 md:items-end">
                    <div class="md:col-span-5">
                        <label for="filter-prodi" class="field-label">Program Studi Terkait</label>
                        <select id="filter-prodi" name="prodi" class="field-input">
                            <option value="">Semua program studi</option>
                            @foreach ($prodis as $prodi)
                                <option value="{{ $prodi->slug }}" @selected($prodiFilter === $prodi->slug)>
                                    {{ $prodi->nama }} ({{ $prodi->jenjang }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-4">
                        <label for="filter-durasi" class="field-label">Durasi Kegiatan</label>
                        <select id="filter-durasi" name="durasi" class="field-input">
                            <option value="">Semua durasi</option>
                            @foreach ($durasis as $durasi)
                                <option value="{{ $durasi }}" @selected($durasiFilter === $durasi)>{{ $durasi }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-2.5 md:col-span-3">
                        <x-button type="submit" variant="navy" size="md" icon="search" class="flex-1">Terapkan</x-button>
                        @if ($hasFilter)
                            <x-button :href="route('wisata-edukasi.index')" variant="outline" size="md" aria-label="Reset filter">
                                Reset
                            </x-button>
                        @endif
                    </div>
                </div>

                @if ($hasFilter)
                    <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4 text-xs text-slate-500">
                        <span>Filter aktif:</span>
                        @if ($prodiFilter !== '')
                            @php $activeProdi = $prodis->firstWhere('slug', $prodiFilter); @endphp
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FFEFD6] px-3 py-1 font-semibold text-[#8A5A00]">
                                Prodi: {{ $activeProdi->nama ?? $prodiFilter }}
                            </span>
                        @endif
                        @if ($durasiFilter !== '')
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FFEFD6] px-3 py-1 font-semibold text-[#8A5A00]">
                                Durasi: {{ $durasiFilter }}
                            </span>
                        @endif
                    </div>
                @endif
            </form>

            {{-- Grid Paket --}}
            @if ($packages->isNotEmpty())
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-7">
                    @foreach ($packages as $package)
                        <x-tour-card :tour-package="$package" />
                    @endforeach
                </div>
            @else
                <div class="mt-10">
                    <x-empty-state
                        title="Paket tidak ditemukan"
                        description="Belum ada paket wisata edukasi yang sesuai dengan filter Anda. Coba ubah filter atau reset pencarian."
                        icon="compass"
                    >
                        <div class="mt-6">
                            <x-button :href="route('wisata-edukasi.index')" variant="navy" size="sm" icon="filter">Reset Filter</x-button>
                        </div>
                    </x-empty-state>
                </div>
            @endif
        </div>
    </section>

    {{-- ================= KEUNGGULAN PAKET ================= --}}
    <section class="section-space bg-white" aria-labelledby="judul-keunggulan-wisata">
        <div class="container-page">
            <x-section-header
                id="judul-keunggulan-wisata"
                align="center"
                eyebrow="Pengalaman Belajar"
                title="Kenapa Memilih Wisata Edukasi Kami?"
                description="Bukan sekadar kunjungan — setiap paket dirancang sebagai pengalaman pembelajaran yang terstruktur, menyenangkan, dan berkesan."
            />

            @php
                $alasan = [
                    ['icon' => 'building', 'title' => 'Fasilitas Industri Nyata', 'text' => 'Belajar langsung di Teaching Hotel, mockup restaurant, kitchen lab, dan lab reservasi standar industri.'],
                    ['icon' => 'users', 'title' => 'Instruktur Berpengalaman', 'text' => 'Didampingi dosen vokasi dan praktisi industri yang membimbing setiap sesi praktik dengan sabar.'],
                    ['icon' => 'award', 'title' => 'Sertifikat & Modul', 'text' => 'Peserta menerima sertifikat kegiatan serta modul materi yang dapat digunakan untuk pengembangan diri.'],
                    ['icon' => 'utensils', 'title' => 'Konsumsi & Fasilitas Lengkap', 'text' => 'Paket telah mencakup konsumsi, perlengkapan praktik, dan akses fasilitas kampus sesuai ketentuan.'],
                ];
            @endphp

            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($alasan as $item)
                    <article class="group rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#C89B3C]/50 hover:shadow-card">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FFEFD6] text-[#8A5A00] transition-colors duration-300 group-hover:bg-[#C89B3C] group-hover:text-[#0F2A44]">
                            <x-icon :name="$item['icon']" class="h-6 w-6" />
                        </span>
                        <h3 class="mt-4 font-sans text-base font-bold text-[#0F2A44]">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= CTA ROMBONGAN ================= --}}
    <section class="pb-16 md:pb-20 lg:pb-24" aria-labelledby="judul-rombongan">
        <div class="container-page">
            <div class="relative overflow-hidden rounded-[2rem] bg-[#0F2A44] px-6 py-12 text-white shadow-soft sm:px-10 lg:px-14 lg:py-14">
                <div class="pointer-events-none absolute inset-0 bg-navy-glow" aria-hidden="true"></div>
                <div class="pointer-events-none absolute inset-0 bg-grid-pattern opacity-50" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full border border-[#D4AF37]/25" aria-hidden="true"></div>

                <div class="relative flex flex-col items-start gap-8 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-2xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-[#D4AF37]/30 bg-[#D4AF37]/10 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-[0.2em] text-[#E8C878]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#D4AF37]" aria-hidden="true"></span>
                            Paket Khusus Rombongan
                        </p>
                        <h2 id="judul-rombongan" class="mt-4 text-balance font-display text-3xl font-bold leading-tight tracking-tight sm:text-4xl">
                            Ingin Paket Khusus untuk Rombongan Anda?
                        </h2>
                        <p class="mt-4 text-sm leading-relaxed text-white/70 sm:text-base">
                            Tim Humas kami siap membantu menyusun jadwal, kegiatan, dan fasilitas yang paling sesuai untuk sekolah, kampus, instansi, atau komunitas Anda.
                        </p>
                    </div>

                    <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row lg:flex-col xl:flex-row">
                        <x-button :href="$waKonsultasi" target="_blank" variant="gold" size="lg" icon="whatsapp">Diskusi via WhatsApp</x-button>
                        <x-button :href="route('kontak.index')" variant="outline-light" size="lg" icon="mail">Kirim Pesan</x-button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= FAQ ================= --}}
    <section class="section-space bg-white pt-0" aria-labelledby="judul-faq-wisata">
        <div class="container-page">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-5">
                    <x-section-header
                        id="judul-faq-wisata"
                        eyebrow="Tanya Jawab"
                        title="Hal yang Sering Ditanyakan"
                        description="Panduan singkat sebelum Anda memesan paket wisata edukasi di kampus kami."
                    />
                </div>
                <div class="lg:col-span-7">
                    <x-faq-list :items="$faqs" />
                </div>
            </div>
        </div>
    </section>

    <x-cta-banner />
@endsection
