@extends('layouts.admin')

@section('title', 'Detail Pesan Kontak')

@section('content')
    <x-admin.page-header
        title="Detail Pesan Kontak"
        :description="'Subjek: ' . $pesan->subjek"
        :back="route('admin.pesan.index')"
    />

    @php
        $statusLabels = [
            'baru' => 'Baru',
            'dibaca' => 'Dibaca',
            'dibalas' => 'Dibalas',
        ];
        $statusVariants = [
            'baru' => 'warning',
            'dibaca' => 'neutral',
            'dibalas' => 'success',
        ];
    @endphp

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Isi pesan --}}
        <article class="lg:col-span-2 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div class="min-w-0">
                    <p class="text-[0.68rem] font-bold uppercase tracking-[0.16em] text-[#C89B3C]">Pesan Masuk</p>
                    <h2 class="mt-1 text-lg font-bold text-[#0F2A44]">{{ $pesan->subjek }}</h2>
                </div>
                <x-badge :variant="$statusVariants[$pesan->status] ?? 'neutral'">{{ $statusLabels[$pesan->status] ?? ucfirst((string) $pesan->status) }}</x-badge>
            </div>

            <div class="px-5 py-5 sm:px-6">
                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 rounded-xl bg-slate-50/80 px-4 py-3 text-xs text-slate-600">
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="users" class="h-3.5 w-3.5 text-slate-400" />
                        <strong class="font-semibold text-[#0F2A44]">{{ $pesan->nama_pengirim }}</strong>
                    </span>
                    <a href="mailto:{{ $pesan->email }}" class="inline-flex items-center gap-1.5 hover:text-[#0F2A44]">
                        <x-icon name="mail" class="h-3.5 w-3.5 text-slate-400" />
                        {{ $pesan->email }}
                    </a>
                    <span class="inline-flex items-center gap-1.5 tabular-nums">
                        <x-icon name="clock" class="h-3.5 w-3.5 text-slate-400" />
                        {{ $pesan->created_at?->format('d/m/Y H:i') ?? '-' }}
                    </span>
                </div>

                <div class="mt-5 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $pesan->pesan }}</div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/50 px-5 py-4 sm:px-6">
                <a href="{{ $replyMailto }}" class="inline-flex items-center gap-2 rounded-full bg-[#0F2A44] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#163A5C]">
                    <x-icon name="send" class="h-3.5 w-3.5" />
                    Balas via Email
                </a>
                <a href="{{ route('admin.pesan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition-colors hover:text-[#0F2A44]">
                    <x-icon name="chevron-left" class="h-3.5 w-3.5" />
                    Kembali ke daftar pesan
                </a>
            </div>
        </article>

        {{-- Panel status & aksi --}}
        <aside class="space-y-6">
            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <h2 class="text-base font-bold text-[#0F2A44]">Perbarui Status</h2>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">Tandai pesan sesuai tahap penanganan oleh tim humas.</p>

                <form action="{{ route('admin.pesan.status', $pesan) }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="status" class="field-label">Status Pesan</label>
                        <select id="status" name="status"
                            @class(['field-input', 'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('status')])>
                            @foreach (config('portal.status_pesan', ['baru', 'dibaca', 'dibalas']) as $item)
                                <option value="{{ $item }}" @selected(old('status', $pesan->status) === $item)>{{ $statusLabels[$item] ?? ucfirst($item) }}</option>
                            @endforeach
                        </select>
                        <x-admin.form-errors name="status" />
                    </div>
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#C89B3C] px-5 py-2.5 text-xs font-bold text-[#0F2A44] transition-colors hover:bg-[#D4AF37]">
                        <x-icon name="check" class="h-4 w-4" />
                        Simpan Status
                    </button>
                </form>
            </section>

            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <h2 class="text-base font-bold text-[#0F2A44]">Informasi Pengirim</h2>
                <dl class="mt-4 space-y-3 text-xs">
                    <div>
                        <dt class="font-semibold uppercase tracking-wider text-slate-400">Nama</dt>
                        <dd class="mt-0.5 text-sm font-semibold text-[#0F2A44]">{{ $pesan->nama_pengirim }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold uppercase tracking-wider text-slate-400">Email</dt>
                        <dd class="mt-0.5 break-all"><a href="mailto:{{ $pesan->email }}" class="font-medium text-[#0F2A44] hover:text-[#C89B3C]">{{ $pesan->email }}</a></dd>
                    </div>
                    <div>
                        <dt class="font-semibold uppercase tracking-wider text-slate-400">Dikirim Pada</dt>
                        <dd class="mt-0.5 text-slate-600 tabular-nums">{{ $pesan->created_at?->format('d/m/Y H:i') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold uppercase tracking-wider text-slate-400">Terakhir Diperbarui</dt>
                        <dd class="mt-0.5 text-slate-600 tabular-nums">{{ $pesan->updated_at?->format('d/m/Y H:i') ?? '-' }}</dd>
                    </div>
                </dl>
            </section>

            @if (auth()->user()?->isAdmin())
                <section class="rounded-2xl border border-red-200 bg-red-50/50 p-5">
                    <h2 class="text-sm font-bold text-red-800">Hapus Pesan</h2>
                    <p class="mt-1 text-xs leading-relaxed text-red-700/80">Menghapus pesan bersifat permanen dan tidak dapat dikembalikan.</p>
                    <div class="mt-3">
                        <x-admin.delete-button
                            :action="route('admin.pesan.destroy', $pesan)"
                            label="Hapus Pesan Ini"
                            :confirm="'Hapus pesan dari ' . $pesan->nama_pengirim . '? Tindakan ini tidak dapat dibatalkan.'"
                        />
                    </div>
                </section>
            @endif
        </aside>
    </div>
@endsection
