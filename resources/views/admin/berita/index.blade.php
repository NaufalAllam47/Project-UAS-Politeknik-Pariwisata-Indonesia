@extends('layouts.admin')

@section('title', 'Berita & Agenda')

@section('content')
    <x-admin.page-header
        title="Berita, Agenda & Pengumuman"
        description="Kelola konten berita, agenda kegiatan, dan pengumuman resmi kampus."
    >
        <x-button :href="route('admin.berita.create')" variant="gold" size="sm" icon="plus">Tulis Berita</x-button>
    </x-admin.page-header>

    @php
        $kategoriLabels = [
            'berita' => 'Berita',
            'pengumuman' => 'Pengumuman',
            'agenda' => 'Agenda',
        ];
    @endphp

    <form method="GET" action="{{ route('admin.berita.index') }}" class="mb-5 flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm lg:flex-row lg:items-center">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <x-icon name="search" class="h-4 w-4" />
            </span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul atau isi berita..." class="field-input pl-10" aria-label="Cari berita">
        </div>
        <div class="grid grid-cols-2 gap-3 sm:flex sm:items-center">
            <select name="kategori" class="field-input sm:w-44" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>
                @foreach ($validKategori as $item)
                    <option value="{{ $item }}" @selected($kategori === $item)>{{ $kategoriLabels[$item] ?? ucfirst($item) }}</option>
                @endforeach
            </select>
            <select name="status" class="field-input sm:w-40" aria-label="Filter status">
                <option value="">Semua Status</option>
                <option value="published" @selected($status === 'published')>Terbit</option>
                <option value="draft" @selected($status === 'draft')>Draft</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0F2A44] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#163A5C]">
                <x-icon name="filter" class="h-3.5 w-3.5" />
                Terapkan
            </button>
            @if ($q !== '' || $kategori !== '' || $status !== '')
                <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 transition-colors hover:border-slate-300 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-slate-50/80 text-[0.68rem] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Judul</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Kategori</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Penulis</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Jadwal Terbit</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($beritas as $berita)
                        @php
                            $isPublished = $berita->published_at !== null && $berita->published_at->lte(now());
                        @endphp
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <x-img :src="$berita->thumbnail_path" :alt="$berita->judul" fallback="images/placeholder-news.svg" class="h-12 w-16 shrink-0 rounded-lg object-cover ring-1 ring-slate-200" />
                                    <div class="min-w-0">
                                        <p class="line-clamp-2 max-w-xs font-semibold text-[#0F2A44]">{{ $berita->judul }}</p>
                                        <p class="mt-0.5 truncate text-[0.7rem] text-slate-400">/{{ $berita->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <x-badge variant="outline">{{ $kategoriLabels[$berita->kategori] ?? ucfirst((string) $berita->kategori) }}</x-badge>
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($isPublished)
                                    <x-badge variant="success">Terbit</x-badge>
                                @elseif ($berita->published_at !== null && $berita->published_at->gt(now()))
                                    <x-badge variant="warning">Terjadwal</x-badge>
                                @else
                                    <x-badge variant="neutral">Draft</x-badge>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $berita->user?->name ?? '-' }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-600 tabular-nums">
                                {{ $berita->published_at ? $berita->published_at->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($isPublished)
                                        <a href="{{ route('berita.show', $berita) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition-colors hover:border-[#0F2A44] hover:text-[#0F2A44]" title="Lihat di situs publik">
                                            <x-icon name="eye" class="h-3.5 w-3.5" />
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.berita.edit', $berita) }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-slate-50">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        Edit
                                    </a>
                                    <x-admin.delete-button
                                        :action="route('admin.berita.destroy', $berita)"
                                        label="Hapus"
                                        :confirm="'Hapus berita ' . $berita->judul . '? Tindakan ini tidak dapat dibatalkan.'"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 ring-1 ring-slate-200/80">
                                    <x-icon name="megaphone" class="h-5 w-5" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-slate-600">{{ $q !== '' || $kategori !== '' || $status !== '' ? 'Tidak ada berita yang cocok' : 'Belum ada berita atau agenda' }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $q !== '' || $kategori !== '' || $status !== '' ? 'Coba ubah kata kunci atau filter.' : 'Mulai tulis berita, agenda, atau pengumuman pertama kampus.' }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $beritas->links('pagination.tailwind') }}
@endsection
