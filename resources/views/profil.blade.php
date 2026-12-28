@extends('layouts.app')

@section('title', 'Profil Kampus')
@section('meta_description', 'Profil Politeknik Pariwisata Indonesia: sejarah, visi dan misi, sambutan Direktur, struktur organisasi, serta akreditasi institusi dan program studi.')
@section('og_image', asset('images/hero-campus.svg'))

@section('content')
    <x-page-header
        eyebrow="Tentang Kami"
        title="Mengenal Politeknik Pariwisata Indonesia"
        description="Kampus vokasi pariwisata yang tumbuh bersama industri — menghadirkan pendidikan berbasis praktik, karakter profesional, dan jejaring global sejak 1992."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Profil Kampus', 'url' => null],
        ]"
    />

    {{-- ================= SEJARAH ================= --}}
    <section class="section-space bg-white" aria-labelledby="judul-sejarah">
        <div class="container-page">
            <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-7">
                    <x-section-header
                        id="judul-sejarah"
                        eyebrow="Sejarah Kampus"
                        title="Tumbuh Bersama Industri Pariwisata Indonesia"
                    />

                    <div class="mt-7 space-y-5 text-[0.95rem] leading-relaxed text-slate-600 sm:text-base">
                        @forelse ($sejarahParagraphs as $paragraph)
                            <p @if ($loop->first) class="text-slate-700" @endif>{{ $paragraph }}</p>
                        @empty
                            <p>Sejarah kampus akan segera dilengkapi.</p>
                        @endforelse
                    </div>

                    <div class="mt-9 grid grid-cols-3 gap-4 border-t border-slate-200 pt-7">
                        <div>
                            <p class="font-display text-2xl font-bold text-[#0F2A44] sm:text-3xl">1992</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Tahun Berdiri</p>
                        </div>
                        <div>
                            <p class="font-display text-2xl font-bold text-[#0F2A44] sm:text-3xl">12.000+</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Alumni Global</p>
                        </div>
                        <div>
                            <p class="font-display text-2xl font-bold text-[#0F2A44] sm:text-3xl">Unggul</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Akreditasi BAN-PT</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="relative">
                        <div class="absolute -right-4 -top-4 h-full w-full rounded-[2rem] border-2 border-[#C89B3C]/40" aria-hidden="true"></div>
                        <figure class="relative overflow-hidden rounded-[2rem] bg-slate-100 shadow-soft">
                            <x-img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1200&q=80"
                                fallback="images/placeholder.svg"
                                alt="Gedung kampus Politeknik Pariwisata Indonesia"
                                class="aspect-[4/5] w-full object-cover" />
                            <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#081627]/90 via-[#081627]/40 to-transparent p-6 pt-16 text-white">
                                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#E8C878]">Kampus Nusa Dua, Bali</p>
                                <p class="mt-1.5 font-display text-lg font-bold leading-snug">Lingkungan belajar terpadu dengan Teaching Hotel dan laboratorium praktik.</p>
                            </figcaption>
                        </figure>
                    </div>

                    <div class="mt-6 inline-flex max-w-full items-center gap-3 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-card">
                        <div class="flex items-center gap-3">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#0F2A44] text-[#E8C878]">
                                <x-icon name="award" class="h-5 w-5" />
                            </span>
                            <div>
                                <p class="text-sm font-bold text-[#0F2A44]">Akreditasi Institusi</p>
                                <p class="text-xs text-slate-500">Peringkat Unggul BAN-PT</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= VISI & MISI ================= --}}
    <section class="section-space bg-[#F8FAFC]" aria-labelledby="judul-visimisi">
        <div class="container-page">
            <x-section-header
                id="judul-visimisi"
                align="center"
                eyebrow="Arah Kampus"
                title="Visi & Misi"
                description="Arah pengembangan pendidikan vokasi pariwisata yang berdaya saing global, berkarakter, dan berwawasan keberlanjutan."
            />

            <div class="mt-12 grid gap-6 lg:grid-cols-12 lg:gap-8">
                <div class="lg:col-span-5">
                    <div class="relative flex h-full flex-col overflow-hidden rounded-3xl bg-[#0F2A44] p-8 text-white shadow-soft sm:p-10">
                        <div class="pointer-events-none absolute inset-0 bg-navy-glow" aria-hidden="true"></div>
                        <div class="pointer-events-none absolute inset-0 bg-dots-pattern opacity-30" aria-hidden="true"></div>
                        <div class="pointer-events-none absolute -bottom-16 -right-16 h-52 w-52 rounded-full border border-[#D4AF37]/20" aria-hidden="true"></div>

                        <div class="relative">
                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#C89B3C] text-[#0F2A44]">
                                <x-icon name="compass" class="h-7 w-7" />
                            </span>
                            <p class="mt-8 text-[11px] font-bold uppercase tracking-[0.24em] text-[#E8C878]">Visi</p>
                            <blockquote class="mt-4 font-display text-2xl font-semibold leading-snug text-white sm:text-[1.7rem]">
                                &ldquo;{{ $visi }}&rdquo;
                            </blockquote>
                        </div>

                        <div class="relative mt-auto pt-10">
                            <div class="h-1 w-16 rounded-full bg-[#C89B3C]" aria-hidden="true"></div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="flex h-full flex-col rounded-3xl border border-slate-200/80 bg-white p-8 shadow-sm sm:p-10">
                        <div class="flex items-center gap-3">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FFEFD6] text-[#8A5A00]">
                                <x-icon name="clipboard-check" class="h-6 w-6" />
                            </span>
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-[#C89B3C]">Misi</p>
                                <h3 class="mt-0.5 text-xl font-bold text-[#0F2A44]">Langkah Nyata Kami</h3>
                            </div>
                        </div>

                        <ol class="mt-8 space-y-5">
                            @forelse ($misiList as $misi)
                                <li class="flex items-start gap-4">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#0F2A44] font-mono text-xs font-semibold text-[#E8C878]">
                                        {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <p class="pt-1 text-sm leading-relaxed text-slate-600 sm:text-[0.95rem]">{{ $misi }}</p>
                                </li>
                            @empty
                                <li class="text-sm text-slate-500">Butir misi akan segera dilengkapi.</li>
                            @endforelse
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= SAMBUTAN DIREKTUR ================= --}}
    <section class="section-space bg-white" aria-labelledby="judul-sambutan">
        <div class="container-page">
            <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="order-2 lg:order-1 lg:col-span-5">
                    <figure class="relative mx-auto max-w-md">
                        <div class="absolute -left-4 -top-4 h-full w-full rounded-[2rem] bg-[#0F2A44]" aria-hidden="true"></div>
                        <div class="relative overflow-hidden rounded-[2rem] border-4 border-white bg-[#0F2A44] shadow-soft">
                            <x-img src="{{ $settings['foto_direktur'] ?? null }}"
                                fallback="images/placeholder-director.svg"
                                alt="Foto resmi {{ $settings['nama_direktur'] ?? 'Direktur Politeknik Pariwisata Indonesia' }}"
                                class="aspect-[4/5] w-full object-cover" />
                        </div>
                        <figcaption class="relative mx-4 -mt-10 rounded-2xl border border-slate-200 bg-white px-5 py-4 text-center shadow-card">
                            <p class="font-display text-lg font-bold text-[#0F2A44]">{{ $settings['nama_direktur'] ?? 'Direktur Politeknik Pariwisata Indonesia' }}</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-[#B4842A]">{{ $settings['jabatan_direktur'] ?? 'Direktur Politeknik Pariwisata Indonesia' }}</p>
                        </figcaption>
                    </figure>
                </div>

                <div class="order-1 lg:order-2 lg:col-span-7">
                    <x-section-header
                        id="judul-sambutan"
                        eyebrow="Sambutan Direktur"
                        title="Membangun Generasi Keramahan Global"
                    />

                    <div class="relative mt-7">
                        <x-icon name="quote" class="absolute -left-1 -top-2 h-10 w-10 text-[#C89B3C]/25" />
                        <div class="space-y-4 pl-1 text-[0.95rem] leading-relaxed text-slate-600 sm:pl-8 sm:text-base">
                            @forelse ($sambutanParagraphs as $paragraph)
                                @if (str_starts_with($paragraph, 'Salam hangat'))
                                    <p class="whitespace-pre-line font-display text-lg font-semibold leading-relaxed text-[#0F2A44]">{{ $paragraph }}</p>
                                @else
                                    <p>{{ $paragraph }}</p>
                                @endif
                            @empty
                                <p>Sambutan Direktur akan segera dilengkapi.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <x-button :href="route('prodi.index')" variant="navy" icon-right="arrow-right">Jelajahi Program Studi</x-button>
                        <x-button :href="route('kontak.index')" variant="outline" icon="mail">Hubungi Kami</x-button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= STRUKTUR ORGANISASI ================= --}}
    <section class="section-space relative overflow-hidden bg-[#0F2A44] text-white" aria-labelledby="judul-struktur">
        <div class="pointer-events-none absolute inset-0 bg-navy-glow" aria-hidden="true"></div>
        <div class="pointer-events-none absolute inset-0 bg-grid-pattern opacity-40" aria-hidden="true"></div>

        <div class="container-page relative">
            <x-section-header
                id="judul-struktur"
                align="center"
                theme="dark"
                eyebrow="Tata Kelola"
                title="Struktur Organisasi Kampus"
                description="Sinergi pimpinan, program studi, dan unit layanan dalam menghadirkan pendidikan vokasi pariwisata yang bermutu dan akuntabel."
            />

            @php
                $pimpinan = collect($struktur)->where('level', 1);
                $unit = collect($struktur)->where('level', '!=', 1);
            @endphp

            <div class="mt-12 space-y-5">
                @foreach ($pimpinan as $item)
                    <div class="mx-auto flex max-w-2xl flex-col items-center gap-4 rounded-3xl border border-[#D4AF37]/40 bg-gradient-to-br from-[#163A5C] to-[#0B1F35] p-7 text-center shadow-soft sm:flex-row sm:text-left">
                        <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-[#C89B3C] text-[#0F2A44]">
                            <x-icon :name="$item['icon'] ?? 'award'" class="h-8 w-8" />
                        </span>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#E8C878]">Pimpinan Tertinggi</p>
                            <h3 class="mt-1 font-display text-2xl font-bold">{{ $item['nama'] }}</h3>
                            <p class="mt-1 text-sm text-white/65">{{ $item['jabatan'] }}</p>
                        </div>
                    </div>
                @endforeach

                <div class="flex justify-center" aria-hidden="true">
                    <span class="h-10 w-px bg-gradient-to-b from-[#D4AF37]/70 to-transparent"></span>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($unit as $item)
                        @php $lead = $item['level'] === 2; @endphp
                        <div class="group rounded-2xl border p-6 transition-all duration-300 {{ $lead ? 'border-[#D4AF37]/35 bg-[#D4AF37]/10 hover:border-[#D4AF37]/70' : 'border-white/10 bg-white/[0.04] hover:border-white/25 hover:bg-white/[0.07]' }}">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl transition-colors duration-300 {{ $lead ? 'bg-[#C89B3C] text-[#0F2A44]' : 'bg-white/10 text-[#E8C878] group-hover:bg-[#C89B3C] group-hover:text-[#0F2A44]' }}">
                                <x-icon :name="$item['icon'] ?? 'building'" class="h-5 w-5" />
                            </span>
                            <h3 class="mt-4 text-base font-bold leading-snug text-white">{{ $item['nama'] }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-white/60">{{ $item['jabatan'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ================= AKREDITASI ================= --}}
    <section class="section-space bg-[#F8FAFC]" aria-labelledby="judul-akreditasi">
        <div class="container-page">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-4">
                    <x-section-header
                        id="judul-akreditasi"
                        eyebrow="Penjaminan Mutu"
                        title="Terakreditasi Unggul, Siap Bersaing Global"
                        description="Seluruh program studi kami telah memperoleh akreditasi dari BAN-PT dan terus menjaga mutu pembelajaran melalui sistem penjaminan mutu internal."
                    />

                    <div class="mt-8 flex items-center gap-4 rounded-2xl border border-[#C89B3C]/30 bg-[#FBF4E4] p-5">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#C89B3C] text-[#0F2A44]">
                            <x-icon name="shield-check" class="h-7 w-7" />
                        </span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-[#8A5A00]">Akreditasi Institusi</p>
                            <p class="mt-0.5 font-display text-2xl font-bold text-[#0F2A44]">Peringkat Unggul</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-8">
                    <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                        <div class="flex items-center justify-between gap-4 border-b border-slate-200 bg-slate-50/70 px-6 py-4">
                            <h3 class="font-sans text-sm font-bold text-[#0F2A44]">Akreditasi Program Studi</h3>
                            <span class="text-xs text-slate-500">Berdasarkan data BAN-PT</span>
                        </div>

                        <ul class="divide-y divide-slate-200/80">
                            @forelse ($prodis as $prodi)
                                @php
                                    $akreditasi = trim((string) ($prodi->akreditasi ?? '-'));
                                    $isUnggul = strtolower($akreditasi) === 'unggul';
                                @endphp
                                <li class="flex flex-col gap-3 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="min-w-0">
                                        <p class="text-base font-bold text-[#0F2A44]">{{ $prodi->nama }}</p>
                                        <p class="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 font-bold uppercase tracking-wider text-slate-600">{{ $prodi->jenjang }}</span>
                                            <span>{{ \App\Support\ProdiContent::gelar($prodi) }}</span>
                                        </p>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-3">
                                        <x-badge :variant="$isUnggul ? 'gold' : 'warning'" class="text-xs">
                                            {{ $akreditasi !== '' ? 'Akreditasi ' . $akreditasi : 'Terakreditasi' }}
                                        </x-badge>
                                        <a href="{{ route('prodi.show', $prodi) }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-[#0F2A44] hover:text-white" aria-label="Lihat detail {{ $prodi->nama }}">
                                            <x-icon name="arrow-right" class="h-4 w-4" />
                                        </a>
                                    </div>
                                </li>
                            @empty
                                <li class="px-6 py-8 text-center text-sm text-slate-500">Data akreditasi program studi belum tersedia.</li>
                            @endforelse
                        </ul>
                    </div>

                    <p class="mt-4 flex items-start gap-2 text-xs leading-relaxed text-slate-500">
                        <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-[#C89B3C]" />
                        Informasi peringkat akreditasi terbaru dapat diverifikasi melalui laman resmi BAN-PT. Sertifikat akreditasi tersedia di bagian akademik kampus.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <x-cta-banner />
@endsection
