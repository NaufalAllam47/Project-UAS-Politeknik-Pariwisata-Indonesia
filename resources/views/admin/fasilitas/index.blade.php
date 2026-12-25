@extends('layouts.admin')

@section('title', 'Fasilitas')

@section('content')
    <x-admin.page-header
        title="Fasilitas Kampus"
        description="Kelola fasilitas praktik, laboratorium, dan sarana pendukung pembelajaran beserta foto."
    >
        <x-button :href="route('admin.fasilitas.create')" variant="gold" size="sm" icon="plus">Tambah Fasilitas</x-button>
    </x-admin.page-header>

    <form method="GET" action="{{ route('admin.fasilitas.index') }}" class="mb-5 flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <x-icon name="search" class="h-4 w-4" />
            </span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, kategori, atau deskripsi fasilitas..." class="field-input pl-10" aria-label="Cari fasilitas">
        </div>
        <select name="prodi" class="field-input sm:w-56" aria-label="Filter program studi">
            <option value="">Semua Program Studi</option>
            @foreach ($prodis as $prodi)
                <option value="{{ $prodi->id }}" @selected((string) $prodiFilter === (string) $prodi->id)>{{ $prodi->nama }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0F2A44] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#163A5C]">
                <x-icon name="filter" class="h-3.5 w-3.5" />
                Terapkan
            </button>
            @if ($q !== '' || $prodiFilter)
                <a href="{{ route('admin.fasilitas.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 transition-colors hover:border-slate-300 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-left text-sm">
                <thead class="bg-slate-50/80 text-[0.68rem] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Gambar</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Nama Fasilitas</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Program Studi</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($fasilitas as $item)
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <x-img :src="$item->gambar_path" :alt="$item->nama" fallback="images/placeholder.svg" class="h-12 w-16 rounded-lg object-cover ring-1 ring-slate-200" />
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="font-semibold text-[#0F2A44]">{{ $item->nama }}</p>
                                <p class="mt-0.5 text-[0.7rem] text-[#A87B22]">{{ $item->kategori ?: 'Fasilitas umum' }}</p>
                                @if ($item->deskripsi)
                                    <p class="mt-1 line-clamp-1 max-w-md text-xs text-slate-500">{{ $item->deskripsi }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $item->programStudi?->nama ?? 'Lintas program' }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.fasilitas.edit', $item) }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-slate-50">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        Edit
                                    </a>
                                    <x-admin.delete-button
                                        :action="route('admin.fasilitas.destroy', $item)"
                                        label="Hapus"
                                        :confirm="'Hapus fasilitas ' . $item->nama . '? Tindakan ini tidak dapat dibatalkan.'"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center">
                                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 ring-1 ring-slate-200/80">
                                    <x-icon name="building" class="h-5 w-5" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-slate-600">{{ $q !== '' || $prodiFilter ? 'Tidak ada fasilitas yang cocok' : 'Belum ada fasilitas' }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $q !== '' || $prodiFilter ? 'Coba ubah kata kunci atau filter program studi.' : 'Tambahkan fasilitas kampus untuk melengkapi profil.' }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $fasilitas->links('pagination.tailwind') }}
@endsection
