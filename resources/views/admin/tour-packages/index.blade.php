@extends('layouts.admin')

@section('title', 'Paket Wisata Edukasi')

@section('content')
    <x-admin.page-header
        title="Paket Wisata Edukasi"
        description="Kelola katalog paket wisata edukasi beserta harga, durasi, kuota, fasilitas termasuk, dan gambar sampul."
    >
        <x-button :href="route('admin.tour-packages.create')" variant="gold" size="sm" icon="plus">Tambah Paket</x-button>
    </x-admin.page-header>

    <form method="GET" action="{{ route('admin.tour-packages.index') }}" class="mb-5 flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm lg:flex-row lg:items-center">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <x-icon name="search" class="h-4 w-4" />
            </span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama paket atau durasi..." class="field-input pl-10" aria-label="Cari paket wisata">
        </div>
        <div class="grid grid-cols-2 gap-3 sm:flex sm:items-center">
            <select name="prodi" class="field-input sm:w-52" aria-label="Filter program studi">
                <option value="">Semua Program Studi</option>
                @foreach ($prodis as $prodi)
                    <option value="{{ $prodi->id }}" @selected((string) $prodiFilter === (string) $prodi->id)>{{ $prodi->nama }}</option>
                @endforeach
            </select>
            <select name="status" class="field-input sm:w-40" aria-label="Filter status">
                <option value="">Semua Status</option>
                <option value="1" @selected($status === '1')>Aktif</option>
                <option value="0" @selected($status === '0')>Nonaktif</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0F2A44] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#163A5C]">
                <x-icon name="filter" class="h-3.5 w-3.5" />
                Terapkan
            </button>
            @if ($q !== '' || $prodiFilter || $status !== '')
                <a href="{{ route('admin.tour-packages.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 transition-colors hover:border-slate-300 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1080px] text-left text-sm">
                <thead class="bg-slate-50/80 text-[0.68rem] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Paket</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Program Studi</th>
                        <th scope="col" class="px-4 py-3 text-right font-semibold">Harga</th>
                        <th scope="col" class="px-4 py-3 text-center font-semibold">Kapasitas</th>
                        <th scope="col" class="px-4 py-3 text-center font-semibold">Galeri</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($packages as $package)
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <x-img :src="$package->thumbnail_path" :alt="$package->nama_paket" fallback="images/placeholder-package.svg" class="h-12 w-16 shrink-0 rounded-lg object-cover ring-1 ring-slate-200" />
                                    <div class="min-w-0">
                                        <p class="line-clamp-1 max-w-[240px] font-semibold text-[#0F2A44]">{{ $package->nama_paket }}</p>
                                        <p class="mt-0.5 text-[0.7rem] text-slate-400">{{ $package->durasi ?: 'Durasi fleksibel' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $package->programStudi?->nama ?? 'Lintas program' }}</td>
                            <td class="px-4 py-3.5 text-right text-sm font-semibold whitespace-nowrap text-[#0F2A44] tabular-nums">{{ \App\Support\Format::rupiah($package->harga) }}</td>
                            <td class="px-4 py-3.5 text-center text-xs text-slate-600 tabular-nums whitespace-nowrap">
                                @if ($package->kapasitas_min || $package->kapasitas_max)
                                    {{ $package->kapasitas_min ?? '-' }}&ndash;{{ $package->kapasitas_max ?? '-' }} org
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center text-xs font-semibold text-slate-600 tabular-nums">{{ $package->galleries_count }}</td>
                            <td class="px-4 py-3.5">
                                @if ($package->is_active)
                                    <x-badge variant="success">Aktif</x-badge>
                                @else
                                    <x-badge variant="neutral">Nonaktif</x-badge>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.tour-packages.edit', $package) }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-slate-50">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        Edit
                                    </a>
                                    <x-admin.delete-button
                                        :action="route('admin.tour-packages.destroy', $package)"
                                        label="Hapus"
                                        :confirm="'Hapus paket wisata ' . $package->nama_paket . '? Tindakan ini tidak dapat dibatalkan.'"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 ring-1 ring-slate-200/80">
                                    <x-icon name="compass" class="h-5 w-5" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-slate-600">{{ $q !== '' || $prodiFilter || $status !== '' ? 'Tidak ada paket yang cocok' : 'Belum ada paket wisata edukasi' }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $q !== '' || $prodiFilter || $status !== '' ? 'Coba ubah kata kunci atau filter.' : 'Tambahkan paket wisata edukasi untuk ditawarkan di situs publik.' }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $packages->links('pagination.tailwind') }}
@endsection
