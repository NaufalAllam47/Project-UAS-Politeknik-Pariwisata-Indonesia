@extends('layouts.admin')

@section('title', 'Mitra Industri')

@section('content')
    <x-admin.page-header
        title="Mitra Industri"
        description="Kelola daftar perusahaan mitra kerja sama industri, sektor usaha, logo, dan situs web."
    >
        <x-button :href="route('admin.mitra.create')" variant="gold" size="sm" icon="plus">Tambah Mitra</x-button>
    </x-admin.page-header>

    <form method="GET" action="{{ route('admin.mitra.index') }}" class="mb-5 flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <x-icon name="search" class="h-4 w-4" />
            </span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama perusahaan atau sektor..." class="field-input pl-10" aria-label="Cari mitra industri">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0F2A44] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#163A5C]">
                <x-icon name="filter" class="h-3.5 w-3.5" />
                Cari
            </button>
            @if ($q !== '')
                <a href="{{ route('admin.mitra.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 transition-colors hover:border-slate-300 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-slate-50/80 text-[0.68rem] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Logo</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Nama Perusahaan</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Sektor</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Situs Web</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($mitras as $mitra)
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <div class="flex h-12 w-20 items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-white p-1.5">
                                    <x-img :src="$mitra->logo_path" :alt="'Logo ' . $mitra->nama_perusahaan" fallback="images/placeholder-logo.svg" class="max-h-full max-w-full object-contain" />
                                </div>
                            </td>
                            <td class="px-4 py-3.5 font-semibold text-[#0F2A44]">{{ $mitra->nama_perusahaan }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $mitra->sektor ?: '-' }}</td>
                            <td class="px-4 py-3.5 text-xs">
                                @if ($mitra->website_url)
                                    <a href="{{ $mitra->website_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-semibold text-[#0F2A44] hover:text-[#C89B3C]">
                                        <x-icon name="external-link" class="h-3.5 w-3.5" />
                                        Kunjungi
                                    </a>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.mitra.edit', $mitra) }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-slate-50">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        Edit
                                    </a>
                                    <x-admin.delete-button
                                        :action="route('admin.mitra.destroy', $mitra)"
                                        label="Hapus"
                                        :confirm="'Hapus mitra ' . $mitra->nama_perusahaan . '? Tindakan ini tidak dapat dibatalkan.'"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 ring-1 ring-slate-200/80">
                                    <x-icon name="handshake" class="h-5 w-5" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-slate-600">{{ $q !== '' ? 'Tidak ada mitra yang cocok' : 'Belum ada mitra industri' }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $q !== '' ? 'Coba gunakan kata kunci lain.' : 'Tambahkan perusahaan mitra untuk ditampilkan di halaman karier.' }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $mitras->links('pagination.tailwind') }}
@endsection
