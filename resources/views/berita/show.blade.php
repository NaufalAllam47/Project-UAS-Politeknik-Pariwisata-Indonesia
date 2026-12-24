@extends('layouts.app')

@section('title', $berita->judul)
@section('meta_description', \Illuminate\Support\Str::limit(preg_replace('/\s+/u', ' ', strip_tags((string) $berita->konten)) ?? '', 155))
@section('og_image', \App\Support\Media::url($berita->thumbnail_path, 'images/placeholder-news.svg'))
@section('og_type', 'article')

@section('content')
    <x-page-header
        :eyebrow="$kategoriInfo['label']"
        :title="$berita->judul"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita & Agenda', 'url' => route('berita.index')],
            ['label' => \Illuminate\Support\Str::limit($berita->judul, 48), 'url' => null],
        ]"
    >
        <x-badge :variant="$kategoriInfo['variant']">{{ $kategoriInfo['label'] }}</x-badge>
        <span class="inline-flex items-center gap-1.5 text-sm text-white/70">
            <x-icon name="calendar" class="h-4 w-4 text-[#E8C878]" />
            <time datetime="{{ $berita->published_at?->toDateTimeString() }}">{{ \App\Support\Format::tanggal($berita->published_at, 'full') }}</time>
        </span>
        <span class="inline-flex items-center gap-1.5 text-sm text-white/70">
            <x-icon name="users" class="h-4 w-4 text-[#E8C878]" />
            {{ $berita->user?->name ?? 'Tim Humas Poltekpar Indonesia' }}
        </span>
    </x-page-header>

    <section class="section-space bg-[#F8FAFC]">
        <div class="container-page">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-12">
                {{-- ================= ARTIKEL ================= --}}
                <article class="lg:col-span-8" aria-labelledby="judul-artikel">
                    <h2 id="judul-artikel" class="sr-only">{{ $berita->judul }}</h2>

                    <figure class="overflow-hidden rounded-3xl bg-slate-200 shadow-soft">
                        <x-img :src="$berita->thumbnail_path" fallback="images/placeholder-news.svg" loading="eager"
                            :alt="'Ilustrasi berita ' . $berita->judul"
                            class="aspect-[16/9] w-full object-cover" />
                        <figcaption class="sr-only">{{ $berita->judul }}</figcaption>
                    </figure>

                    <div class="mt-8 rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-9 lg:p-10">
                        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 border-b border-slate-100 pb-6 text-xs text-slate-500">
                            <span class="inline-flex items-center gap-2">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#0F2A44] font-display text-xs font-bold text-[#E8C878]">
                                    {{ \App\Support\Media::initials($berita->user?->name ?? 'Tim Humas') }}
                                </span>
                                <span class="font-semibold text-[#0F2A44]">{{ $berita->user?->name ?? 'Tim Humas Poltekpar Indonesia' }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="calendar" class="h-4 w-4 text-[#C89B3C]" />
                                {{ \App\Support\Format::tanggal($berita->published_at, 'long') }}
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="clock" class="h-4 w-4 text-[#C89B3C]" />
                                {{ max(1, (int) ceil(str_word_count(strip_tags((string) $berita->konten)) / 180)) }} menit baca
                            </span>
                        </div>

                        <div class="mt-7 space-y-5 text-[0.97rem] leading-[1.85] text-slate-700 sm:text-[1.02rem]">
                            @forelse ($paragraphs as $paragraph)
                                @if ($loop->first)
                                    <p class="text-lg font-medium leading-relaxed text-[#0F2A44] first-letter:float-left first-letter:mr-2 first-letter:font-display first-letter:text-6xl first-letter:font-bold first-letter:leading-[0.85] first-letter:text-[#C89B3C]">{{ $paragraph }}</p>
                                @else
                                    <p>{{ $paragraph }}</p>
                                @endif
                            @empty
                                <p>Isi berita akan segera dilengkapi.</p>
                            @endforelse
                        </div>

                        {{-- Bagikan & Kembali --}}
                        <div class="mt-10 flex flex-col gap-4 border-t border-slate-100 pt-7 sm:flex-row sm:items-center sm:justify-between"
                            x-data="{
                                copied: false,
                                async copyLink() {
                                    try {
                                        await navigator.clipboard.writeText(@js($shareUrl));
                                        this.copied = true;
                                        setTimeout(() => { this.copied = false; }, 2200);
                                    } catch (error) {
                                        this.copied = false;
                                    }
                                }
                            }">
                            <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#0F2A44] transition-colors hover:text-[#B4842A]">
                                <x-icon name="chevron-left" class="h-4 w-4" />
                                Kembali ke Daftar Berita
                            </a>

                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Bagikan:</span>
                                <a href="{{ $shareWa }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#15803D] hover:bg-[#15803D] hover:text-white">
                                    <x-icon name="whatsapp" class="h-4 w-4" />
                                    WhatsApp
                                </a>
                                <button type="button" @click="copyLink()"
                                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-[#0F2A44] hover:text-white">
                                    <x-icon name="external-link" class="h-4 w-4" />
                                    <span x-text="copied ? 'Tautan Tersalin' : 'Salin Tautan'">Salin Tautan</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </article>

                {{-- ================= SIDEBAR ================= --}}
                <aside class="space-y-6 lg:col-span-4" aria-label="Berita terkait">
                    {{-- Berita Terkait --}}
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                        <h2 class="font-display text-lg font-bold text-[#0F2A44]">Baca Juga</h2>
                        <ul class="mt-4 space-y-5">
                            @forelse ($related as $item)
                                @php $itemKategori = \App\Support\Format::kategoriBerita($item->kategori ?? null); @endphp
                                <li>
                                    <a href="{{ route('berita.show', $item) }}" class="group flex items-start gap-3.5">
                                        <span class="relative block h-18 w-24 shrink-0 overflow-hidden rounded-xl bg-slate-100" style="height: 4.5rem;">
                                            <x-img :src="$item->thumbnail_path" fallback="images/placeholder-news.svg"
                                                :alt="'Ilustrasi ' . $item->judul"
                                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block text-[10px] font-bold uppercase tracking-wider text-[#B4842A]">{{ $itemKategori['label'] }} &middot; {{ \App\Support\Format::tanggal($item->published_at, 'short') }}</span>
                                            <span class="mt-1 line-clamp-3 block text-sm font-bold leading-snug text-[#0F2A44] transition-colors group-hover:text-[#B4842A]">{{ $item->judul }}</span>
                                        </span>
                                    </a>
                                </li>
                            @empty
                                <li class="text-sm text-slate-500">Belum ada berita terkait.</li>
                            @endforelse
                        </ul>
                    </div>

                    {{-- Berita Terbaru --}}
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                        <h2 class="font-display text-lg font-bold text-[#0F2A44]">Berita Terbaru</h2>
                        <ul class="mt-4 space-y-3.5">
                            @foreach ($latest as $item)
                                <li>
                                    <a href="{{ route('berita.show', $item) }}" class="group flex items-baseline gap-3 text-sm">
                                        <span class="font-mono text-xs font-semibold text-[#C89B3C]">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="line-clamp-2 font-semibold leading-snug text-slate-600 transition-colors group-hover:text-[#0F2A44]">{{ $item->judul }}</span>
                                    </a>
                                </li>
                            @endforeach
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
                            <h2 class="mt-4 font-display text-xl font-bold leading-snug">Jadilah Bagian dari Kami</h2>
                            <p class="mt-2 text-sm leading-relaxed text-white/65">
                                Pendaftaran mahasiswa baru tahun akademik 2027/2028 telah dibuka. Konsultasikan pilihan program studi Anda bersama tim Humas.
                            </p>
                            <x-button :href="route('pmb')" variant="gold" size="md" icon-right="arrow-right" class="mt-5 w-full">Info PMB</x-button>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                        <h2 class="font-display text-lg font-bold text-[#0F2A44]">Kategori Lain</h2>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="{{ route('berita.index', ['kategori' => 'berita']) }}" class="rounded-full border border-slate-200 px-3.5 py-1.5 text-xs font-semibold text-slate-600 transition-colors hover:border-[#C89B3C] hover:bg-[#FBF4E4] hover:text-[#8A5A00]">Berita</a>
                            <a href="{{ route('berita.index', ['kategori' => 'pengumuman']) }}" class="rounded-full border border-slate-200 px-3.5 py-1.5 text-xs font-semibold text-slate-600 transition-colors hover:border-[#C89B3C] hover:bg-[#FBF4E4] hover:text-[#8A5A00]">Pengumuman</a>
                            <a href="{{ route('berita.index', ['kategori' => 'agenda']) }}" class="rounded-full border border-slate-200 px-3.5 py-1.5 text-xs font-semibold text-slate-600 transition-colors hover:border-[#C89B3C] hover:bg-[#FBF4E4] hover:text-[#8A5A00]">Agenda</a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <x-cta-banner />
@endsection
