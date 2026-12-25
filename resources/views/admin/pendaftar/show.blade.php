@extends('layouts.admin')

@section('title', 'Detail Pendaftar PMB')

@section('content')
    <x-admin.page-header
        title="Detail Pendaftar PMB"
        :description="'Nomor pendaftaran: ' . $pendaftar->nomor_pendaftaran"
        :back="route('admin.pendaftar.index')"
    />

    @php
        $statusLabels = \App\Models\PendaftarPmb::STATUS_LABELS;
        $statusVariants = \App\Models\PendaftarPmb::STATUS_VARIANTS;
    @endphp

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Data pendaftar --}}
        <article class="lg:col-span-2 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div class="min-w-0">
                    <p class="text-[0.68rem] font-bold uppercase tracking-[0.16em] text-[#C89B3C]">Formulir Pendaftaran Online</p>
                    <h2 class="mt-1 text-lg font-bold text-[#0F2A44]">{{ $pendaftar->nama_lengkap }}</h2>
                    <p class="mt-1 font-mono text-xs font-semibold tracking-wide text-[#A87B22]">{{ $pendaftar->nomor_pendaftaran }}</p>
                </div>
                <x-badge :variant="$statusVariants[$pendaftar->status] ?? 'neutral'">{{ $statusLabels[$pendaftar->status] ?? ucfirst((string) $pendaftar->status) }}</x-badge>
            </div>

            <div class="space-y-8 px-5 py-6 sm:px-6">
                <section>
                    <h3 class="flex items-center gap-2 text-sm font-bold text-[#0F2A44]">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#FFEFD6] text-[#8A5A00]">
                            <x-icon name="clipboard-check" class="h-3.5 w-3.5" />
                        </span>
                        Pilihan Pendaftaran
                    </h3>
                    <dl class="mt-4 grid gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Program Studi</dt>
                            <dd class="mt-1 font-semibold text-[#0F2A44]">
                                {{ $pendaftar->programStudi?->nama ?? '-' }}
                                @if ($pendaftar->programStudi?->jenjang)
                                    <span class="font-normal text-slate-500">({{ $pendaftar->programStudi->jenjang }})</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Gelombang / Jalur Masuk</dt>
                            <dd class="mt-1 font-semibold text-[#0F2A44]">
                                {{ $pendaftar->jadwalPmb?->gelombang ?? '-' }}
                                @if ($pendaftar->jadwalPmb?->jalur_masuk)
                                    <span class="font-normal text-slate-500">&mdash; {{ $pendaftar->jadwalPmb->jalur_masuk }}</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </section>

                <section class="border-t border-slate-100 pt-6">
                    <h3 class="flex items-center gap-2 text-sm font-bold text-[#0F2A44]">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#FFEFD6] text-[#8A5A00]">
                            <x-icon name="users" class="h-3.5 w-3.5" />
                        </span>
                        Data Diri
                    </h3>
                    <dl class="mt-4 grid gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</dt>
                            <dd class="mt-1 font-semibold text-[#0F2A44]">{{ $pendaftar->nama_lengkap }}</dd>
                        </div>
                        <div>
                            <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">NIK</dt>
                            <dd class="mt-1 text-slate-700 tabular-nums">{{ $pendaftar->nik }}</dd>
                        </div>
                        <div>
                            <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Jenis Kelamin</dt>
                            <dd class="mt-1 text-slate-700">{{ $pendaftar->jenisKelaminLabel() }}</dd>
                        </div>
                        <div>
                            <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Tempat, Tanggal Lahir</dt>
                            <dd class="mt-1 text-slate-700">{{ $pendaftar->tempat_lahir }}, {{ \App\Support\Format::tanggal($pendaftar->tanggal_lahir) }}</dd>
                        </div>
                        <div>
                            <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Email</dt>
                            <dd class="mt-1 break-all">
                                <a href="mailto:{{ $pendaftar->email }}" class="font-medium text-[#0F2A44] hover:text-[#C89B3C]">{{ $pendaftar->email }}</a>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Nomor HP / WhatsApp</dt>
                            <dd class="mt-1 text-slate-700 tabular-nums">{{ $pendaftar->no_hp }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Alamat Lengkap</dt>
                            <dd class="mt-1 whitespace-pre-line leading-relaxed text-slate-700">{{ $pendaftar->alamat }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="border-t border-slate-100 pt-6">
                    <h3 class="flex items-center gap-2 text-sm font-bold text-[#0F2A44]">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#FFEFD6] text-[#8A5A00]">
                            <x-icon name="graduation-cap" class="h-3.5 w-3.5" />
                        </span>
                        Asal Pendidikan
                    </h3>
                    <dl class="mt-4 grid gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Nama Sekolah Asal</dt>
                            <dd class="mt-1 font-semibold text-[#0F2A44]">{{ $pendaftar->asal_sekolah }}</dd>
                        </div>
                        <div>
                            <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Tahun Lulus</dt>
                            <dd class="mt-1 text-slate-700 tabular-nums">{{ $pendaftar->tahun_lulus }}</dd>
                        </div>
                    </dl>
                </section>

                @if ($pendaftar->catatan_admin)
                    <section class="border-t border-slate-100 pt-6">
                        <h3 class="text-sm font-bold text-[#0F2A44]">Catatan Admin</h3>
                        <p class="mt-2 whitespace-pre-line rounded-xl bg-slate-50 px-4 py-3 text-sm leading-relaxed text-slate-700">{{ $pendaftar->catatan_admin }}</p>
                    </section>
                @endif
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/50 px-5 py-4 sm:px-6">
                <p class="text-xs text-slate-500">
                    Dikirim {{ $pendaftar->created_at?->format('d/m/Y H:i') ?? '-' }}
                    @if ($pendaftar->updated_at && ! $pendaftar->updated_at->equalTo($pendaftar->created_at))
                        &middot; Diperbarui {{ $pendaftar->updated_at->format('d/m/Y H:i') }}
                    @endif
                </p>
                <a href="{{ route('admin.pendaftar.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition-colors hover:text-[#0F2A44]">
                    <x-icon name="chevron-left" class="h-3.5 w-3.5" />
                    Kembali ke daftar pendaftar
                </a>
            </div>
        </article>

        {{-- Panel proses & aksi --}}
        <aside class="space-y-6">
            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <h2 class="text-base font-bold text-[#0F2A44]">Perbarui Status</h2>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">Tentukan tahap pemrosesan pendaftar dan tambahkan catatan internal bila diperlukan.</p>

                <form action="{{ route('admin.pendaftar.status', $pendaftar) }}" method="POST" class="mt-4 space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="status" class="field-label">Status Pendaftaran</label>
                        <select id="status" name="status"
                            @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('status')])>
                            @foreach (config('portal.status_pendaftar', ['baru', 'diproses', 'diterima', 'ditolak']) as $item)
                                <option value="{{ $item }}" @selected(old('status', $pendaftar->status) === $item)>{{ $statusLabels[$item] ?? ucfirst($item) }}</option>
                            @endforeach
                        </select>
                        <x-admin.form-errors name="status" />
                    </div>
                    <div>
                        <label for="catatan_admin" class="field-label">Catatan Admin (Opsional)</label>
                        <textarea id="catatan_admin" name="catatan_admin" rows="4" maxlength="1000"
                            placeholder="Contoh: Dokumen sudah lengkap, menunggu jadwal wawancara."
                            @class(['field-input resize-y', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('catatan_admin')])>{{ old('catatan_admin', $pendaftar->catatan_admin) }}</textarea>
                        <x-admin.form-errors name="catatan_admin" />
                    </div>
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#C89B3C] px-5 py-2.5 text-xs font-bold text-[#0F2A44] transition-colors hover:bg-[#D4AF37]">
                        <x-icon name="check" class="h-4 w-4" />
                        Simpan Status
                    </button>
                </form>
            </section>

            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <h2 class="text-base font-bold text-[#0F2A44]">Hubungi Pendaftar</h2>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">Gunakan kontak berikut untuk verifikasi data atau informasi seleksi.</p>
                <dl class="mt-4 space-y-3 text-xs">
                    <div>
                        <dt class="font-semibold uppercase tracking-wider text-slate-400">Email</dt>
                        <dd class="mt-0.5 break-all"><a href="mailto:{{ $pendaftar->email }}" class="font-medium text-[#0F2A44] hover:text-[#C89B3C]">{{ $pendaftar->email }}</a></dd>
                    </div>
                    <div>
                        <dt class="font-semibold uppercase tracking-wider text-slate-400">Nomor HP / WhatsApp</dt>
                        <dd class="mt-0.5 text-slate-600 tabular-nums">{{ $pendaftar->no_hp }}</dd>
                    </div>
                </dl>
                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#15803D] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#166534]">
                    <x-icon name="whatsapp" class="h-4 w-4" />
                    Chat via WhatsApp
                </a>
            </section>

            <section class="rounded-2xl border border-red-200 bg-red-50/50 p-5">
                <h2 class="text-sm font-bold text-red-800">Hapus Data Pendaftar</h2>
                <p class="mt-1 text-xs leading-relaxed text-red-700/80">Menghapus data pendaftar bersifat permanen dan tidak dapat dikembalikan.</p>
                <div class="mt-3">
                    <x-admin.delete-button
                        :action="route('admin.pendaftar.destroy', $pendaftar)"
                        label="Hapus Pendaftar Ini"
                        :confirm="'Hapus data pendaftar ' . $pendaftar->nama_lengkap . ' (' . $pendaftar->nomor_pendaftaran . ')? Tindakan ini tidak dapat dibatalkan.'"
                    />
                </div>
            </section>
        </aside>
    </div>
@endsection
