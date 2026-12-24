@extends('layouts.app')

@section('title', 'Penerimaan Mahasiswa Baru (PMB) 2027/2028')
@section('meta_description', 'Informasi lengkap Penerimaan Mahasiswa Baru Politeknik Pariwisata Indonesia 2027/2028: jalur masuk, jadwal gelombang, syarat dokumen, biaya pendidikan, beasiswa, dan pendaftaran online.')
@section('og_image', asset('images/hero-campus.svg'))

@section('content')
    @php
        $gelombangAktif = $jadwals->filter(fn ($j) => ($j->status()['label'] ?? '') === 'Sedang Dibuka')->count();
        $biayaTermurah = $jadwals->min('biaya_daftar');
        $gelombangTerdekat = $jadwals->sortBy('tanggal_tutup')->first();
    @endphp

    <x-page-header
        eyebrow="PMB 2027/2028"
        title="Penerimaan Mahasiswa Baru 2027/2028"
        description="Wujudkan impian berkarier di industri pariwisata dan perhotelan global. Pendaftaran dibuka melalui tiga jalur masuk dengan jadwal gelombang yang fleksibel."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'PMB', 'url' => null],
        ]"
    >
        <x-button :href="$linkPmb" target="_blank" variant="gold" size="lg" icon-right="arrow-up-right">Daftar Online</x-button>
        <x-button :href="$brosurUrl" target="_blank" variant="outline-light" size="lg" icon="download">Unduh Brosur</x-button>
    </x-page-header>

    {{-- ================= RINGKASAN PMB ================= --}}
    <section class="relative z-10 -mt-10 pb-2" aria-label="Ringkasan penerimaan mahasiswa baru">
        <div class="container-page">
            <div class="grid gap-px overflow-hidden rounded-3xl border border-slate-200/80 bg-slate-200 shadow-soft sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex items-start gap-4 bg-white p-6">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#FFEFD6] text-[#8A5A00]">
                        <x-icon name="calendar" class="h-6 w-6" />
                    </span>
                    <div>
                        <p class="font-display text-3xl font-bold leading-none text-[#0F2A44]">{{ $jadwals->count() }}</p>
                        <p class="mt-2 text-sm font-bold text-[#0F2A44]">Gelombang Pendaftaran</p>
                        <p class="mt-1 text-xs text-slate-500">
                            @if ($gelombangAktif > 0)
                                {{ $gelombangAktif }} gelombang sedang dibuka
                            @else
                                Jadwal gelombang tahun akademik 2027/2028
                            @endif
                        </p>
                    </div>
                </div>
                <div class="flex items-start gap-4 bg-white p-6">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#FFEFD6] text-[#8A5A00]">
                        <x-icon name="ticket" class="h-6 w-6" />
                    </span>
                    <div>
                        <p class="font-display text-[1.65rem] font-bold leading-none text-[#0F2A44]">{{ \App\Support\Format::rupiah($biayaTermurah ?? 0) }}</p>
                        <p class="mt-2 text-sm font-bold text-[#0F2A44]">Biaya Pendaftaran Mulai</p>
                        <p class="mt-1 text-xs text-slate-500">Sesuai jalur dan gelombang yang dipilih</p>
                    </div>
                </div>
                <div class="flex items-start gap-4 bg-white p-6">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#FFEFD6] text-[#8A5A00]">
                        <x-icon name="layers" class="h-6 w-6" />
                    </span>
                    <div>
                        <p class="font-display text-3xl font-bold leading-none text-[#0F2A44]">{{ count($jalurs) }}</p>
                        <p class="mt-2 text-sm font-bold text-[#0F2A44]">Jalur Masuk Tersedia</p>
                        <p class="mt-1 text-xs text-slate-500">Prestasi, Reguler/Tes, dan Mandiri</p>
                    </div>
                </div>
                <div class="flex items-start gap-4 bg-white p-6">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#FFEFD6] text-[#8A5A00]">
                        <x-icon name="award" class="h-6 w-6" />
                    </span>
                    <div>
                        <p class="font-display text-3xl font-bold leading-none text-[#0F2A44]">{{ count($beasiswas) }}</p>
                        <p class="mt-2 text-sm font-bold text-[#0F2A44]">Jenis Beasiswa</p>
                        <p class="mt-1 text-xs text-slate-500">KIP Kuliah, Prestasi, dan Mitra Industri</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= JALUR MASUK ================= --}}
    <section class="section-space bg-white" aria-labelledby="judul-jalur">
        <div class="container-page">
            <x-section-header
                id="judul-jalur"
                align="center"
                eyebrow="Jalur Masuk"
                title="Pilih Jalur Pendaftaran Terbaikmu"
                description="Setiap calon mahasiswa dapat memilih satu jalur yang paling sesuai dengan prestasi dan rencana studi."
            />

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ($jalurs as $jalur)
                    <article class="group relative flex flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-7 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#C89B3C]/50 hover:shadow-soft">
                        <span class="absolute right-6 top-6 font-mono text-4xl font-semibold text-slate-100 transition-colors duration-300 group-hover:text-[#FBF4E4]" aria-hidden="true">
                            {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="relative flex h-12 w-12 items-center justify-center rounded-2xl bg-[#0F2A44] text-[#E8C878] transition-colors duration-300 group-hover:bg-[#C89B3C] group-hover:text-[#0F2A44]">
                            <x-icon :name="$jalur['icon'] ?? 'award'" class="h-6 w-6" />
                        </span>
                        <h3 class="relative mt-5 font-display text-xl font-bold text-[#0F2A44]">{{ $jalur['title'] }}</h3>
                        <p class="relative mt-2.5 text-sm leading-relaxed text-slate-600">{{ $jalur['description'] }}</p>

                        <div class="relative mt-6 border-t border-slate-100 pt-5">
                            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Persyaratan Utama</p>
                            <ul class="mt-3 space-y-2.5">
                                @foreach ($jalur['requirements'] as $req)
                                    <li class="flex items-start gap-2.5 text-sm text-slate-600">
                                        <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-[#C89B3C]" />
                                        <span>{{ $req }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= JADWAL PMB ================= --}}
    <section class="section-space relative overflow-hidden bg-[#0F2A44] text-white" aria-labelledby="judul-jadwal">
        <div class="pointer-events-none absolute inset-0 bg-navy-glow" aria-hidden="true"></div>
        <div class="pointer-events-none absolute inset-0 bg-grid-pattern opacity-40" aria-hidden="true"></div>

        <div class="container-page relative">
            <x-section-header
                id="judul-jadwal"
                align="center"
                theme="dark"
                eyebrow="Jadwal Pendaftaran"
                title="Jadwal Gelombang PMB 2027/2028"
                description="Perhatikan tanggal buka dan tanggal tutup pendaftaran. Pastikan Anda menyelesaikan pembayaran biaya pendaftaran sebelum gelombang berakhir."
            />

            @if ($jadwals->isNotEmpty())
                <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($jadwals as $jadwal)
                        @php
                            $status = $jadwal->status();
                            $isOpen = $status['label'] === 'Sedang Dibuka';
                            $brosurJadwal = $jadwal->brosur_url
                                ? \App\Support\Media::url($jadwal->brosur_url, 'brosur/brosur-pmb-2027.pdf')
                                : $brosurUrl;
                        @endphp
                        <article class="flex flex-col rounded-3xl border p-7 transition-all duration-300 {{ $isOpen ? 'border-[#D4AF37]/60 bg-gradient-to-b from-[#FBF4E4] to-white text-[#1E293B] shadow-soft' : 'border-white/10 bg-white/[0.05] text-white hover:border-white/25' }}">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] {{ $isOpen ? 'text-[#B4842A]' : 'text-[#E8C878]' }}">{{ $jadwal->gelombang }}</p>
                                    <h3 class="mt-2 font-display text-2xl font-bold {{ $isOpen ? 'text-[#0F2A44]' : 'text-white' }}">{{ $jadwal->jalur_masuk }}</h3>
                                </div>
                                <x-badge :variant="$status['variant']">{{ $status['label'] }}</x-badge>
                            </div>

                            <dl class="mt-6 space-y-3 text-sm">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $isOpen ? 'bg-[#FFEFD6] text-[#8A5A00]' : 'bg-white/10 text-[#E8C878]' }}">
                                        <x-icon name="calendar" class="h-4 w-4" />
                                    </span>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wider {{ $isOpen ? 'text-slate-400' : 'text-white/45' }}">Tanggal Buka</dt>
                                        <dd class="font-semibold {{ $isOpen ? 'text-[#0F2A44]' : 'text-white' }}">{{ \App\Support\Format::tanggal($jadwal->tanggal_buka) }}</dd>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $isOpen ? 'bg-[#FFEFD6] text-[#8A5A00]' : 'bg-white/10 text-[#E8C878]' }}">
                                        <x-icon name="clock" class="h-4 w-4" />
                                    </span>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wider {{ $isOpen ? 'text-slate-400' : 'text-white/45' }}">Tanggal Tutup</dt>
                                        <dd class="font-semibold {{ $isOpen ? 'text-[#0F2A44]' : 'text-white' }}">{{ \App\Support\Format::tanggal($jadwal->tanggal_tutup) }}</dd>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $isOpen ? 'bg-[#FFEFD6] text-[#8A5A00]' : 'bg-white/10 text-[#E8C878]' }}">
                                        <x-icon name="ticket" class="h-4 w-4" />
                                    </span>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wider {{ $isOpen ? 'text-slate-400' : 'text-white/45' }}">Biaya Pendaftaran</dt>
                                        <dd class="font-mono text-base font-semibold tabular-nums {{ $isOpen ? 'text-[#0F2A44]' : 'text-white' }}">{{ \App\Support\Format::rupiah($jadwal->biaya_daftar) }}</dd>
                                    </div>
                                </div>
                            </dl>

                            <div class="mt-auto grid gap-2.5 pt-7 sm:grid-cols-2">
                                <x-button :href="$linkPmb" target="_blank" variant="gold" size="sm" icon-right="arrow-up-right" class="w-full">Daftar</x-button>
                                <x-button :href="$brosurJadwal" target="_blank" variant="outline" size="sm" icon="download" class="w-full">Brosur</x-button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-12">
                    <x-empty-state title="Jadwal PMB belum tersedia" description="Jadwal gelombang penerimaan mahasiswa baru akan segera diumumkan." icon="calendar" />
                </div>
            @endif

            <p class="mt-8 flex flex-wrap items-center justify-center gap-x-2 gap-y-1 text-center text-xs text-white/55">
                <x-icon name="info" class="h-4 w-4 text-[#E8C878]" />
                Jadwal dapat menyesuaikan kalender akademik kampus. Pantau pembaruan resmi melalui halaman ini dan kanal Humas.
            </p>
        </div>
    </section>

    {{-- ================= ALUR PENDAFTARAN ================= --}}
    <section class="section-space bg-white" aria-labelledby="judul-alur">
        <div class="container-page">
            <x-section-header
                id="judul-alur"
                align="center"
                eyebrow="Alur Pendaftaran"
                title="Lima Langkah Menjadi Mahasiswa Baru"
                description="Proses pendaftaran dirancang sederhana dan seluruhnya dapat diselesaikan secara online."
            />

            <ol class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-5 lg:gap-4">
                @foreach ($alurPendaftaran as $alur)
                    <li class="group relative flex flex-col rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#C89B3C]/50 hover:shadow-card">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FFEFD6] font-mono text-base font-semibold text-[#8A5A00] transition-colors duration-300 group-hover:bg-[#C89B3C] group-hover:text-[#0F2A44]">
                            {{ $alur['step'] }}
                        </span>
                        <h3 class="mt-5 font-sans text-base font-bold leading-snug text-[#0F2A44]">{{ $alur['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $alur['description'] }}</p>
                    </li>
                @endforeach
            </ol>

            <div class="mt-9 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <x-button :href="$linkPmb" target="_blank" variant="navy" icon-right="arrow-up-right">Mulai Daftar Online</x-button>
                <x-button :href="$brosurUrl" target="_blank" variant="outline" icon="download">Unduh Panduan Pendaftaran</x-button>
            </div>
        </div>
    </section>

    {{-- ================= SYARAT & BIAYA ================= --}}
    <section class="section-space bg-[#F8FAFC]" aria-labelledby="judul-syarat-biaya">
        <div class="container-page">
            <div class="grid gap-8 lg:grid-cols-12 lg:gap-10">
                <div class="lg:col-span-5">
                    <div class="flex h-full flex-col rounded-3xl border border-slate-200/80 bg-white p-7 shadow-sm sm:p-8">
                        <div class="flex items-center gap-3">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#0F2A44] text-[#E8C878]">
                                <x-icon name="clipboard-check" class="h-6 w-6" />
                            </span>
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#C89B3C]">Persyaratan</p>
                                <h2 id="judul-syarat-biaya" class="font-display text-xl font-bold text-[#0F2A44]">Dokumen yang Perlu Disiapkan</h2>
                            </div>
                        </div>

                        <p class="mt-4 text-sm leading-relaxed text-slate-600">
                            Siapkan dokumen berikut dalam format PDF atau JPG (maksimal 2 MB per file) sebelum melakukan pendaftaran online.
                        </p>

                        <ul class="mt-6 space-y-3.5">
                            @foreach ($syaratDokumen as $syarat)
                                <li class="flex items-start gap-3 text-sm leading-relaxed text-slate-700">
                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#DCFCE7] text-[#15803D]">
                                        <x-icon name="check" class="h-3.5 w-3.5" />
                                    </span>
                                    <span>{{ $syarat }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-auto pt-7">
                            <div class="flex items-start gap-3 rounded-2xl border border-[#C89B3C]/30 bg-[#FBF4E4] p-4">
                                <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-[#B4842A]" />
                                <p class="text-xs leading-relaxed text-[#6B4700]">
                                    Dokumen asli tetap dibawa saat registrasi ulang. Pastikan data yang diunggah sesuai dengan dokumen asli.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                        <div class="flex flex-col gap-2 border-b border-slate-200 bg-slate-50/70 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-3">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#C89B3C] text-[#0F2A44]">
                                    <x-icon name="ticket" class="h-5 w-5" />
                                </span>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#B4842A]">Rincian Biaya</p>
                                    <h2 class="font-display text-xl font-bold text-[#0F2A44]">Biaya Pendidikan Program Studi</h2>
                                </div>
                            </div>
                            <p class="text-xs text-slate-500">Tahun akademik 2027/2028</p>
                        </div>

                        @if ($biaya->isNotEmpty())
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[560px] text-left text-sm">
                                    <thead>
                                        <tr class="border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                            <th scope="col" class="px-6 py-4">Program Studi</th>
                                            <th scope="col" class="px-4 py-4">Jenjang</th>
                                            <th scope="col" class="px-4 py-4 text-right">Biaya Masuk</th>
                                            <th scope="col" class="px-6 py-4 text-right">Kuliah / Semester</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($biaya as $row)
                                            <tr class="transition-colors hover:bg-[#FBF4E4]/60">
                                                <td class="px-6 py-4">
                                                    <a href="{{ route('prodi.show', $row['slug']) }}" class="font-bold text-[#0F2A44] transition-colors hover:text-[#B4842A]">{{ $row['nama'] }}</a>
                                                    <span class="mt-0.5 block text-xs text-slate-500">Akreditasi {{ $row['akreditasi'] ?: 'Terakreditasi' }}</span>
                                                </td>
                                                <td class="px-4 py-4">
                                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-slate-600">{{ $row['jenjang'] }}</span>
                                                </td>
                                                <td class="whitespace-nowrap px-4 py-4 text-right font-mono text-sm font-semibold tabular-nums text-[#0F2A44]">{{ \App\Support\Format::rupiah($row['biaya_masuk']) }}</td>
                                                <td class="whitespace-nowrap px-6 py-4 text-right font-mono text-sm font-semibold tabular-nums text-[#0F2A44]">{{ \App\Support\Format::rupiah($row['biaya_kuliah']) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="px-6 py-10 text-center text-sm text-slate-500">Rincian biaya pendidikan belum tersedia.</div>
                        @endif

                        <div class="border-t border-slate-200 bg-slate-50/70 px-6 py-5">
                            <p class="flex items-start gap-2.5 text-xs leading-relaxed text-slate-500">
                                <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-[#C89B3C]" />
                                <span>Biaya di atas belum termasuk biaya pendaftaran sesuai gelombang. Biaya dapat diangsur sesuai ketentuan keuangan kampus dan calon mahasiswa berprestasi dapat mengajukan beasiswa.</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= BEASISWA ================= --}}
    <section class="section-space bg-white" aria-labelledby="judul-beasiswa">
        <div class="container-page">
            <x-section-header
                id="judul-beasiswa"
                align="center"
                eyebrow="Pembiayaan Kuliah"
                title="Beasiswa untuk Calon Mahasiswa Berprestasi"
                description="Kami percaya pendidikan berkualitas harus dapat diakses. Tersedia berbagai skema beasiswa untuk mendukung studi Anda."
            />

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ($beasiswas as $beasiswa)
                    <article class="group relative flex flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-7 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#C89B3C]/50 hover:shadow-soft">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FFEFD6] text-[#8A5A00] transition-colors duration-300 group-hover:bg-[#C89B3C] group-hover:text-[#0F2A44]">
                            <x-icon :name="$beasiswa['icon'] ?? 'award'" class="h-6 w-6" />
                        </span>
                        <h3 class="mt-5 font-display text-xl font-bold text-[#0F2A44]">{{ $beasiswa['title'] }}</h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-slate-600">{{ $beasiswa['description'] }}</p>
                        <div class="mt-auto pt-6">
                            <p class="inline-flex items-start gap-2 rounded-xl bg-[#FBF4E4] px-4 py-3 text-xs font-semibold leading-relaxed text-[#6B4700]">
                                <x-icon name="sparkles" class="mt-0.5 h-4 w-4 shrink-0 text-[#C89B3C]" />
                                <span>{{ $beasiswa['benefit'] }}</span>
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= FAQ ================= --}}
    <section class="section-space bg-[#F8FAFC]" aria-labelledby="judul-faq-pmb">
        <div class="container-page">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-5">
                    <x-section-header
                        id="judul-faq-pmb"
                        eyebrow="Tanya Jawab"
                        title="Pertanyaan yang Sering Diajukan"
                        description="Belum menemukan jawaban yang Anda cari? Tim Humas siap membantu melalui WhatsApp atau email resmi."
                    />

                    <div class="mt-8 rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                        <p class="text-sm font-bold text-[#0F2A44]">Butuh bantuan pendaftaran?</p>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                            Hubungi Humas PMB pada jam layanan {{ $siteSettings['jam_layanan'] ?? 'Senin – Jumat, 08.00 – 16.00 WITA' }}.
                        </p>
                        <div class="mt-5 flex flex-col gap-2.5 sm:flex-row lg:flex-col xl:flex-row">
                            <x-button :href="$waKonsultasi" target="_blank" variant="whatsapp" size="sm" icon="whatsapp">WhatsApp Humas</x-button>
                            <x-button :href="'mailto:' . ($siteSettings['email_resmi'] ?? 'humas@poltekpar.ac.id')" variant="outline" size="sm" icon="mail">Kirim Email</x-button>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <x-faq-list :items="$faqs" />
                </div>
            </div>
        </div>
    </section>

    {{-- ================= CTA PENDAFTARAN ================= --}}
    <section id="pendaftaran" class="pb-16 pt-4 md:pb-20 lg:pb-24" aria-labelledby="judul-daftar-pmb">
        <div class="container-page">
            <div class="relative overflow-hidden rounded-[2rem] bg-[#0F2A44] px-6 py-12 text-white shadow-soft sm:px-10 lg:px-16 lg:py-16">
                <div class="pointer-events-none absolute inset-0 bg-navy-glow" aria-hidden="true"></div>
                <div class="pointer-events-none absolute inset-0 bg-grid-pattern opacity-50" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -right-20 -top-20 h-80 w-80 rounded-full border border-[#D4AF37]/25" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -bottom-24 right-28 h-56 w-56 rounded-full bg-[#C89B3C]/15 blur-3xl" aria-hidden="true"></div>

                <div class="relative grid items-center gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <p class="inline-flex items-center gap-2 rounded-full border border-[#D4AF37]/30 bg-[#D4AF37]/10 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-[0.2em] text-[#E8C878]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#D4AF37]" aria-hidden="true"></span>
                            Pendaftaran Online Dibuka
                        </p>
                        <h2 id="judul-daftar-pmb" class="mt-4 text-balance font-display text-3xl font-bold leading-tight tracking-tight sm:text-4xl">
                            Siap Menjadi Bagian dari Generasi Keramahan Global?
                        </h2>
                        <p class="mt-4 max-w-xl text-sm leading-relaxed text-white/70 sm:text-base">
                            Lengkapi pendaftaran Anda sekarang melalui portal PMB resmi. Proses cepat, transparan, dan dapat dilakukan dari mana saja.
                        </p>

                        <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                            <x-button :href="$linkPmb" target="_blank" variant="gold" size="lg" icon-right="arrow-up-right">Daftar Online Sekarang</x-button>
                            <x-button :href="$waKonsultasi" target="_blank" variant="outline-light" size="lg" icon="whatsapp">Konsultasi via WhatsApp</x-button>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="rounded-3xl border border-white/10 bg-white/[0.06] p-6 backdrop-blur-sm sm:p-7">
                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#E8C878]">Informasi Pendaftaran</p>
                            <ul class="mt-5 space-y-4 text-sm">
                                @if ($gelombangTerdekat)
                                    <li class="flex items-start gap-3">
                                        <x-icon name="calendar" class="mt-0.5 h-5 w-5 shrink-0 text-[#E8C878]" />
                                        <div>
                                            <p class="text-white/50">Gelombang terdekat ditutup</p>
                                            <p class="font-semibold text-white">{{ \App\Support\Format::tanggal($gelombangTerdekat->tanggal_tutup) }}</p>
                                        </div>
                                    </li>
                                @endif
                                <li class="flex items-start gap-3">
                                    <x-icon name="whatsapp" class="mt-0.5 h-5 w-5 shrink-0 text-[#E8C878]" />
                                    <div>
                                        <p class="text-white/50">WhatsApp Humas</p>
                                        <a href="{{ $waKonsultasi }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-white transition-colors hover:text-[#E8C878]">{{ \App\Support\WhatsApp::displayNumber($siteSettings['nomor_wa_humas'] ?? null) }}</a>
                                    </div>
                                </li>
                                <li class="flex items-start gap-3">
                                    <x-icon name="mail" class="mt-0.5 h-5 w-5 shrink-0 text-[#E8C878]" />
                                    <div>
                                        <p class="text-white/50">Email Resmi</p>
                                        <a href="mailto:{{ $siteSettings['email_resmi'] ?? 'humas@poltekpar.ac.id' }}" class="break-all font-semibold text-white transition-colors hover:text-[#E8C878]">{{ $siteSettings['email_resmi'] ?? 'humas@poltekpar.ac.id' }}</a>
                                    </div>
                                </li>
                                <li class="flex items-start gap-3">
                                    <x-icon name="map-pin" class="mt-0.5 h-5 w-5 shrink-0 text-[#E8C878]" />
                                    <div>
                                        <p class="text-white/50">Alamat Kampus</p>
                                        <p class="font-semibold leading-relaxed text-white">{{ $siteSettings['alamat_kampus'] ?? 'Jl. Pariwisata Raya No. 45, Nusa Dua, Badung, Bali' }}</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
