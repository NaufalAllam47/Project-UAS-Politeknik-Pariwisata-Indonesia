@extends('layouts.app')

@section('title', 'Galeri Kampus')
@section('meta_description', 'Galeri foto dan video Politeknik Pariwisata Indonesia: fasilitas kampus, praktik mahasiswa, event, dan kegiatan wisata edukasi.')
@section('og_image', asset('images/hero-campus.svg'))

@section('content')
    <x-page-header
        eyebrow="Dokumentasi Kegiatan"
        title="Galeri Kampus"
        description="Jelajahi suasana belajar, fasilitas praktik, dan momen kebersamaan di Politeknik Pariwisata Indonesia melalui dokumentasi foto dan video pilihan."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Galeri', 'url' => null],
        ]"
    />

    <section class="section-space bg-[#F8FAFC]" aria-labelledby="judul-galeri"
        x-data="galleryLightbox(@js($lightboxItems))"
        x-effect="document.body.classList.toggle('overflow-hidden', open)"
        @keydown.escape.window="close()"
        @keydown.arrow-right.window="next()"
        @keydown.arrow-left.window="prev()">
        <div class="container-page">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <x-section-header
                    id="judul-galeri"
                    eyebrow="Album Kampus"
                    title="Momen & Fasilitas dalam Bingkai"
                    description="Gunakan filter kategori untuk menelusuri dokumentasi sesuai minat Anda, lalu klik gambar untuk melihatnya dalam ukuran penuh."
                />
                <p class="inline-flex items-center gap-2 self-start rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 lg:self-auto">
                    <x-icon name="layers" class="h-4 w-4 text-[#C89B3C]" />
                    {{ $galleries->count() }} dokumentasi ditampilkan
                </p>
            </div>

            {{-- Filter Kategori --}}
            <nav class="mt-9 flex flex-wrap items-center gap-2" aria-label="Filter kategori galeri">
                @foreach ($kategoriTabs as $tab)
                    @php $active = $kategori === $tab['key']; @endphp
                    <a href="{{ route('galeri.index', $tab['key'] !== '' ? ['kategori' => $tab['key']] : []) }}"
                        @if ($active) aria-current="page" @endif
                        class="inline-flex items-center gap-2 rounded-full border px-4 py-2.5 text-sm font-semibold transition-all duration-200 {{ $active ? 'border-[#0F2A44] bg-[#0F2A44] text-white shadow-sm' : 'border-slate-200 bg-white text-slate-600 hover:border-[#C89B3C]/60 hover:text-[#0F2A44]' }}">
                        <span>{{ $tab['label'] }}</span>
                        <span class="rounded-full px-2 py-0.5 text-[11px] font-bold leading-none {{ $active ? 'bg-white/15 text-[#E8C878]' : 'bg-slate-100 text-slate-500' }}">{{ $tab['count'] }}</span>
                    </a>
                @endforeach
            </nav>

            {{-- Grid Galeri --}}
            @if ($galleries->isNotEmpty())
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($galleries as $gallery)
                        @php
                            $isVideo = $gallery->media_type === 'video';
                            $kategoriInfo = \App\Support\Format::kategoriGaleri($gallery->kategori);
                            $mediaSrc = \App\Support\Media::galleryThumbnail($gallery->file_path, $gallery->media_type);
                        @endphp
                        <figure class="group">
                            <button type="button" @click="show({{ $loop->index }})"
                                class="relative block w-full overflow-hidden rounded-2xl bg-slate-200 text-left shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-soft focus-visible:ring-2 focus-visible:ring-[#C89B3C]"
                                aria-label="Perbesar dokumentasi {{ $gallery->judul }}">
                                <span class="relative block aspect-[4/3] overflow-hidden">
                                    <x-img :src="$mediaSrc" fallback="images/placeholder-gallery.svg" :alt="$gallery->judul"
                                        class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110" />
                                    <span class="absolute inset-0 bg-gradient-to-t from-[#081627]/90 via-[#0F2A44]/15 to-transparent" aria-hidden="true"></span>

                                    @if ($isVideo)
                                        <span class="absolute left-1/2 top-1/2 flex h-16 w-16 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border border-white/30 bg-[#C89B3C] text-[#0F2A44] shadow-xl transition-transform duration-300 group-hover:scale-110">
                                            <x-icon name="play" class="ml-1 h-7 w-7" />
                                        </span>
                                    @endif

                                    <span class="absolute left-4 top-4">
                                        <x-badge :variant="$kategoriInfo['variant']">{{ $kategoriInfo['label'] }}</x-badge>
                                    </span>

                                    @unless ($isVideo)
                                        <span class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full border border-white/25 bg-black/35 text-white opacity-0 backdrop-blur-sm transition-opacity duration-300 group-hover:opacity-100">
                                            <x-icon name="search" class="h-4 w-4" />
                                        </span>
                                    @endunless

                                    <span class="absolute inset-x-0 bottom-0 p-5">
                                        <span class="block text-base font-bold leading-snug text-white">{{ $gallery->judul }}</span>
                                        @if ($gallery->caption)
                                            <span class="mt-1 line-clamp-2 block text-xs leading-relaxed text-white/70">{{ $gallery->caption }}</span>
                                        @endif
                                    </span>
                                </span>
                            </button>
                        </figure>
                    @endforeach
                </div>
            @else
                <div class="mt-10">
                    <x-empty-state
                        title="Belum ada dokumentasi"
                        description="Belum ada foto atau video pada kategori ini. Silakan pilih kategori lain."
                        icon="play"
                    >
                        <div class="mt-6">
                            <x-button :href="route('galeri.index')" variant="navy" size="sm" icon="filter">Lihat Semua Galeri</x-button>
                        </div>
                    </x-empty-state>
                </div>
            @endif
        </div>

        {{-- ================= LIGHTBOX MODAL ================= --}}
        <div x-show="open" x-cloak
            x-transition:enter="lightbox-enter ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="lightbox-enter ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[90] flex items-center justify-center bg-[#050D18]/95 p-4 backdrop-blur-sm sm:p-8"
            role="dialog" aria-modal="true" aria-label="Pratinjau dokumentasi galeri"
            @click.self="close()">
            {{-- Tombol Tutup --}}
            <button type="button" @click="close()"
                class="absolute right-4 top-4 z-20 inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white transition-colors hover:bg-[#C89B3C] hover:text-[#0F2A44] sm:right-8 sm:top-8"
                aria-label="Tutup pratinjau">
                <x-icon name="x" class="h-5 w-5" />
            </button>

            {{-- Tombol Sebelumnya --}}
            <button type="button" @click="prev()" x-show="count > 1"
                class="absolute left-2 top-1/2 z-20 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white transition-colors hover:bg-[#C89B3C] hover:text-[#0F2A44] sm:left-6 sm:h-12 sm:w-12"
                aria-label="Dokumentasi sebelumnya">
                <x-icon name="chevron-left" class="h-5 w-5" />
            </button>

            {{-- Tombol Berikutnya --}}
            <button type="button" @click="next()" x-show="count > 1"
                class="absolute right-2 top-1/2 z-20 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white transition-colors hover:bg-[#C89B3C] hover:text-[#0F2A44] sm:right-6 sm:h-12 sm:w-12"
                aria-label="Dokumentasi berikutnya">
                <x-icon name="chevron-right" class="h-5 w-5" />
            </button>

            {{-- Konten Lightbox --}}
            <div class="relative z-10 flex max-h-full w-full max-w-5xl flex-col items-center" @click.stop>
                <template x-if="open && current && current.media_type === 'image'">
                    <img :src="current.url" :alt="current.judul" class="max-h-[70vh] w-auto max-w-full rounded-2xl object-contain shadow-2xl">
                </template>

                <template x-if="open && current && current.media_type === 'video' && current.embed_url">
                    <div class="aspect-video w-full max-w-4xl overflow-hidden rounded-2xl bg-black shadow-2xl">
                        <iframe :src="current.embed_url" :title="current.judul" class="h-full w-full"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                </template>

                <template x-if="open && current && current.media_type === 'video' && ! current.embed_url">
                    <video :src="current.url" class="max-h-[70vh] w-full max-w-4xl rounded-2xl bg-black shadow-2xl" controls playsinline></video>
                </template>

                <div class="mt-5 w-full max-w-3xl rounded-2xl border border-white/10 bg-white/[0.06] px-5 py-4 text-center backdrop-blur-sm sm:px-6">
                    <div class="flex flex-wrap items-center justify-center gap-2">
                        <span class="rounded-full bg-[#C89B3C]/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#E8C878]" x-text="current ? current.kategori : ''"></span>
                        <span class="font-mono text-[11px] font-semibold tabular-nums text-white/45" x-text="(index + 1) + ' / ' + count"></span>
                    </div>
                    <h3 class="mt-2 font-display text-lg font-bold leading-snug text-white sm:text-xl" x-text="current ? current.judul : ''"></h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-white/65" x-show="current && current.caption" x-text="current ? current.caption : ''"></p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= CTA KUNJUNGAN ================= --}}
    <section class="pb-16 md:pb-20 lg:pb-24" aria-labelledby="judul-kunjungan">
        <div class="container-page">
            <div class="relative overflow-hidden rounded-[2rem] bg-[#0F2A44] px-6 py-12 text-white shadow-soft sm:px-10 lg:px-14">
                <div class="pointer-events-none absolute inset-0 bg-navy-glow" aria-hidden="true"></div>
                <div class="pointer-events-none absolute inset-0 bg-grid-pattern opacity-50" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full border border-[#D4AF37]/25" aria-hidden="true"></div>

                <div class="relative flex flex-col items-start gap-8 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-2xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-[#D4AF37]/30 bg-[#D4AF37]/10 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-[0.2em] text-[#E8C878]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#D4AF37]" aria-hidden="true"></span>
                            Kunjungan Kampus
                        </p>
                        <h2 id="judul-kunjungan" class="mt-4 text-balance font-display text-3xl font-bold leading-tight tracking-tight sm:text-4xl">
                            Ingin Melihat Langsung Suasana Kampus?
                        </h2>
                        <p class="mt-4 text-sm leading-relaxed text-white/70 sm:text-base">
                            Ikuti paket wisata edukasi kami untuk merasakan pengalaman belajar langsung di Teaching Hotel, dapur praktik, dan laboratorium kampus.
                        </p>
                    </div>
                    <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row lg:flex-col xl:flex-row">
                        <x-button :href="route('wisata-edukasi.index')" variant="gold" size="lg" icon="compass">Lihat Paket Wisata Edukasi</x-button>
                        <x-button :href="route('kontak.index')" variant="outline-light" size="lg" icon="mail">Hubungi Kami</x-button>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
