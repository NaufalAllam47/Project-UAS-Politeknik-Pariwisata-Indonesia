@extends('layouts.app')

@php
    $program = $tourPackage->programStudi ?? null;
    $metaDescription = \Illuminate\Support\Str::limit(preg_replace('/\s+/u', ' ', strip_tags((string) $tourPackage->deskripsi)) ?? '', 155);
@endphp

@section('title', $tourPackage->nama_paket)
@section('meta_description', $metaDescription ?: 'Paket wisata edukasi ' . $tourPackage->nama_paket . ' di Politeknik Pariwisata Indonesia.')
@section('og_image', asset('images/hero-campus.svg'))

@section('content')
    <x-page-header
        eyebrow="Paket Wisata Edukasi"
        :title="$tourPackage->nama_paket"
        :description="\Illuminate\Support\Str::limit((string) $tourPackage->deskripsi, 170)"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Wisata Edukasi', 'url' => route('wisata-edukasi.index')],
            ['label' => $tourPackage->nama_paket, 'url' => null],
        ]"
    >
        @if ($tourPackage->durasi)
            <x-badge variant="gold" class="gap-1.5">
                <x-icon name="clock" class="h-3.5 w-3.5" />
                Durasi {{ $tourPackage->durasi }}
            </x-badge>
        @endif
        @if ($program)
            <x-badge variant="glass">{{ $program->nama }}</x-badge>
        @endif
        <x-button :href="$waLink" target="_blank" variant="gold" size="md" icon="whatsapp">Pesan via WhatsApp</x-button>
    </x-page-header>

    {{-- ================= DETAIL PAKET ================= --}}
    <section class="section-space bg-white">
        <div class="container-page">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-12">
                {{-- Konten Utama --}}
                <div class="lg:col-span-8">
                    <figure class="relative overflow-hidden rounded-3xl bg-slate-100 shadow-soft">
                        <x-img :src="$tourPackage->thumbnail_path" fallback="images/placeholder-package.svg" loading="eager"
                            :alt="'Kegiatan paket wisata edukasi ' . $tourPackage->nama_paket"
                            class="aspect-[16/10] w-full object-cover" />
                        <span class="absolute inset-0 bg-gradient-to-t from-[#081627]/70 via-transparent to-transparent" aria-hidden="true"></span>
                        <figcaption class="absolute inset-x-0 bottom-0 flex flex-wrap items-end justify-between gap-3 p-5 sm:p-7">
                            <div class="flex flex-wrap gap-2">
                                @if ($tourPackage->durasi)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#C89B3C] px-3.5 py-1.5 text-xs font-bold text-[#0F2A44]">
                                        <x-icon name="clock" class="h-4 w-4" />
                                        {{ $tourPackage->durasi }}
                                    </span>
                                @endif
                                @if ($tourPackage->kapasitas_min || $tourPackage->kapasitas_max)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-black/55 px-3.5 py-1.5 text-xs font-bold text-white backdrop-blur-sm">
                                        <x-icon name="users" class="h-4 w-4 text-[#E8C878]" />
                                        {{ $tourPackage->kapasitas_min ?: '-' }}–{{ $tourPackage->kapasitas_max ?: '-' }} peserta
                                    </span>
                                @endif
                            </div>
                            @if ($program)
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-white/90">
                                    <x-icon name="graduation-cap" class="h-4 w-4 text-[#E8C878]" />
                                    {{ $program->nama }}
                                </span>
                            @endif
                        </figcaption>
                    </figure>

                    {{-- Deskripsi --}}
                    <div class="mt-10">
                        <x-section-header eyebrow="Tentang Paket" title="Deskripsi Kegiatan" />
                        <div class="mt-6 space-y-4 text-[0.95rem] leading-relaxed text-slate-600 sm:text-base">
                            @forelse ($deskripsiParagraphs as $paragraph)
                                <p @if ($loop->first) class="text-slate-700" @endif>{{ $paragraph }}</p>
                            @empty
                                <p>Deskripsi paket akan segera dilengkapi.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Fasilitas Termasuk --}}
                    <div class="mt-10 rounded-3xl border border-slate-200/80 bg-[#F8FAFC] p-6 sm:p-8">
                        <div class="flex items-center gap-3">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#0F2A44] text-[#E8C878]">
                                <x-icon name="check-circle" class="h-6 w-6" />
                            </span>
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#C89B3C]">Fasilitas</p>
                                <h2 class="mt-0.5 font-display text-xl font-bold text-[#0F2A44]">Yang Termasuk dalam Paket</h2>
                            </div>
                        </div>

                        @if (count($fasilitas))
                            <ul class="mt-7 grid gap-3.5 sm:grid-cols-2">
                                @foreach ($fasilitas as $item)
                                    <li class="flex items-start gap-3 rounded-xl border border-slate-200/70 bg-white px-4 py-3.5 text-sm text-slate-700 shadow-sm">
                                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#DCFCE7] text-[#15803D]">
                                            <x-icon name="check" class="h-3.5 w-3.5" />
                                        </span>
                                        <span class="leading-relaxed">{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="mt-5 text-sm text-slate-500">Rincian fasilitas paket akan segera dilengkapi.</p>
                        @endif

                        <p class="mt-5 flex items-start gap-2 text-xs leading-relaxed text-slate-500">
                            <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-[#C89B3C]" />
                            Kebutuhan tambahan seperti transportasi lokal, penginapan, atau permintaan khusus dapat didiskusikan bersama tim Humas saat konfirmasi pemesanan.
                        </p>
                    </div>

                    {{-- Galeri Paket --}}
                    @if ($galleries->isNotEmpty())
                        <div class="mt-10">
                            <x-section-header eyebrow="Dokumentasi" title="Galeri Kegiatan Paket" />

                            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($galleries as $item)
                                    @php
                                        $isVideo = $item->media_type === 'video';
                                        $mediaSrc = \App\Support\Media::galleryThumbnail($item->file_path, $item->media_type);
                                    @endphp
                                    <figure class="group relative overflow-hidden rounded-2xl bg-slate-200 shadow-sm">
                                        <a href="{{ route('galeri.index', ['kategori' => $item->kategori]) }}" class="block" aria-label="Lihat {{ $item->judul }} di galeri">
                                            <div class="relative aspect-[4/3] overflow-hidden">
                                                <x-img :src="$mediaSrc" fallback="images/placeholder-gallery.svg" :alt="$item->judul" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                                <span class="absolute inset-0 bg-gradient-to-t from-[#081627]/75 via-transparent to-transparent" aria-hidden="true"></span>
                                                @if ($isVideo)
                                                    <span class="absolute left-1/2 top-1/2 flex h-12 w-12 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-[#C89B3C] text-[#0F2A44] shadow-lg">
                                                        <x-icon name="play" class="ml-0.5 h-5 w-5" />
                                                    </span>
                                                @endif
                                            </div>
                                            <figcaption class="absolute inset-x-0 bottom-0 p-4">
                                                <p class="line-clamp-1 text-sm font-bold text-white">{{ $item->judul }}</p>
                                            </figcaption>
                                        </a>
                                    </figure>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Kartu Pemesanan Sticky --}}
                <aside class="lg:col-span-4" aria-label="Pemesanan paket">
                    <div class="lg:sticky lg:top-28">
                        <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-soft">
                            <div class="relative overflow-hidden bg-[#0F2A44] px-6 py-6 text-white">
                                <div class="pointer-events-none absolute inset-0 bg-navy-glow" aria-hidden="true"></div>
                                <div class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full border border-[#D4AF37]/25" aria-hidden="true"></div>
                                <div class="relative">
                                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#E8C878]">Harga Paket</p>
                                    <p class="mt-2 font-mono text-[2rem] font-semibold leading-none tabular-nums text-white">{{ \App\Support\Format::rupiah($tourPackage->harga) }}</p>
                                    <p class="mt-2 text-xs text-white/60">per peserta · minimal {{ $tourPackage->kapasitas_min ?: 1 }} peserta</p>
                                </div>
                            </div>

                            <div class="p-6">
                                <dl class="space-y-3.5 text-sm">
                                    <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-3.5">
                                        <dt class="inline-flex items-center gap-2 text-slate-500">
                                            <x-icon name="clock" class="h-4 w-4 text-[#C89B3C]" />
                                            Durasi
                                        </dt>
                                        <dd class="font-semibold text-[#0F2A44]">{{ $tourPackage->durasi ?: 'Fleksibel' }}</dd>
                                    </div>
                                    <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-3.5">
                                        <dt class="inline-flex items-center gap-2 text-slate-500">
                                            <x-icon name="users" class="h-4 w-4 text-[#C89B3C]" />
                                            Kapasitas
                                        </dt>
                                        <dd class="font-semibold text-[#0F2A44]">
                                            {{ $tourPackage->kapasitas_min ?: '-' }}–{{ $tourPackage->kapasitas_max ?: '-' }} orang
                                        </dd>
                                    </div>
                                    <div class="flex items-center justify-between gap-4">
                                        <dt class="inline-flex items-center gap-2 text-slate-500">
                                            <x-icon name="graduation-cap" class="h-4 w-4 text-[#C89B3C]" />
                                            Program Studi
                                        </dt>
                                        <dd class="text-right font-semibold text-[#0F2A44]">
                                            @if ($program)
                                                <a href="{{ route('prodi.show', $program) }}" class="underline decoration-[#C89B3C]/50 decoration-2 underline-offset-4 transition-colors hover:text-[#B4842A]">{{ $program->nama }}</a>
                                            @else
                                                Umum
                                            @endif
                                        </dd>
                                    </div>
                                </dl>

                                <div class="mt-6 space-y-2.5">
                                    <x-button :href="$waLink" target="_blank" variant="whatsapp" size="lg" icon="whatsapp" class="w-full">
                                        Pesan via WhatsApp
                                    </x-button>
                                    <x-button :href="$waKonsultasi" target="_blank" variant="outline" size="md" icon="message-circle" class="w-full">
                                        Tanya Dulu ke Humas
                                    </x-button>
                                </div>

                                <p class="mt-4 text-center text-xs leading-relaxed text-slate-500">
                                    Tombol pesan akan membuka WhatsApp dengan detail paket yang sudah terisi otomatis.
                                </p>

                                <ul class="mt-6 space-y-2.5 border-t border-slate-100 pt-5 text-xs text-slate-600">
                                    <li class="flex items-center gap-2.5">
                                        <x-icon name="check-circle" class="h-4 w-4 shrink-0 text-[#C89B3C]" />
                                        Konfirmasi ketersediaan jadwal cepat
                                    </li>
                                    <li class="flex items-center gap-2.5">
                                        <x-icon name="check-circle" class="h-4 w-4 shrink-0 text-[#C89B3C]" />
                                        Pendampingan instruktur &amp; sertifikat
                                    </li>
                                    <li class="flex items-center gap-2.5">
                                        <x-icon name="check-circle" class="h-4 w-4 shrink-0 text-[#C89B3C]" />
                                        Dapat disesuaikan untuk rombongan
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="mt-4 rounded-2xl border border-slate-200/80 bg-[#F8FAFC] p-5 text-center">
                            <p class="text-xs leading-relaxed text-slate-600">
                                Ingin paket khusus atau jadwal alternatif?
                            </p>
                            <a href="{{ route('kontak.index') }}" class="mt-1.5 inline-flex items-center gap-1.5 text-sm font-bold text-[#0F2A44] transition-colors hover:text-[#B4842A]">
                                Hubungi Humas
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- ================= PAKET LAINNYA ================= --}}
    @if ($related->isNotEmpty())
        <section class="section-space bg-[#F8FAFC]" aria-labelledby="judul-paket-lainnya">
            <div class="container-page">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <x-section-header
                        id="judul-paket-lainnya"
                        eyebrow="Pilihan Lain"
                        title="Paket Wisata Edukasi Lainnya"
                        description="Jelajahi pengalaman belajar lain yang mungkin sesuai untuk rombongan Anda."
                    />
                    <div class="hidden shrink-0 lg:block">
                        <x-button :href="route('wisata-edukasi.index')" variant="outline" icon-right="arrow-right">Semua Paket</x-button>
                    </div>
                </div>

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-7">
                    @foreach ($related as $item)
                        <x-tour-card :tour-package="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-banner
        title="Tertarik Bergabung Menjadi Mahasiswa Kami?"
        description="Selain wisata edukasi, kami membuka pendaftaran mahasiswa baru tahun akademik 2027/2028. Mulai perjalanan karier global Anda bersama Politeknik Pariwisata Indonesia."
    />
@endsection
