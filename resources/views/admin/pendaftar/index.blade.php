@extends('layouts.admin')

@section('title', 'Pendaftaran PMB')

@section('content')
    <x-admin.page-header
        title="Pendaftaran Mahasiswa Baru"
        description="Pantau dan proses data pendaftar online yang dikirim melalui formulir PMB di situs publik."
    />

    @php
        $statusLabels = \App\Models\PendaftarPmb::STATUS_LABELS;
        $statusVariants = \App\Models\PendaftarPmb::STATUS_VARIANTS;
        $hasFilter = $q !== '' || $status !== '' || $prodiFilter || $jadwalFilter;
    @endphp

    {{-- Ringkasan status --}}
    <section class="mb-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-5" aria-label="Ringkasan status pendaftar">
        @foreach (['semua' => 'Semua'] + $statusLabels as $key => $label)
            @php
                $isActive = $key === 'semua' ? $status === '' : $status === $key;
                $queryParams = array_filter([
                    'status' => $key === 'semua' ? null : $key,
                    'q' => $q !== '' ? $q : null,
                    'prodi' => $prodiFilter,
                    'jadwal' => $jadwalFilter,
                ], static fn ($value) => $value !== null && $value !== '');
            @endphp
            <a href="{{ route('admin.pendaftar.index', $queryParams) }}"
               class="group rounded-2xl border bg-white p-4 shadow-sm transition-all {{ $isActive ? 'border-[#C89B3C] ring-1 ring-[#C89B3C]/30' : 'border-slate-200/80 hover:border-[#C89B3C]/50' }}">
                <p class="text-[0.68rem] font-bold uppercase tracking-wider {{ $isActive ? 'text-[#A87B22]' : 'text-slate-500' }}">{{ $label }}</p>
                <p class="mt-2 text-2xl font-bold leading-none text-[#0F2A44] tabular-nums">{{ number_format((int) ($counts[$key] ?? 0), 0, ',', '.') }}</p>
            </a>
        @endforeach
    </section>

    <form method="GET" action="{{ route('admin.pendaftar.index') }}" class="mb-5 flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
        <div class="grid gap-3 lg:grid-cols-12">
            <div class="relative lg:col-span-5">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari nomor pendaftaran, nama, NIK, email, HP, atau sekolah..." class="field-input pl-10" aria-label="Cari pendaftar">
            </div>
            <div class="lg:col-span-2">
                <select name="status" class="field-input" aria-label="Filter status">
                    <option value="">Semua Status</option>
                    @foreach ($statusLabels as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-3">
                <select name="prodi" class="field-input" aria-label="Filter program studi">
                    <option value="">Semua Program Studi</option>
                    @foreach ($prodis as $prodi)
                        <option value="{{ $prodi->id }}" @selected((int) $prodiFilter === (int) $prodi->id)>{{ $prodi->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <select name="jadwal" class="field-input" aria-label="Filter gelombang">
                    <option value="">Semua Gelombang</option>
                    @foreach ($jadwals as $jadwal)
                        <option value="{{ $jadwal->id }}" @selected((int) $jadwalFilter === (int) $jadwal->id)>{{ $jadwal->gelombang }} &mdash; {{ $jadwal->jalur_masuk }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0F2A44] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#163A5C]">
                <x-icon name="filter" class="h-3.5 w-3.5" />
                Terapkan
            </button>
            @if ($hasFilter)
                <a href="{{ route('admin.pendaftar.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 transition-colors hover:border-slate-300 hover:bg-slate-50">Reset</a>
            @endif
            <span class="ml-auto text-xs text-slate-500">
                Total <strong class="font-semibold text-[#0F2A44] tabular-nums">{{ number_format($pendaftars->total(), 0, ',', '.') }}</strong> pendaftar
            </span>
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] text-left text-sm">
                <thead class="bg-slate-50/80 text-[0.68rem] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Pendaftar</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Program Studi</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Gelombang</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Kontak</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($pendaftars as $pendaftar)
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-[#0F2A44]">{{ $pendaftar->nama_lengkap }}</p>
                                <p class="mt-0.5 font-mono text-[0.7rem] font-semibold tracking-wide text-[#A87B22]">{{ $pendaftar->nomor_pendaftaran }}</p>
                                <p class="mt-0.5 text-[0.7rem] text-slate-400">NIK {{ $pendaftar->nik }} &middot; {{ $pendaftar->asal_sekolah }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="text-xs font-semibold text-slate-700">{{ $pendaftar->programStudi?->nama ?? '-' }}</p>
                                @if ($pendaftar->programStudi?->jenjang)
                                    <p class="mt-0.5 text-[0.68rem] text-slate-400">{{ $pendaftar->programStudi->jenjang }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="text-xs font-semibold text-slate-700">{{ $pendaftar->jadwalPmb?->gelombang ?? '-' }}</p>
                                <p class="mt-0.5 text-[0.68rem] text-slate-400">{{ $pendaftar->jadwalPmb?->jalur_masuk ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="break-all text-xs text-slate-600">{{ $pendaftar->email }}</p>
                                <p class="mt-0.5 text-xs text-slate-500 tabular-nums">{{ $pendaftar->no_hp }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <x-badge :variant="$statusVariants[$pendaftar->status] ?? 'neutral'">{{ $statusLabels[$pendaftar->status] ?? ucfirst((string) $pendaftar->status) }}</x-badge>
                                <p class="mt-1 text-[0.68rem] text-slate-400 tabular-nums">{{ $pendaftar->created_at?->format('d/m/Y H:i') }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.pendaftar.show', $pendaftar) }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-slate-50">
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                        Detail
                                    </a>
                                    <x-admin.delete-button
                                        :action="route('admin.pendaftar.destroy', $pendaftar)"
                                        label="Hapus"
                                        :confirm="'Hapus data pendaftar ' . $pendaftar->nama_lengkap . ' (' . $pendaftar->nomor_pendaftaran . ')? Tindakan ini tidak dapat dibatalkan.'"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 ring-1 ring-slate-200/80">
                                    <x-icon name="clipboard-check" class="h-5 w-5" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-slate-600">{{ $hasFilter ? 'Tidak ada pendaftar yang cocok' : 'Belum ada pendaftar' }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $hasFilter ? 'Coba ubah kata kunci atau filter yang dipilih.' : 'Data pendaftar dari formulir online /pmb/daftar akan muncul di sini.' }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $pendaftars->links('pagination.tailwind') }}
@endsection
