@extends('layouts.admin')

@section('title', 'Galeri')

@section('content')
    <x-admin.page-header
        title="Galeri Kampus"
        description="Kelola foto dan video kegiatan kampus untuk ditampilkan pada galeri publik dan halaman paket wisata."
    >
        <x-button :href="route('admin.galeri.create')" variant="gold" size="sm" icon="plus">Tambah Media</x-button>
    </x-admin.page-header>

    @php
        $kategoriLabels = [
            'fasilitas' => 'Fasilitas',
            'praktik' => 'Praktik',
            'event' => 'Event',
            'wisata_edukasi' => 'Wisata Edukasi',
        ];
        $mediaLabels = [
            'image' => 'Gambar',
            'video' => 'Video',
        ];
    @endphp

    <form method="GET" action="{{ route('admin.galeri.index') }}" class="mb-5 flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm lg:flex-row lg:items-center">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <x-icon name="search" class="h-4 w-4" />
            </span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul atau keterangan media..." class="field-input pl-10" aria-label="Cari galeri">
        </div>
        <div class="grid grid-cols-2 gap-3 sm:flex sm:items-center">
            <select name="kategori" class="field-input sm:w-44" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>
                @foreach (config('portal.kategori_galeri', ['fasilitas', 'praktik', 'event', 'wisata_edukasi']) as $item)
                    <option value="{{ $item }}" @selected($kategori === $item)>{{ $kategoriLabels[$item] ?? ucfirst($item) }}</option>
                @endforeach
            </select>
            <select name="media_type" class="field-input sm:w-36" aria-label="Filter jenis media">
                <option value="">Semua Media</option>
                @foreach (config('portal.media_type', ['image', 'video']) as $item)
                    <option value="{{ $item }}" @selected($mediaType === $item)>{{ $mediaLabels[$item] ?? ucfirst($item) }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0F2A44] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#163A5C]">
                <x-icon name="filter" class="h-3.5 w-3.5" />
                Terapkan
            </button>
            @if ($q !== '' || $kategori !== '' || $mediaType !== '')
                <a href="{{ route('admin.galeri.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 transition-colors hover:border-slate-300 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[940px] text-left text-sm">
                <thead class="bg-slate-50/80 text-[0.68rem] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Media</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Judul &amp; Keterangan</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Kategori</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Jenis</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Paket Terkait</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Unggulan</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($galleries as $galeri)
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <x-img
                                    :src="\App\Support\Media::galleryThumbnail($galeri->file_path, $galeri->media_type)"
                                    :alt="$galeri->judul"
                                    :fallback="$galeri->media_type === 'video' ? 'images/placeholder-video.svg' : 'images/placeholder-gallery.svg'"
                                    class="h-12 w-16 rounded-lg object-cover ring-1 ring-slate-200"
                                />
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="line-clamp-1 max-w-[220px] font-semibold text-[#0F2A44]">{{ $galeri->judul }}</p>
                                @if ($galeri->caption)
                                    <p class="mt-0.5 line-clamp-1 max-w-[220px] text-xs text-slate-500">{{ $galeri->caption }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <x-badge variant="outline">{{ $kategoriLabels[$galeri->kategori] ?? ucfirst((string) $galeri->kategori) }}</x-badge>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600">
                                    <x-icon :name="$galeri->media_type === 'video' ? 'play' : 'photo'" class="h-3.5 w-3.5 text-[#C89B3C]" />
                                    {{ $mediaLabels[$galeri->media_type] ?? ucfirst((string) $galeri->media_type) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $galeri->tourPackage?->nama_paket ?? '-' }}</td>
                            <td class="px-4 py-3.5">
                                @if ($galeri->is_featured)
                                    <x-badge variant="gold">Unggulan</x-badge>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.galeri.edit', $galeri) }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-slate-50">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        Edit
                                    </a>
                                    <x-admin.delete-button
                                        :action="route('admin.galeri.destroy', $galeri)"
                                        label="Hapus"
                                        :confirm="'Hapus media galeri ' . $galeri->judul . '? Tindakan ini tidak dapat dibatalkan.'"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 ring-1 ring-slate-200/80">
                                    <x-icon name="photo" class="h-5 w-5" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-slate-600">{{ $q !== '' || $kategori !== '' || $mediaType !== '' ? 'Tidak ada media yang cocok' : 'Belum ada media galeri' }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $q !== '' || $kategori !== '' || $mediaType !== '' ? 'Coba ubah kata kunci atau filter.' : 'Unggah foto atau tambahkan video kegiatan kampus pertama.' }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $galleries->links('pagination.tailwind') }}
@endsection
