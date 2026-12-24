@extends('layouts.app')

@section('title', 'Berita, Agenda & Pengumuman')
@section('meta_description', 'Kabar terbaru, agenda kegiatan, dan pengumuman resmi Politeknik Pariwisata Indonesia. Cari informasi PMB, akademik, prestasi mahasiswa, dan kemitraan industri.')
@section('og_image', asset('images/hero-campus.svg'))

@section('content')
    <x-page-header
        eyebrow="Kabar Kampus"
        title="Berita, Agenda & Pengumuman"
        description="Ikuti informasi terbaru seputar penerimaan mahasiswa baru, kegiatan akademik, prestasi mahasiswa, agenda kampus, dan pengumuman resmi."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita & Agenda', 'url' => null],
        ]"
    />

    <section class="section-space bg-[#F8FAFC]" aria-labelledby="judul-daftar-berita">
        <div class="container-page">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-12">
                {{-- ================= KONTEN UTAMA ================= --}}
                <div class="lg:col-span-8">
                    <h2 id="judul-daftar-berita" class="sr-only">Daftar berita, agenda, dan pengumuman</h2>

                    {{-- Tab Kategori --}}
                    <nav class="flex flex-wrap items-center gap-2" aria-label="Filter kategori berita">
                        @foreach ($kategoriTabs as $tab)
                            @php
                                $active = $kategori === $tab['key'];
                                $tabParams = array_filter(['kategori' => $tab['key'], 'q' => $q], static fn ($value) => $value !== '');
                            @endphp
                            <a href="{{ route('berita.index', $tabParams) }}"
                                @if ($active) aria-current="page" @endif
                                class="inline-flex items-center gap-2 rounded-full border px-4 py-2.5 text-sm font-semibold transition-all duration-200 {{ $active ? 'border-[#0F2A44] bg-[#0F2A44] text-white shadow-sm' : 'border-slate-200 bg-white text-slate-600 hover:border-[#C89B3C]/60 hover:text-[#0F2A44]' }}">
                                <span>{{ $tab['label'] }}</span>
                                <span class="rounded-full px-2 py-0.5 text-[11px] font-bold leading-none {{ $active ? 'bg-white/15 text-[#E8C878]' : 'bg-slate-100 text-slate-500' }}">{{ $tab['count'] }}</span>
                            </a>
                        @endforeach
                    </nav>

                    {{-- Form Pencarian --}}
                    <form method="GET" action="{{ route('berita.index') }}" role="search" class="mt-5"
                        aria-label="Cari berita dan pengumuman">
                        @if ($kategori !== '')
                            <input type="hidden" name="kategori" value="{{ $kategori }}">
                        @endif
                        <div class="flex flex-col gap-2.5 rounded-2xl border border-slate-200/80 bg-white p-3 shadow-sm sm:flex-row sm:items-center">
                            <div class="relative flex-1">
                                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                    <x-icon name="search" class="h-5 w-5" />
                                </span>
                                <label for="search-berita" class="sr-only">Kata kunci pencarian</label>
                                <input id="search-berita" type="search" name="q" value="{{ $q }}" maxlength="100"
                                    placeholder="Cari berita, agenda, atau pengumuman..."
                                    class="w-full rounded-xl border-0 bg-transparent py-2.5 pl-11 pr-4 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-0">
                            </div>
                            <div class="flex items-center gap-2">
                                @if ($q !== '')
                                    <a href="{{ route('berita.index', $kategori !== '' ? ['kategori' => $kategori] : []) }}"
                                        class="inline-flex h-10 items-center rounded-full px-4 text-xs font-semibold text-slate-500 transition-colors hover:bg-slate-100 hover:text-[#0F2A44]">
                                        Hapus
                                    </a>
                                @endif
                                <button type="submit"
                                    class="inline-flex h-10 flex-1 items-center justify-center gap-2 rounded-full bg-[#0F2A44] px-5 text-sm font-semibold text-white transition-colors hover:bg-[#163A5C] sm:flex-none">
                                    <x-icon name="search" class="h-4 w-4" />
                                    Cari
                                </button>
                            </div>
                        </div>
                    </form>

                    {{-- Info Hasil --}}
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-2 text-sm text-slate-500">
                        <p>
                            @if ($q !== '')
                                Hasil pencarian untuk <span class="font-semibold text-[#0F2A44]">&ldquo;{{ $q }}&rdquo;</span>:
                            @else
                                Menampilkan
                            @endif
                            <span class="font-semibold text-[#0F2A44]">{{ $beritas->total() }}</span> konten
                        </p>
                        @if ($kategori !== '')
                            <p class="inline-flex items-center gap-1.5 text-xs">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#C89B3C]" aria-hidden="true"></span>
                                Kategori: {{ collect($kategoriTabs)->firstWhere('key', $kategori)['label'] ?? $kategori }}
                            </p>
                        @endif
                    </div>

                    {{-- Grid Berita --}}
                    @if ($beritas->isNotEmpty())
                        <div class="mt-5 grid gap-6 sm:grid-cols-2">
                            @foreach ($beritas as $berita)
                                <x-berita-card :berita="$berita" />
                            @endforeach
                        </div>

                        {{ $beritas->links('pagination.tailwind') }}
                    @else
                        <div class="mt-5">
                            <x-empty-state
                                title="Konten tidak ditemukan"
                                description="Belum ada berita, agenda, atau pengumuman yang sesuai dengan pencarian Anda. Coba gunakan kata kunci lain."
                                icon="search"
                            >
                                <div class="mt-6">
                                    <x-button :href="route('berita.index')" variant="navy" size="sm" icon="filter">Reset Pencarian</x-button>
                                </div>
                            </x-empty-state>
                        </div>
                    @endif
                </div>

                {{-- ================= SIDEBAR ================= --}}
                <aside class="space-y-6 lg:col-span-4" aria-label="Informasi tambahan">
                    {{-- Kategori --}}
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                        <h3 class="font-display text-lg font-bold text-[#0F2A44]">Kategori</h3>
                        <ul class="mt-4 space-y-1.5">
                            @foreach ($kategoriTabs as $tab)
                                @php
                                    $active = $kategori === $tab['key'];
                                    $tabParams = array_filter(['kategori' => $tab['key'], 'q' => $q], static fn ($value) => $value !== '');
                                @endphp
                                <li>
                                    <a href="{{ route('berita.index', $tabParams) }}"
                                        @if ($active) aria-current="page" @endif
                                        class="flex items-center justify-between gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition-colors {{ $active ? 'bg-[#FFEFD6] text-[#8A5A00]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0F2A44]' }}">
                                        <span class="inline-flex items-center gap-2.5">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $active ? 'bg-[#C89B3C]' : 'bg-slate-300' }}" aria-hidden="true"></span>
                                            {{ $tab['label'] }}
                                        </span>
                                        <span class="rounded-full bg-white/70 px-2 py-0.5 font-mono text-[11px] font-semibold text-slate-500">{{ $tab['count'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Terbaru --}}
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                        <h3 class="font-display text-lg font-bold text-[#0F2A44]">Terbaru</h3>
                        <ul class="mt-4 space-y-4">
                            @forelse ($latest as $item)
                                @php $itemKategori = \App\Support\Format::kategoriBerita($item->kategori ?? null); @endphp
                                <li>
                                    <a href="{{ route('berita.show', $item) }}" class="group flex items-start gap-3.5">
                                        <span class="relative block h-16 w-20 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                                            <x-img :src="$item->thumbnail_path" fallback="images/placeholder-news.svg"
                                                :alt="'Ilustrasi ' . $item->judul"
                                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block text-[10px] font-bold uppercase tracking-wider text-[#B4842A]">{{ $itemKategori['label'] }} &middot; {{ \App\Support\Format::tanggal($item->published_at, 'short') }}</span>
                                            <span class="mt-1 line-clamp-2 block text-sm font-bold leading-snug text-[#0F2A44] transition-colors group-hover:text-[#B4842A]">{{ $item->judul }}</span>
                                        </span>
                                    </a>
                                </li>
                            @empty
                                <li class="text-sm text-slate-500">Belum ada berita terbaru.</li>
                            @endforelse
                        </ul>
                    </div>

                    {{-- CTA PMB --}}
                    <div class="relative overflow-hidden rounded-2xl bg-[#0F2A44] p-6 text-white shadow-soft">
                        <div class="pointer-events-none absolute inset-0 bg-navy-glow" aria-hidden="true"></div>
                        <div class="pointer-events-none absolute inset-0 bg-grid-pattern opacity-40" aria-hidden="true"></div>
                        <div class="relative">
                            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#C89B3C] text-[#0F2A44]">
                                <x-icon name="graduation-cap" class="h-5 w-5" />
                            </span>
                            <h3 class="mt-4 font-display text-xl font-bold leading-snug">Penerimaan Mahasiswa Baru 2027/2028</h3>
                            <p class="mt-2 text-sm leading-relaxed text-white/65">
                                Pendaftaran gelombang 1 telah dibuka. Raih karier global di industri pariwisata dan perhotelan.
                            </p>
                            <x-button :href="route('pmb')" variant="gold" size="md" icon-right="arrow-right" class="mt-5 w-full">Daftar PMB</x-button>
                        </div>
                    </div>

                    {{-- Kontak Humas --}}
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                        <h3 class="font-display text-lg font-bold text-[#0F2A44]">Butuh Informasi?</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Tim Humas siap membantu pertanyaan Anda seputar akademik, PMB, dan kegiatan kampus.
                        </p>
                        <x-button :href="route('kontak.index')" variant="outline" size="sm" icon="mail" class="mt-4 w-full">Hubungi Humas</x-button>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
