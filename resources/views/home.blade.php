@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'Politeknik Pariwisata Indonesia — kampus vokasi pariwisata dan perhotelan dengan Teaching Hotel, laboratorium praktik berstandar industri, dan jaringan mitra global. Daftar PMB 2027/2028 sekarang.')
@section('og_image', asset('images/hero-campus.svg'))

@section('content')
    @php
        $heroImage = 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1920&q=80';
        $homeGallery = $galleries->values();
        $gallerySpans = [
            0 => 'col-span-2 row-span-2',
            1 => 'col-span-1 row-span-1',
            2 => 'col-span-1 row-span-1',
            3 => 'col-span-1 row-span-1',
            4 => 'col-span-1 row-span-1',
            5 => 'col-span-2 row-span-1 sm:col-span-1',
        ];
    @endphp

    {{-- ================= HERO ================= --}}
    <section class="relative isolate flex min-h-[92vh] flex-col justify-center overflow-hidden bg-[#0B1F35] pb-36 pt-32 text-white sm:pb-40 lg:min-h-screen lg:pb-48 lg:pt-44">
        <x-img :src="$heroImage" fallback="images/hero-campus.svg" loading="eager"
            alt="Suasana kampus dan Teaching Hotel Politeknik Pariwisata Indonesia"
            class="absolute inset-0 -z-20 h-full w-full object-cover" />
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#081627] via-[#0F2A44]/90 to-[#0F2A44]/45" aria-hidden="true"></div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-[#081627] via-transparent to-[#081627]/60" aria-hidden="true"></div>
        <div class="pointer-events-none absolute inset-0 -z-10 bg-grid-pattern opacity-50" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-28 top-24 -z-10 h-96 w-96 rounded-full border border-[#D4AF37]/25" aria-hidden="true"></div>
        <div class="pointer-events-none absolute right-16 top-48 -z-10 h-56 w-56 rounded-full border border-[#D4AF37]/20" aria-hidden="true"></div>

        <div class="container-page relative">
            <div class="max-w-3xl">
                <p class="inline-flex items-center gap-2.5 rounded-full border border-[#D4AF37]/35 bg-[#D4AF37]/10 px-4 py-2 text-[11px] font-bold uppercase tracking-[0.2em] text-[#E8C878] backdrop-blur-sm">
                    <span class="relative flex h-2 w-2" aria-hidden="true">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#D4AF37] opacity-70"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-[#D4AF37]"></span>
                    </span>
                    Penerimaan Mahasiswa Baru 2027/2028 Dibuka
                </p>

                <h1 class="mt-6 text-balance font-display text-[2.35rem] font-bold leading-[1.08] tracking-tight sm:text-5xl lg:text-[4.1rem]">
                    Wujudkan <span class="relative whitespace-nowrap text-[#E8C878]">Karier Global<svg class="absolute -bottom-2 left-0 h-3 w-full text-[#C89B3C]" viewBox="0 0 200 12" fill="none" preserveAspectRatio="none" aria-hidden="true"><path d="M2 9C50 2 150 2 198 8" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg></span> di Industri Pariwisata &amp; Perhotelan
                </h1>

                <p class="mt-6 max-w-2xl text-base leading-relaxed text-white/75 sm:text-lg">
                    {{ $siteSettings['site_description'] ?? 'Politeknik Pariwisata Indonesia adalah perguruan tinggi vokasi pariwisata dengan Teaching Hotel, laboratorium praktik berstandar industri, dan jaringan mitra global.' }}
                </p>

                <div class="mt-9 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <x-button :href="route('pmb')" variant="gold" size="lg" icon-right="arrow-right">Daftar PMB Sekarang</x-button>
                    <x-button :href="route('wisata-edukasi.index')" variant="outline-light" size="lg" icon="compass">Jelajahi Wisata Edukasi</x-button>
                </div>

                <ul class="mt-10 flex flex-wrap items-center gap-x-7 gap-y-3 text-sm text-white/70">
                    <li class="inline-flex items-center gap-2">
                        <x-icon name="shield-check" class="h-5 w-5 text-[#E8C878]" />
                        Akreditasi Institusi Unggul
                    </li>
                    <li class="inline-flex items-center gap-2">
                        <x-icon name="building" class="h-5 w-5 text-[#E8C878]" />
                        Teaching Hotel &amp; Lab Praktik
                    </li>
                    <li class="inline-flex items-center gap-2">
                        <x-icon name="globe" class="h-5 w-5 text-[#E8C878]" />
                        50+ Mitra Industri Global
                    </li>
                </ul>
            </div>
        </div>
    </section>

    {{-- ================= STATISTIK ================= --}}
    <section class="relative z-10 -mt-20 pb-4 lg:-mt-24" aria-label="Statistik kampus">
        <div class="container-page">
            <div class="grid grid-cols-1 gap-px overflow-hidden rounded-3xl border border-slate-200/80 bg-slate-200 shadow-soft sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($stats as $stat)
                    <div class="group flex items-start gap-4 bg-white p-6 transition-colors duration-300 hover:bg-[#FBF4E4] lg:p-7">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#FFEFD6] text-[#8A5A00] transition-colors duration-300 group-hover:bg-[#C89B3C] group-hover:text-[#0F2A44]">
                            <x-icon :name="$stat['icon']" class="h-6 w-6" />
                        </span>
                        <div class="min-w-0">
                            <p class="font-display text-3xl font-bold leading-none tracking-tight text-[#0F2A44] lg:text-[2.1rem]">{{ $stat['value'] }}</p>
                            <p class="mt-2 text-sm font-bold text-[#0F2A44]">{{ $stat['label'] }}</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">{{ $stat['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= PROGRAM STUDI ================= --}}
    <section class="section-space bg-white" aria-labelledby="judul-prodi">
        <div class="container-page">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <x-section-header
                    id="judul-prodi"
                    eyebrow="Program Studi"
                    title="Pilihan Program Vokasi Unggulan"
                    description="Kurikulum dirancang bersama industri, 60% pembelajaran berbasis praktik, dan magang enam bulan di mitra hotel, maskapai, serta perusahaan perjalanan terkemuka."
                />
                <div class="hidden shrink-0 lg:block">
                    <x-button :href="route('prodi.index')" variant="outline" icon-right="arrow-right">Lihat Semua Prodi</x-button>
                </div>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-7">
                @forelse ($prodis as $prodi)
                    <x-prodi-card :prodi="$prodi" />
                @empty
                    <div class="sm:col-span-2 lg:col-span-3">
                        <x-empty-state title="Belum ada program studi" description="Program studi aktif akan segera ditampilkan di sini." icon="graduation-cap" />
                    </div>
                @endforelse
            </div>

            <div class="mt-8 lg:hidden">
                <x-button :href="route('prodi.index')" variant="outline" icon-right="arrow-right" class="w-full sm:w-auto">Lihat Semua Prodi</x-button>
            </div>
        </div>
    </section>

    {{-- ================= WISATA EDUKASI ================= --}}
    <section class="relative overflow-hidden bg-[#0F2A44] py-16 text-white md:py-20 lg:py-24" aria-labelledby="judul-wisata">
        <div class="pointer-events-none absolute inset-0 bg-navy-glow" aria-hidden="true"></div>
        <div class="pointer-events-none absolute inset-0 bg-grid-pattern opacity-40" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -left-24 top-1/3 h-72 w-72 rounded-full bg-[#C89B3C]/10 blur-3xl" aria-hidden="true"></div>

        <div class="container-page relative">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <x-section-header
                    id="judul-wisata"
                    theme="dark"
                    eyebrow="Wisata Edukasi"
                    title="Belajar Langsung di Dunia Industri"
                    description="Paket kunjungan edukatif untuk sekolah, kampus, instansi, dan komunitas — merasakan praktik nyata di Teaching Hotel, dapur profesional, dan laboratorium travel kami."
                />
                <div class="hidden shrink-0 lg:block">
                    <x-button :href="route('wisata-edukasi.index')" variant="gold" icon-right="arrow-right">Semua Paket</x-button>
                </div>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-7">
                @forelse ($packages as $package)
                    <x-tour-card :tour-package="$package" />
                @empty
                    <div class="sm:col-span-2 lg:col-span-3">
                        <x-empty-state title="Belum ada paket wisata edukasi" description="Paket edukatif akan segera diumumkan." icon="compass" />
                    </div>
                @endforelse
            </div>

            <div class="mt-8 lg:hidden">
                <x-button :href="route('wisata-edukasi.index')" variant="gold" icon-right="arrow-right" class="w-full sm:w-auto">Lihat Semua Paket</x-button>
            </div>
        </div>
    </section>

    {{-- ================= GALERI ================= --}}
    <section class="section-space bg-[#F8FAFC]" aria-labelledby="judul-galeri">
        <div class="container-page">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <x-section-header
                    id="judul-galeri"
                    eyebrow="Galeri Kampus"
                    title="Momen & Fasilitas yang Berbicara"
                    description="Intip keseharian mahasiswa berlatih di Teaching Hotel, berkreasi di dapur kuliner, hingga momen kebersamaan seluruh keluarga besar kampus."
                />
                <div class="hidden shrink-0 lg:block">
                    <x-button :href="route('galeri.index')" variant="outline" icon-right="arrow-right">Buka Galeri</x-button>
                </div>
            </div>

            @if ($homeGallery->isNotEmpty())
                <div class="mt-12 grid auto-rows-[150px] grid-cols-2 gap-4 sm:auto-rows-[180px] lg:auto-rows-[200px] lg:grid-cols-4">
                    @foreach ($homeGallery as $gallery)
                        @php
                            $isVideo = $gallery->media_type === 'video';
                            $mediaSrc = $isVideo ? \App\Support\Media::galleryThumbnail($gallery->file_path, 'video') : $gallery->file_path;
                            $span = $gallerySpans[$loop->index] ?? 'col-span-1 row-span-1';
                            $kategori = \App\Support\Format::kategoriGaleri($gallery->kategori);
                        @endphp
                        <a href="{{ route('galeri.index', ['kategori' => $gallery->kategori]) }}"
                            class="group relative overflow-hidden rounded-2xl bg-slate-200 shadow-sm {{ $span }}"
                            aria-label="Lihat {{ $gallery->judul }} di galeri">
                            <x-img :src="$mediaSrc" fallback="images/placeholder-gallery.svg" :alt="$gallery->judul"
                                class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110" />
                            <span class="absolute inset-0 bg-gradient-to-t from-[#081627]/85 via-[#0F2A44]/10 to-transparent" aria-hidden="true"></span>

                            @if ($isVideo)
                                <span class="absolute left-1/2 top-1/2 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border border-white/30 bg-[#C89B3C] text-[#0F2A44] shadow-lg transition-transform duration-300 group-hover:scale-110">
                                    <x-icon name="play" class="ml-0.5 h-6 w-6" />
                                </span>
                            @endif

                            <span class="absolute left-3 top-3">
                                <x-badge :variant="$kategori['variant']">{{ $kategori['label'] }}</x-badge>
                            </span>

                            <span class="absolute inset-x-0 bottom-0 flex items-center justify-between gap-3 p-4">
                                <span class="line-clamp-1 text-sm font-bold text-white">{{ $gallery->judul }}</span>
                                <x-icon name="arrow-up-right" class="h-4 w-4 shrink-0 text-white/70 transition-colors group-hover:text-[#E8C878]" />
                            </span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="mt-12">
                    <x-empty-state title="Galeri masih kosong" description="Dokumentasi kegiatan kampus akan segera ditambahkan." icon="play" />
                </div>
            @endif

            <div class="mt-8 lg:hidden">
                <x-button :href="route('galeri.index')" variant="outline" icon-right="arrow-right" class="w-full sm:w-auto">Buka Galeri</x-button>
            </div>
        </div>
    </section>

    {{-- ================= BERITA ================= --}}
    <section class="section-space bg-white" aria-labelledby="judul-berita">
        <div class="container-page">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <x-section-header
                    id="judul-berita"
                    eyebrow="Berita & Agenda"
                    title="Kabar Terbaru dari Kampus"
                    description="Informasi penerimaan mahasiswa baru, agenda akademik, prestasi mahasiswa, dan pengumuman resmi lainnya."
                />
                <div class="hidden shrink-0 lg:block">
                    <x-button :href="route('berita.index')" variant="outline" icon-right="arrow-right">Semua Berita</x-button>
                </div>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-7">
                @forelse ($beritas as $berita)
                    <x-berita-card :berita="$berita" />
                @empty
                    <div class="sm:col-span-2 lg:col-span-3">
                        <x-empty-state title="Belum ada berita" description="Kabar terbaru dari kampus akan segera hadir." icon="book-open" />
                    </div>
                @endforelse
            </div>

            <div class="mt-8 lg:hidden">
                <x-button :href="route('berita.index')" variant="outline" icon-right="arrow-right" class="w-full sm:w-auto">Semua Berita</x-button>
            </div>
        </div>
    </section>

    {{-- ================= MITRA ================= --}}
    <section class="border-t border-slate-200/70 bg-[#F8FAFC] pb-4 pt-16 md:pt-20" aria-labelledby="judul-mitra">
        <div class="container-page">
            <div class="mx-auto max-w-2xl text-center">
                <p class="inline-flex items-center gap-2.5 text-[11px] font-bold uppercase tracking-[0.22em] text-[#C89B3C]">
                    <span class="h-px w-7 bg-[#C89B3C]" aria-hidden="true"></span>
                    Jaringan Industri
                    <span class="h-px w-7 bg-[#C89B3C]" aria-hidden="true"></span>
                </p>
                <h2 id="judul-mitra" class="mt-4 text-balance text-2xl font-bold tracking-tight text-[#0F2A44] sm:text-3xl">
                    Dipercaya oleh Mitra Industri Global
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                    Mahasiswa kami belajar, magang, dan berkarier bersama perusahaan terkemuka di sektor perhotelan, penerbangan, perjalanan wisata, dan teknologi pariwisata.
                </p>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($mitras as $mitra)
                    <x-partner-card :mitra="$mitra" />
                @empty
                    <p class="col-span-full text-center text-sm text-slate-500">Daftar mitra industri segera tersedia.</p>
                @endforelse
            </div>

            <div class="mt-10 flex justify-center">
                <x-button :href="route('karier.index')" variant="ghost" icon-right="arrow-right">Lihat Semua Mitra &amp; Program Karier</x-button>
            </div>
        </div>
    </section>

    {{-- ================= CTA ================= --}}
    <x-cta-banner />
@endsection
