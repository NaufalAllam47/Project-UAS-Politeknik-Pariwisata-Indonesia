@extends('layouts.admin')

@section('title', 'Program Studi')

@section('content')
    <x-admin.page-header
        title="Program Studi"
        description="Kelola daftar program studi vokasi beserta jenjang, akreditasi, deskripsi, dan prospek karier."
    >
        <x-button :href="route('admin.prodi.create')" variant="gold" size="sm" icon="plus">Tambah Program Studi</x-button>
    </x-admin.page-header>

    <form method="GET" action="{{ route('admin.prodi.index') }}" class="mb-5 flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <x-icon name="search" class="h-4 w-4" />
            </span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, jenjang, atau akreditasi..." class="field-input pl-10" aria-label="Cari program studi">
        </div>
        <select name="status" class="field-input sm:w-44" aria-label="Filter status">
            <option value="">Semua Status</option>
            <option value="1" @selected($status === '1')>Aktif</option>
            <option value="0" @selected($status === '0')>Nonaktif</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0F2A44] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#163A5C]">
                <x-icon name="filter" class="h-3.5 w-3.5" />
                Terapkan
            </button>
            @if ($q !== '' || $status !== '')
                <a href="{{ route('admin.prodi.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 transition-colors hover:border-slate-300 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[860px] text-left text-sm">
                <thead class="bg-slate-50/80 text-[0.68rem] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Program Studi</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Jenjang</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Akreditasi</th>
                        <th scope="col" class="px-4 py-3 text-center font-semibold">Fasilitas</th>
                        <th scope="col" class="px-4 py-3 text-center font-semibold">Paket Wisata</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($prodis as $prodi)
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-[#0F2A44]">{{ $prodi->nama }}</p>
                                <p class="mt-0.5 text-[0.7rem] text-slate-400">/{{ $prodi->slug }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <x-badge variant="navy">{{ $prodi->jenjang }}</x-badge>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $prodi->akreditasi ?: '-' }}</td>
                            <td class="px-4 py-3.5 text-center text-xs font-semibold text-slate-600 tabular-nums">{{ $prodi->fasilitas_count }}</td>
                            <td class="px-4 py-3.5 text-center text-xs font-semibold text-slate-600 tabular-nums">{{ $prodi->tour_packages_count }}</td>
                            <td class="px-4 py-3.5">
                                @if ($prodi->is_active)
                                    <x-badge variant="success">Aktif</x-badge>
                                @else
                                    <x-badge variant="neutral">Nonaktif</x-badge>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.prodi.edit', $prodi) }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-slate-50">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        Edit
                                    </a>
                                    <x-admin.delete-button
                                        :action="route('admin.prodi.destroy', $prodi)"
                                        label="Hapus"
                                        :confirm="'Hapus program studi ' . $prodi->nama . '? Tindakan ini tidak dapat dibatalkan.'"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 ring-1 ring-slate-200/80">
                                    <x-icon name="graduation-cap" class="h-5 w-5" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-slate-600">{{ $q !== '' || $status !== '' ? 'Tidak ada program studi yang cocok' : 'Belum ada program studi' }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $q !== '' || $status !== '' ? 'Coba ubah kata kunci atau filter status.' : 'Tambahkan program studi pertama untuk ditampilkan di portal.' }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $prodis->links('pagination.tailwind') }}
@endsection
