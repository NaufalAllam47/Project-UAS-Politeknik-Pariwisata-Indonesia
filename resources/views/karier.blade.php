@extends('layouts.app')

@section('title', 'Karier & Kerja Sama')
@section('meta_description', 'Jaringan mitra industri, layanan Career Development Center, program magang, rekrutmen kampus, dan peluang kerja sama bersama Politeknik Pariwisata Indonesia.')
@section('og_image', asset('images/hero-campus.svg'))

@section('content')
    <x-page-header
        eyebrow="Karier & Kerja Sama"
        title="Menghubungkan Talenta Vokasi dengan Industri Global"
        description="Kami bermitra dengan hotel bintang lima, maskapai penerbangan, agen perjalanan, restoran, dan perusahaan teknologi pariwisata untuk membuka jalan karier mahasiswa dan alumni."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Karier & Kerja Sama', 'url' => null],
        ]"
    >
        <x-button :href="$waKerjasama" target="_blank" variant="gold" size="lg" icon="whatsapp">Jajaki Kerja Sama</x-button>
        <x-button :href="$emailKerjasama" variant="outline-light" size="lg" icon="mail">Kirim Proposal</x-button>
    </x-page-header>

    {{-- ================= ANGKA KUNCI ================= --}}
    <section class="relative z-10 -mt-10 pb-2" aria-label="Capaian karier lulusan">
        <div class="container-page">
            <div class="grid gap-px overflow-hidden rounded-3xl border border-slate-200/80 bg-slate-200 shadow-soft sm:grid-cols-3">
                @php
                    $capaian = [
                        ['icon' => 'handshake', 'value' => (string) max(50, $mitras->count()), 'suffix' => '+', 'label' => 'Mitra Industri Aktif', 'text' => 'Jaringan nasional dan internasional lintas sektor pariwisata.'],
                        ['icon' => 'briefcase', 'value' => '92', 'suffix' => '%', 'label' => 'Lulusan Terserap Kerja', 'text' => 'Bekerja dalam 6 bulan setelah kelulusan.'],
                        ['icon' => 'clock', 'value' => '6', 'suffix' => ' Bulan', 'label' => 'Program Magang Industri', 'text' => 'Pengalaman kerja nyata dengan pendampingan terstruktur.'],
                    ];
                @endphp
                @foreach ($capaian as $item)
                    <div class="flex items-start gap-4 bg-white p-6 sm:p-7">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#FFEFD6] text-[#8A5A00]">
                            <x-icon :name="$item['icon']" class="h-6 w-6" />
                        </span>
                        <div>
                            <p class="font-display text-3xl font-bold leading-none text-[#0F2A44]">{{ $item['value'] }}<span class="text-lg">{{ $item['suffix'] }}</span></p>
                            <p class="mt-2 text-sm font-bold text-[#0F2A44]">{{ $item['label'] }}</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">{{ $item['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= MITRA INDUSTRI ================= --}}
    <section class="section-space bg-white" aria-labelledby="judul-mitra-industri">
        <div class="container-page">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <x-section-header
                    id="judul-mitra-industri"
                    eyebrow="Mitra Industri"
                    title="Perusahaan yang Tumbuh Bersama Kami"
                    description="Mitra kami terlibat aktif dalam kurikulum, praktik kerja, rekrutmen, dan pengembangan karier lulusan."
                />
                <p class="inline-flex items-center gap-2 self-start rounded-full border border-slate-200 bg-[#F8FAFC] px-4 py-2 text-xs font-semibold text-slate-600 lg:self-auto">
                    <x-icon name="building" class="h-4 w-4 text-[#C89B3C]" />
                    {{ $mitras->count() }} mitra terdaftar
                </p>
            </div>

            @if ($mitras->isNotEmpty())
                <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($mitras as $mitra)
                        <x-partner-card :mitra="$mitra" />
                    @endforeach
                </div>
            @else
                <div class="mt-12">
                    <x-empty-state title="Daftar mitra belum tersedia" description="Daftar perusahaan mitra industri akan segera ditampilkan." icon="handshake" />
                </div>
            @endif

            <p class="mt-6 flex items-start gap-2 text-xs leading-relaxed text-slate-500">
                <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-[#C89B3C]" />
                Klik kartu mitra untuk membuka situs resmi perusahaan. Daftar mitra dapat bertambah sesuai perjanjian kerja sama terbaru.
            </p>
        </div>
    </section>

    {{-- ================= LAYANAN CDC ================= --}}
    <section class="section-space bg-[#F8FAFC]" aria-labelledby="judul-layanan-cdc">
        <div class="container-page">
            <x-section-header
                id="judul-layanan-cdc"
                align="center"
                eyebrow="Career Development Center"
                title="Layanan Karier untuk Mahasiswa & Alumni"
                description="CDC mendampingi perjalanan karier Anda sejak bangku kuliah hingga menjadi profesional di industri."
            />

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($layanan as $item)
                    <article class="group flex flex-col rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#C89B3C]/50 hover:shadow-soft">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#0F2A44] text-[#E8C878] transition-colors duration-300 group-hover:bg-[#C89B3C] group-hover:text-[#0F2A44]">
                            <x-icon :name="$item['icon'] ?? 'briefcase'" class="h-6 w-6" />
                        </span>
                        <h3 class="mt-5 font-display text-lg font-bold leading-snug text-[#0F2A44]">{{ $item['title'] }}</h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-slate-600">{{ $item['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= ALUR KERJA SAMA ================= --}}
    <section class="section-space bg-white" aria-labelledby="judul-alur-kerjasama">
        <div class="container-page">
            <x-section-header
                id="judul-alur-kerjasama"
                align="center"
                eyebrow="Kemitraan"
                title="Alur Pengajuan Kerja Sama"
                description="Proses kemitraan dirancang jelas dan kolaboratif, mulai dari penjajakan kebutuhan hingga evaluasi program bersama."
            />

            <ol class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($alurKerjasama as $item)
                    <li class="group relative flex flex-col rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#C89B3C]/50 hover:shadow-card">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FFEFD6] font-mono text-base font-semibold text-[#8A5A00] transition-colors duration-300 group-hover:bg-[#C89B3C] group-hover:text-[#0F2A44]">
                            {{ $item['step'] }}
                        </span>
                        <h3 class="mt-5 font-display text-lg font-bold leading-snug text-[#0F2A44]">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item['description'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ================= FAQ & CTA KEMITRAAN ================= --}}
    <section class="section-space bg-[#FBF4E4]/70" aria-labelledby="judul-faq-karier">
        <div class="container-page">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-5">
                    <x-section-header
                        id="judul-faq-karier"
                        eyebrow="Tanya Jawab"
                        title="Pertanyaan Seputar Karier & Kemitraan"
                        description="Informasi singkat bagi perusahaan yang ingin bermitra dan mahasiswa yang menyiapkan langkah karier."
                    />

                    <div class="relative mt-8 overflow-hidden rounded-3xl bg-[#0F2A44] p-7 text-white shadow-soft">
                        <div class="pointer-events-none absolute inset-0 bg-navy-glow" aria-hidden="true"></div>
                        <div class="relative">
                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#E8C878]">Ajukan Kerja Sama</p>
                            <h3 class="mt-2 font-display text-2xl font-bold leading-snug">Mari Bertumbuh Bersama</h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-white/65">
                                Kirimkan profil perusahaan dan rencana kolaborasi Anda. Tim CDC dan Humas akan menghubungi Anda untuk diskusi lebih lanjut.
                            </p>
                            <div class="mt-6 flex flex-col gap-2.5 sm:flex-row lg:flex-col xl:flex-row">
                                <x-button :href="$waKerjasama" target="_blank" variant="gold" size="md" icon="whatsapp">WhatsApp Humas</x-button>
                                <x-button :href="$emailKerjasama" variant="outline-light" size="md" icon="mail">Kirim Email</x-button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <x-faq-list :items="$faqs" />
                </div>
            </div>
        </div>
    </section>

    <x-cta-banner />
@endsection
