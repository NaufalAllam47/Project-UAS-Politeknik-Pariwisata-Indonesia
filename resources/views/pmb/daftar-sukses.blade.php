@extends('layouts.app')

@section('title', 'Pendaftaran Berhasil Dikirim')
@section('meta_description', 'Pendaftaran mahasiswa baru Politeknik Pariwisata Indonesia berhasil dikirim. Simpan nomor pendaftaran Anda.')

@section('content')
    <x-page-header
        eyebrow="Pendaftaran Online"
        title="Pendaftaran Berhasil Dikirim"
        description="Terima kasih telah melengkapi formulir pendaftaran. Data Anda telah tersimpan dan akan diverifikasi oleh tim PMB."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'PMB', 'url' => route('pmb')],
            ['label' => 'Pendaftaran Berhasil', 'url' => null],
        ]"
    />

    <section class="section-space bg-[#F8FAFC]" aria-labelledby="judul-sukses-pendaftaran">
        <div class="container-page">
            <div class="mx-auto max-w-4xl">
                <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-soft">
                    <div class="border-b border-slate-100 bg-gradient-to-br from-[#FBF4E4] via-white to-white px-6 py-8 text-center sm:px-10">
                        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#DCFCE7] text-[#15803D]">
                            <x-icon name="check-circle" class="h-8 w-8" />
                        </span>
                        <h2 id="judul-sukses-pendaftaran" class="mt-4 text-2xl font-bold tracking-tight text-[#0F2A44]">Formulir Anda Telah Kami Terima</h2>
                        <p class="mx-auto mt-2 max-w-xl text-sm leading-relaxed text-slate-600">
                            Terima kasih, <strong class="font-semibold text-[#0F2A44]">{{ $pendaftaran['nama_lengkap'] }}</strong>. Simpan nomor pendaftaran berikut untuk komunikasi dengan tim PMB.
                        </p>

                        <div class="mx-auto mt-6 max-w-md rounded-2xl border border-dashed border-[#C89B3C]/60 bg-white px-5 py-4">
                            <p class="text-[0.68rem] font-bold uppercase tracking-[0.18em] text-[#A87B22]">Nomor Pendaftaran</p>
                            <p class="mt-1.5 font-mono text-2xl font-bold tracking-wider text-[#0F2A44] sm:text-3xl">{{ $pendaftaran['nomor_pendaftaran'] }}</p>
                        </div>
                    </div>

                    <div class="px-6 py-8 sm:px-10">
                        <dl class="grid gap-x-8 gap-y-5 sm:grid-cols-2">
                            <div>
                                <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</dt>
                                <dd class="mt-1 text-sm font-semibold text-[#0F2A44]">{{ $pendaftaran['nama_lengkap'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Status Pendaftaran</dt>
                                <dd class="mt-1">
                                    <x-badge variant="warning">Baru</x-badge>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Program Studi</dt>
                                <dd class="mt-1 text-sm font-semibold text-[#0F2A44]">
                                    {{ $pendaftaran['program_studi'] ?? '-' }}@if (! empty($pendaftaran['jenjang'])) ({{ $pendaftaran['jenjang'] }})@endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Gelombang Pendaftaran</dt>
                                <dd class="mt-1 text-sm font-semibold text-[#0F2A44]">{{ $pendaftaran['jadwal'] ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Email</dt>
                                <dd class="mt-1 break-all text-sm text-slate-600">{{ $pendaftaran['email'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Nomor HP / WhatsApp</dt>
                                <dd class="mt-1 text-sm text-slate-600 tabular-nums">{{ $pendaftaran['no_hp'] }}</dd>
                            </div>
                        </dl>

                        <div class="mt-8 rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                            <h3 class="text-sm font-bold text-[#0F2A44]">Langkah Selanjutnya</h3>
                            <ol class="mt-3 space-y-2.5 text-sm leading-relaxed text-slate-600">
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#C89B3C]" aria-hidden="true"></span>
                                    Tim PMB akan menghubungi Anda melalui WhatsApp atau email untuk verifikasi data dalam 1&ndash;2 hari kerja.
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#C89B3C]" aria-hidden="true"></span>
                                    Siapkan salinan ijazah/SKL, rapor semester 1&ndash;5, KTP, KK, pasfoto terbaru, dan sertifikat prestasi (jika ada).
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#C89B3C]" aria-hidden="true"></span>
                                    Ikuti jadwal seleksi dan pengumuman sesuai gelombang yang Anda pilih.
                                </li>
                            </ol>
                        </div>

                        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-center">
                            <x-button :href="$waKonsultasi" target="_blank" variant="whatsapp" size="md" icon="whatsapp">Konfirmasi via WhatsApp</x-button>
                            <x-button :href="route('pmb')" variant="outline" size="md" icon="chevron-left">Kembali ke Halaman PMB</x-button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
