@extends('layouts.app')

@section('title', 'Program Studi')
@section('meta_description', 'Pilih program studi vokasi unggulan Politeknik Pariwisata Indonesia: Manajemen Perhotelan, Usaha Perjalanan Wisata, dan Seni Kuliner. Kurikulum berbasis praktik industri.')
@section('og_image', asset('images/hero-campus.svg'))

@section('content')
    <x-page-header
        eyebrow="Pendidikan Vokasi"
        title="Program Studi Unggulan"
        description="Program diploma yang dirancang bersama industri untuk mencetak tenaga profesional pariwisata dan perhotelan yang kompeten, adaptif, dan siap berkarier global."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Program Studi', 'url' => null],
        ]"
    >
        <x-button :href="route('pmb')" variant="gold" size="lg" icon="graduation-cap">Daftar PMB Sekarang</x-button>
        <x-button :href="route('wisata-edukasi.index')" variant="outline-light" size="lg" icon="compass">Lihat Wisata Edukasi</x-button>
    </x-page-header>

    {{-- ================= KEUNGGULAN SINGKAT ================= --}}
    <section class="relative z-10 -mt-10 pb-2" aria-label="Keunggulan pendidikan">
        <div class="container-page">
            <div class="grid gap-px overflow-hidden rounded-3xl border border-slate-200/80 bg-slate-200 shadow-soft sm:grid-cols-3">
                @php
                    $highlights = [
                        ['icon' => 'building', 'title' => 'Praktik di Teaching Hotel', 'text' => 'Belajar di hotel latih, dapur profesional, dan laboratorium travel standar industri.'],
                        ['icon' => 'users', 'title' => 'Dosen Praktisi Industri', 'text' => 'Dibimbing dosen vokasi berpengalaman dan praktisi aktif dari mitra industri.'],
                        ['icon' => 'award', 'title' => 'Sertifikasi Kompetensi', 'text' => 'Lulusan memiliki kompetensi teruji melalui sertifikasi BNSP dan magang industri.'],
                    ];
                @endphp
                @foreach ($highlights as $item)
                    <div class="flex items-start gap-4 bg-white p-6 sm:p-7">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#FFEFD6] text-[#8A5A00]">
                            <x-icon :name="$item['icon']" class="h-6 w-6" />
                        </span>
                        <div>
                            <h2 class="font-sans text-sm font-bold text-[#0F2A44] sm:text-base">{{ $item['title'] }}</h2>
                            <p class="mt-1.5 text-xs leading-relaxed text-slate-500 sm:text-sm">{{ $item['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= DAFTAR PROGRAM STUDI ================= --}}
    <section class="section-space bg-white" aria-labelledby="judul-daftar-prodi">
        <div class="container-page">
            <x-section-header
                id="judul-daftar-prodi"
                align="center"
                eyebrow="Pilihan Studi"
                title="Temukan Jalur Kariermu"
                description="Tiga program studi vokasi unggulan dengan pendekatan 60% praktik dan 40% teori, magang enam bulan, serta pengakuan kredensial nasional."
            />

            @if ($prodis->isNotEmpty())
                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-7">
                    @foreach ($prodis as $prodi)
                        <x-prodi-card :prodi="$prodi" />
                    @endforeach
                </div>
            @else
                <div class="mt-12">
                    <x-empty-state title="Belum ada program studi aktif" description="Program studi yang dibuka akan ditampilkan di halaman ini." icon="graduation-cap" />
                </div>
            @endif

            <div class="mt-10 flex flex-col items-center justify-between gap-4 rounded-2xl border border-[#C89B3C]/30 bg-[#FBF4E4] px-6 py-6 text-center sm:flex-row sm:text-left">
                <div class="flex items-center gap-4">
                    <span class="hidden h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#C89B3C] text-[#0F2A44] sm:flex">
                        <x-icon name="info" class="h-6 w-6" />
                    </span>
                    <div>
                        <p class="text-sm font-bold text-[#0F2A44] sm:text-base">Belum yakin memilih program studi?</p>
                        <p class="mt-0.5 text-xs text-slate-600 sm:text-sm">Kunjungi kampus melalui paket wisata edukasi atau konsultasikan bersama tim Humas kami.</p>
                    </div>
                </div>
                <x-button :href="route('kontak.index')" variant="navy" size="sm" icon="message-circle" class="shrink-0">Konsultasi Gratis</x-button>
            </div>
        </div>
    </section>

    {{-- ================= MENGAPA POLTEKPAR ================= --}}
    <section class="section-space bg-[#F8FAFC]" aria-labelledby="judul-kenapa">
        <div class="container-page">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-4">
                    <x-section-header
                        id="judul-kenapa"
                        eyebrow="Mengapa Poltekpar?"
                        title="Dididik untuk Langsung Siap Kerja"
                        description="Pengalaman belajar kami dirancang menyerupai lingkungan kerja sesungguhnya agar lulusan cepat beradaptasi dan berkembang di industri."
                    />
                    <div class="mt-8">
                        <x-button :href="route('profil')" variant="outline" icon-right="arrow-right">Profil Kampus</x-button>
                    </div>
                </div>

                <div class="lg:col-span-8">
                    @php
                        $keunggulan = [
                            ['icon' => 'building', 'title' => 'Fasilitas Praktik Standar Industri', 'text' => 'Teaching Hotel, mockup restaurant, kitchen lab & pastry, serta lab reservasi tiket yang digunakan sehari-hari oleh mahasiswa.'],
                            ['icon' => 'briefcase', 'title' => 'Magang Industri 6 Bulan', 'text' => 'Setiap mahasiswa menjalani magang di mitra hotel bintang lima, maskapai, agen travel, atau restoran terkemuka.'],
                            ['icon' => 'globe', 'title' => 'Lingkungan Berbahasa Inggris', 'text' => 'Kurikulum komunikasi profesional dan English for Hospitality/Tourism membekali mahasiswa untuk karier internasional.'],
                            ['icon' => 'handshake', 'title' => 'Jaringan Industri Luas', 'text' => 'Lebih dari 50 mitra industri aktif terlibat dalam kurikulum, magang, rekrutmen, dan program sertifikasi bersama.'],
                            ['icon' => 'trending-up', 'title' => 'Karier Terukur & Tracer Study', 'text' => 'Career Development Center mendampingi mahasiswa sejak magang hingga penempatan kerja dan pengembangan karier alumni.'],
                            ['icon' => 'sparkles', 'title' => 'Karakter Profesional Beretika', 'text' => 'Pembinaan soft skill, kepemimpinan, dan etika profesi menjadi fondasi setiap pengalaman belajar di kampus.'],
                        ];
                    @endphp

                    <div class="grid gap-5 sm:grid-cols-2">
                        @foreach ($keunggulan as $item)
                            <article class="group rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:border-[#C89B3C]/50 hover:shadow-card">
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#0F2A44] text-[#E8C878] transition-colors duration-300 group-hover:bg-[#C89B3C] group-hover:text-[#0F2A44]">
                                    <x-icon :name="$item['icon']" class="h-5 w-5" />
                                </span>
                                <h3 class="mt-4 font-sans text-base font-bold text-[#0F2A44]">{{ $item['title'] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item['text'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-cta-banner />
@endsection
