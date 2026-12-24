@extends('layouts.app')

@php
    $pageTitle = $programStudi->nama;
    $pageDescription = \Illuminate\Support\Str::limit(preg_replace('/\s+/u', ' ', strip_tags((string) $programStudi->deskripsi)) ?? '', 155);
    $cover = $programStudi->gambar_path ?? \App\Support\Media::prodiCover($programStudi->slug);
    $akreditasi = trim((string) ($programStudi->akreditasi ?? ''));
    $isUnggul = strtolower($akreditasi) === 'unggul';
    $deskripsiParagraphs = \App\Support\Format::paragraphs($programStudi->deskripsi);
    $waKonsultasi = \App\Support\WhatsApp::link('Halo Humas, saya ingin berkonsultasi mengenai program studi ' . $programStudi->nama . '.');
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription ?: 'Program studi ' . $programStudi->nama . ' di Politeknik Pariwisata Indonesia.')
@section('og_image', asset('images/hero-campus.svg'))

@section('content')
    <x-page-header
        :eyebrow="'Program Studi · ' . $programStudi->jenjang"
        :title="$programStudi->nama"
        :description="\Illuminate\Support\Str::limit((string) $programStudi->deskripsi, 180)"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Program Studi', 'url' => route('prodi.index')],
            ['label' => $programStudi->nama, 'url' => null],
        ]"
    >
        <x-badge variant="gold">{{ $programStudi->jenjang }}</x-badge>
        <x-badge :variant="$isUnggul ? 'success' : 'warning'">{{ $akreditasi !== '' ? 'Akreditasi ' . $akreditasi : 'Terakreditasi' }}</x-badge>
        <x-button :href="route('pmb')" variant="gold" size="md" icon="graduation-cap">Daftar PMB</x-button>
        <x-button :href="$waKonsultasi" target="_blank" variant="outline-light" size="md" icon="whatsapp">Tanya Humas</x-button>
    </x-page-header>

    {{-- ================= RINGKASAN PRODI ================= --}}
    <section class="section-space bg-white" aria-labelledby="judul-tentang-prodi">
        <div class="container-page">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-7">
                    <x-section-header
                        id="judul-tentang-prodi"
                        eyebrow="Tentang Program Studi"
                        title="Profil & Kompetensi Lulusan"
                    />

                    <div class="mt-7 space-y-5 text-[0.95rem] leading-relaxed text-slate-600 sm:text-base">
                        @forelse ($deskripsiParagraphs as $paragraph)
                            <p @if ($loop->first) class="text-slate-700" @endif>{{ $paragraph }}</p>
                        @empty
                            <p>Deskripsi program studi akan segera dilengkapi.</p>
                        @endforelse
                    </div>

                    <div class="mt-9 grid gap-4 sm:grid-cols-2">
                        <div class="flex items-start gap-4 rounded-2xl border border-slate-200/80 bg-[#F8FAFC] p-5">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#0F2A44] text-[#E8C878]">
                                <x-icon name="graduation-cap" class="h-5 w-5" />
                            </span>
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Gelar Lulusan</p>
                                <p class="mt-1 text-sm font-bold leading-snug text-[#0F2A44]">{{ $gelar }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 rounded-2xl border border-slate-200/80 bg-[#F8FAFC] p-5">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#0F2A44] text-[#E8C878]">
                                <x-icon name="clock" class="h-5 w-5" />
                            </span>
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Masa Studi</p>
                                <p class="mt-1 text-sm font-bold leading-snug text-[#0F2A44]">{{ $masaStudi }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Statistik kecil --}}
                    <dl class="mt-6 grid grid-cols-3 divide-x divide-slate-200 rounded-2xl border border-slate-200/80 bg-white py-5 text-center shadow-sm">
                        <div class="flex flex-col-reverse px-3">
                            <dt class="mt-1 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Fasilitas Praktik</dt>
                            <dd class="font-display text-2xl font-bold text-[#0F2A44]">{{ $fasilitas->count() }}</dd>
                        </div>
                        <div class="flex flex-col-reverse px-3">
                            <dt class="mt-1 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Paket Edukasi</dt>
                            <dd class="font-display text-2xl font-bold text-[#0F2A44]">{{ $paket->count() }}</dd>
                        </div>
                        <div class="flex flex-col-reverse px-3">
                            <dt class="mt-1 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Prospek Karier</dt>
                            <dd class="font-display text-2xl font-bold text-[#0F2A44]">{{ count($prospek) }}</dd>
                        </div>
                    </dl>
                </div>

                <aside class="lg:col-span-5" aria-label="Ringkasan program studi">
                    <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-card lg:sticky lg:top-28">
                        <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                            <x-img :src="$cover" fallback="images/placeholder-prodi.svg" :alt="'Suasana praktik program studi ' . $programStudi->nama" class="h-full w-full object-cover" />
                            <span class="absolute inset-0 bg-gradient-to-t from-[#0F2A44]/70 via-transparent to-transparent" aria-hidden="true"></span>
                            <span class="absolute bottom-4 left-4 flex flex-wrap gap-2">
                                <x-badge variant="navy">{{ $programStudi->jenjang }}</x-badge>
                                <x-badge :variant="$isUnggul ? 'gold' : 'warning'">{{ $akreditasi !== '' ? 'Akreditasi ' . $akreditasi : 'Terakreditasi' }}</x-badge>
                            </span>
                        </div>

                        <div class="p-6 sm:p-7">
                            <h2 class="font-display text-xl font-bold text-[#0F2A44]">Ringkasan Program</h2>
                            <dl class="mt-5 space-y-4 text-sm">
                                <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3">
                                    <dt class="text-slate-500">Nama Program</dt>
                                    <dd class="text-right font-semibold text-[#0F2A44]">{{ $programStudi->nama }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3">
                                    <dt class="text-slate-500">Jenjang</dt>
                                    <dd class="text-right font-semibold text-[#0F2A44]">{{ $programStudi->jenjang }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3">
                                    <dt class="text-slate-500">Gelar</dt>
                                    <dd class="text-right font-semibold text-[#0F2A44]">{{ $gelar }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3">
                                    <dt class="text-slate-500">Masa Studi</dt>
                                    <dd class="text-right font-semibold text-[#0F2A44]">{{ $masaStudi }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-4">
                                    <dt class="text-slate-500">Akreditasi</dt>
                                    <dd class="text-right font-semibold text-[#0F2A44]">{{ $akreditasi !== '' ? $akreditasi : 'Terakreditasi' }}</dd>
                                </div>
                            </dl>

                            <div class="mt-6 grid gap-2.5 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                                <x-button :href="route('pmb')" variant="gold" size="md" icon="graduation-cap" class="w-full">Daftar PMB</x-button>
                                <x-button :href="$waKonsultasi" target="_blank" variant="whatsapp" size="md" icon="whatsapp" class="w-full">Konsultasi WA</x-button>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- ================= KURIKULUM ================= --}}
    <section class="section-space relative overflow-hidden bg-[#F8FAFC]" aria-labelledby="judul-kurikulum">
        <div class="container-page">
            <x-section-header
                id="judul-kurikulum"
                align="center"
                eyebrow="Kurikulum"
                title="Tahapan Perkuliahan"
                description="Struktur kurikulum bertahap yang memadukan penguasaan konsep, praktik laboratorium, magang industri, dan proyek akhir terapan."
            />

            <ol class="relative mx-auto mt-12 max-w-4xl space-y-5 before:absolute before:left-[1.15rem] before:top-4 before:hidden before:h-[calc(100%-2rem)] before:w-px before:bg-gradient-to-b before:from-[#C89B3C]/70 before:via-[#C89B3C]/35 before:to-transparent sm:before:block">
                @foreach ($kurikulum as $tahap)
                    <li class="relative sm:pl-16">
                        <span class="absolute left-0 top-5 hidden h-10 w-10 items-center justify-center rounded-full border-4 border-[#F8FAFC] bg-[#0F2A44] font-mono text-[11px] font-semibold text-[#E8C878] shadow-sm sm:flex">
                            {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <article class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition-all duration-300 hover:border-[#C89B3C]/50 hover:shadow-card sm:p-7">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="inline-flex items-center gap-2 rounded-full bg-[#FFEFD6] px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#8A5A00]">
                                        <x-icon name="calendar" class="h-3.5 w-3.5" />
                                        {{ $tahap['tahap'] }}
                                    </p>
                                    <h3 class="mt-3 text-xl font-bold leading-snug text-[#0F2A44]">{{ $tahap['judul'] }}</h3>
                                </div>
                                <span class="hidden h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-50 text-[#C89B3C] sm:flex">
                                    <x-icon name="book-open" class="h-5 w-5" />
                                </span>
                            </div>

                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $tahap['deskripsi'] }}</p>

                            @if (! empty($tahap['mata_kuliah']))
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach ($tahap['mata_kuliah'] as $mk)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-600">
                                            <span class="h-1 w-1 rounded-full bg-[#C89B3C]" aria-hidden="true"></span>
                                            {{ $mk }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </article>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ================= PROFIL LULUSAN & PROSPEK ================= --}}
    <section class="section-space bg-white" aria-labelledby="judul-lulusan">
        <div class="container-page">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-7">
                    <x-section-header
                        id="judul-lulusan"
                        eyebrow="Profil Lulusan"
                        title="Kompetensi yang Dimiliki Alumni"
                        description="Lulusan program studi ini dibekali kompetensi teknis, kepemimpinan, dan karakter profesional yang sesuai kebutuhan dunia kerja."
                    />

                    <div class="mt-8 grid gap-4 sm:grid-cols-2">
                        @foreach ($profilLulusan as $profil)
                            <article class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:border-[#C89B3C]/50 hover:shadow-card">
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#FFEFD6] text-[#8A5A00] transition-colors duration-300 group-hover:bg-[#C89B3C] group-hover:text-[#0F2A44]">
                                    <x-icon :name="$profil['icon'] ?? 'award'" class="h-5 w-5" />
                                </span>
                                <h3 class="mt-4 font-sans text-base font-bold text-[#0F2A44]">{{ $profil['title'] }}</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $profil['description'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="relative flex h-full flex-col overflow-hidden rounded-3xl bg-[#0F2A44] p-7 text-white shadow-soft sm:p-8">
                        <div class="pointer-events-none absolute inset-0 bg-navy-glow" aria-hidden="true"></div>
                        <div class="pointer-events-none absolute inset-0 bg-grid-pattern opacity-40" aria-hidden="true"></div>
                        <div class="pointer-events-none absolute -right-14 -top-14 h-48 w-48 rounded-full border border-[#D4AF37]/25" aria-hidden="true"></div>

                        <div class="relative">
                            <div class="flex items-center gap-3">
                                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#C89B3C] text-[#0F2A44]">
                                    <x-icon name="briefcase" class="h-6 w-6" />
                                </span>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#E8C878]">Prospek Karier</p>
                                    <h3 class="mt-0.5 font-display text-xl font-bold">Peluang Profesi Lulusan</h3>
                                </div>
                            </div>

                            <p class="mt-5 text-sm leading-relaxed text-white/70">
                                Lulusan siap berkarier di berbagai sektor industri pariwisata, perhotelan, dan kuliner, baik di dalam negeri maupun mancanegara.
                            </p>

                            <ul class="mt-6 flex flex-wrap gap-2">
                                @foreach ($prospek as $karier)
                                    <li class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.07] px-3.5 py-2 text-xs font-semibold text-white/90 transition-colors hover:border-[#D4AF37]/60 hover:bg-[#D4AF37]/15">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#D4AF37]" aria-hidden="true"></span>
                                        {{ $karier }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="relative mt-auto pt-8">
                            <div class="rounded-2xl border border-white/10 bg-white/[0.06] p-5">
                                <p class="text-xs leading-relaxed text-white/65">
                                    Dapatkan wawasan karier dan rekrutmen langsung melalui Career Development Center serta mitra industri kampus.
                                </p>
                                <a href="{{ route('karier.index') }}" class="mt-3 inline-flex items-center gap-2 text-sm font-bold text-[#E8C878] transition-colors hover:text-white">
                                    Lihat Karier &amp; Mitra Industri
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= FASILITAS ================= --}}
    @if ($fasilitas->isNotEmpty())
        <section class="section-space bg-[#FBF4E4]/70" aria-labelledby="judul-fasilitas">
            <div class="container-page">
                <x-section-header
                    id="judul-fasilitas"
                    align="center"
                    eyebrow="Sarana Praktik"
                    title="Fasilitas Pendukung Pembelajaran"
                    description="Lingkungan belajar yang dirancang menyerupai operasional industri sesungguhnya untuk mengasah keterampilan mahasiswa."
                />

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($fasilitas as $item)
                        <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#C89B3C]/50 hover:shadow-soft">
                            <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                                <x-img :src="$item->gambar_path" fallback="images/placeholder-prodi.svg" :alt="'Fasilitas ' . $item->nama" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                @if ($item->kategori)
                                    <span class="absolute left-4 top-4">
                                        <x-badge variant="gold">{{ $item->kategori }}</x-badge>
                                    </span>
                                @endif
                            </div>
                            <div class="flex flex-1 flex-col p-6">
                                <h3 class="font-display text-lg font-bold leading-snug text-[#0F2A44]">{{ $item->nama }}</h3>
                                <p class="mt-2.5 text-sm leading-relaxed text-slate-600">{{ $item->deskripsi }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= PAKET WISATA EDUKASI TERKAIT ================= --}}
    @if ($paket->isNotEmpty())
        <section class="section-space bg-white" aria-labelledby="judul-paket-prodi">
            <div class="container-page">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <x-section-header
                        id="judul-paket-prodi"
                        eyebrow="Wisata Edukasi"
                        title="Paket Edukasi Program Studi Ini"
                        description="Ikuti kegiatan belajar langsung di fasilitas praktik program studi bersama instruktur dan mahasiswa."
                    />
                    <div class="hidden shrink-0 lg:block">
                        <x-button :href="route('wisata-edukasi.index')" variant="outline" icon-right="arrow-right">Semua Paket</x-button>
                    </div>
                </div>

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-7">
                    @foreach ($paket as $item)
                        <x-tour-card :tour-package="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= GALERI PRODI ================= --}}
    @if ($galeri->isNotEmpty())
        <section class="section-space bg-[#F8FAFC]" aria-labelledby="judul-galeri-prodi">
            <div class="container-page">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <x-section-header
                        id="judul-galeri-prodi"
                        eyebrow="Galeri"
                        title="Potret Kegiatan & Praktik"
                        description="Cuplikan aktivitas mahasiswa di fasilitas praktik dan kegiatan wisata edukasi program studi."
                    />
                    <div class="hidden shrink-0 lg:block">
                        <x-button :href="route('galeri.index')" variant="outline" icon-right="arrow-right">Buka Galeri</x-button>
                    </div>
                </div>

                <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($galeri as $item)
                        @php
                            $kategoriGaleri = \App\Support\Format::kategoriGaleri($item->kategori);
                            $isVideo = $item->media_type === 'video';
                            $mediaSrc = \App\Support\Media::galleryThumbnail($item->file_path, $item->media_type);
                        @endphp
                        <figure class="group relative overflow-hidden rounded-2xl bg-slate-200 shadow-sm">
                            <a href="{{ route('galeri.index', ['kategori' => $item->kategori]) }}" class="block" aria-label="Lihat {{ $item->judul }} di galeri">
                                <div class="relative aspect-[4/3] overflow-hidden">
                                    <x-img :src="$mediaSrc" fallback="images/placeholder-gallery.svg" :alt="$item->judul" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                    <span class="absolute inset-0 bg-gradient-to-t from-[#081627]/80 via-transparent to-transparent" aria-hidden="true"></span>
                                    @if ($isVideo)
                                        <span class="absolute left-1/2 top-1/2 flex h-12 w-12 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-[#C89B3C] text-[#0F2A44] shadow-lg">
                                            <x-icon name="play" class="ml-0.5 h-5 w-5" />
                                        </span>
                                    @endif
                                    <span class="absolute left-3 top-3">
                                        <x-badge :variant="$kategoriGaleri['variant']">{{ $kategoriGaleri['label'] }}</x-badge>
                                    </span>
                                </div>
                                <figcaption class="absolute inset-x-0 bottom-0 p-4">
                                    <p class="line-clamp-1 text-sm font-bold text-white">{{ $item->judul }}</p>
                                    @if ($item->caption)
                                        <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-white/70">{{ $item->caption }}</p>
                                    @endif
                                </figcaption>
                            </a>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-banner
        :title="'Siap Bergabung dengan Program ' . $programStudi->nama . '?'"
        :description="'Mulai langkah karier global Anda bersama Politeknik Pariwisata Indonesia. Pendaftaran mahasiswa baru tahun akademik 2027/2028 telah dibuka.'"
    />
@endsection
