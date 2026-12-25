@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <x-admin.page-header
        title="Ringkasan Dashboard"
        description="Pantau konten, pesan masuk, dan aktivitas pengelolaan portal Politeknik Pariwisata Indonesia."
    >
        <x-button :href="route('admin.berita.create')" variant="gold" size="sm" icon="plus">Tulis Berita</x-button>
        <x-button :href="route('admin.tour-packages.create')" variant="outline" size="sm" icon="compass">Tambah Paket</x-button>
    </x-admin.page-header>

    @php
        $toneIcon = [
            'navy' => 'bg-[#0F2A44]/10 text-[#0F2A44]',
            'gold' => 'bg-[#FBF4E4] text-[#A87B22]',
            'green' => 'bg-emerald-50 text-emerald-600',
            'red' => 'bg-red-50 text-red-600',
        ];
        $toneBar = [
            'navy' => 'bg-[#0F2A44]',
            'gold' => 'bg-[#C89B3C]',
            'green' => 'bg-emerald-500',
            'red' => 'bg-red-500',
        ];
        $statusPesan = [
            'baru' => ['label' => 'Baru', 'variant' => 'warning'],
            'dibaca' => ['label' => 'Dibaca', 'variant' => 'neutral'],
            'dibalas' => ['label' => 'Dibalas', 'variant' => 'success'],
        ];
    @endphp

    {{-- Statistik utama --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Statistik utama">
        @foreach ($stats as $stat)
            <article class="relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <span class="absolute inset-y-0 left-0 w-1 {{ $toneBar[$stat['tone']] ?? 'bg-[#0F2A44]' }}" aria-hidden="true"></span>
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $stat['label'] }}</p>
                        <p class="mt-2 text-3xl font-bold leading-none tracking-tight text-[#0F2A44] tabular-nums">{{ number_format((int) $stat['value'], 0, ',', '.') }}</p>
                        <p class="mt-2 text-xs text-slate-500">{{ $stat['meta'] }}</p>
                    </div>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl {{ $toneIcon[$stat['tone']] ?? 'bg-slate-100 text-slate-600' }}">
                        <x-icon :name="$stat['icon']" class="h-5 w-5" />
                    </span>
                </div>
            </article>
        @endforeach
    </section>

    {{-- Ringkasan modul --}}
    <section class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan modul">
        @foreach ($ringkasan as $item)
            <a href="{{ $item['route'] }}" class="group flex items-center gap-3.5 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm transition-all hover:border-[#C89B3C]/50 hover:shadow-md">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-50 text-[#0F2A44] ring-1 ring-slate-200/80 transition-colors group-hover:bg-[#FBF4E4] group-hover:text-[#A87B22]">
                    <x-icon :name="$item['icon']" class="h-5 w-5" />
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-xs font-semibold text-slate-500">{{ $item['label'] }}</span>
                    <span class="mt-0.5 flex items-baseline gap-2">
                        <span class="text-xl font-bold leading-none text-[#0F2A44] tabular-nums">{{ number_format((int) $item['value'], 0, ',', '.') }}</span>
                        <span class="truncate text-[0.68rem] text-slate-400">{{ $item['meta'] }}</span>
                    </span>
                </span>
                <x-icon name="chevron-right" class="h-4 w-4 shrink-0 text-slate-300 transition-transform group-hover:translate-x-0.5 group-hover:text-[#C89B3C]" />
            </a>
        @endforeach
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        {{-- Berita terbaru --}}
        <section class="xl:col-span-2 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="text-base font-bold text-[#0F2A44]">Berita &amp; Agenda Terbaru</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Pembaruan terakhir dari tim redaksi.</p>
                </div>
                <a href="{{ route('admin.berita.index') }}" class="inline-flex shrink-0 items-center gap-1 text-xs font-semibold text-[#0F2A44] hover:text-[#C89B3C]">
                    Lihat semua
                    <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                </a>
            </div>

            @if ($beritaTerbaru->isEmpty())
                <div class="flex flex-col items-center justify-center px-5 py-12 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 ring-1 ring-slate-200/80">
                        <x-icon name="megaphone" class="h-5 w-5" />
                    </span>
                    <p class="mt-3 text-sm font-semibold text-slate-600">Belum ada berita</p>
                    <p class="mt-1 text-xs text-slate-400">Mulai publikasikan berita atau agenda pertama kampus.</p>
                    <a href="{{ route('admin.berita.create') }}" class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-[#0F2A44] px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#163A5C]">
                        <x-icon name="plus" class="h-3.5 w-3.5" />
                        Tulis Berita
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[560px] text-left text-sm">
                        <thead class="bg-slate-50/80 text-[0.68rem] uppercase tracking-wider text-slate-500">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-semibold">Judul</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Kategori</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                                <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($beritaTerbaru as $berita)
                                @php
                                    $isPublished = $berita->published_at !== null && $berita->published_at->lte(now());
                                @endphp
                                <tr class="transition-colors hover:bg-slate-50/70">
                                    <td class="px-5 py-3.5">
                                        <p class="line-clamp-1 max-w-md font-semibold text-[#0F2A44]">{{ $berita->judul }}</p>
                                        <p class="mt-1 text-[0.7rem] text-slate-400">
                                            {{ $berita->user?->name ?? 'Redaksi' }} &middot; {{ $berita->updated_at?->diffForHumans() ?? '-' }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <x-badge variant="outline">{{ ucfirst($berita->kategori) }}</x-badge>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        @if ($isPublished)
                                            <x-badge variant="success">Terbit</x-badge>
                                        @else
                                            <x-badge variant="neutral">Draft</x-badge>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <a href="{{ route('admin.berita.edit', $berita) }}" class="inline-flex items-center gap-1 rounded-full border border-slate-200 px-3 py-1.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-slate-50">
                                            <x-icon name="pencil" class="h-3.5 w-3.5" />
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Pesan terbaru --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="text-base font-bold text-[#0F2A44]">Pesan Kontak Terbaru</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Pesan dari formulir kontak publik.</p>
                </div>
                <a href="{{ route('admin.pesan.index') }}" class="inline-flex shrink-0 items-center gap-1 text-xs font-semibold text-[#0F2A44] hover:text-[#C89B3C]">
                    Semua
                    <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                </a>
            </div>

            @if ($pesanTerbaru->isEmpty())
                <div class="flex flex-col items-center justify-center px-5 py-12 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 ring-1 ring-slate-200/80">
                        <x-icon name="inbox" class="h-5 w-5" />
                    </span>
                    <p class="mt-3 text-sm font-semibold text-slate-600">Kotak masuk kosong</p>
                    <p class="mt-1 text-xs text-slate-400">Belum ada pesan kontak yang masuk.</p>
                </div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($pesanTerbaru as $pesan)
                        @php $badge = $statusPesan[$pesan->status] ?? ['label' => ucfirst((string) $pesan->status), 'variant' => 'neutral']; @endphp
                        <li>
                            <a href="{{ route('admin.pesan.show', $pesan) }}" class="block px-5 py-3.5 transition-colors hover:bg-slate-50/70">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="truncate text-sm font-semibold text-[#0F2A44]">{{ $pesan->nama_pengirim }}</p>
                                    <x-badge :variant="$badge['variant']">{{ $badge['label'] }}</x-badge>
                                </div>
                                <p class="mt-1 line-clamp-1 text-xs font-medium text-slate-600">{{ $pesan->subjek }}</p>
                                <p class="mt-1 line-clamp-1 text-xs text-slate-400">{{ $pesan->pesan }}</p>
                                <p class="mt-1.5 text-[0.68rem] text-slate-400">{{ $pesan->created_at?->diffForHumans() ?? '-' }}</p>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    {{-- Paket wisata edukasi --}}
    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-base font-bold text-[#0F2A44]">Paket Wisata Edukasi</h2>
                <p class="mt-0.5 text-xs text-slate-500">Daftar paket berdasarkan harga terendah.</p>
            </div>
            <a href="{{ route('admin.tour-packages.index') }}" class="inline-flex shrink-0 items-center gap-1 text-xs font-semibold text-[#0F2A44] hover:text-[#C89B3C]">
                Kelola paket
                <x-icon name="chevron-right" class="h-3.5 w-3.5" />
            </a>
        </div>

        @if ($paketPopuler->isEmpty())
            <div class="flex flex-col items-center justify-center px-5 py-12 text-center">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 ring-1 ring-slate-200/80">
                    <x-icon name="compass" class="h-5 w-5" />
                </span>
                <p class="mt-3 text-sm font-semibold text-slate-600">Belum ada paket wisata</p>
                <p class="mt-1 text-xs text-slate-400">Tambahkan paket wisata edukasi untuk ditampilkan di situs publik.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[620px] text-left text-sm">
                    <thead class="bg-slate-50/80 text-[0.68rem] uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Nama Paket</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Program Studi</th>
                            <th scope="col" class="px-4 py-3 text-right font-semibold">Harga</th>
                            <th scope="col" class="px-4 py-3 text-center font-semibold">Galeri</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($paketPopuler as $paket)
                            <tr class="transition-colors hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <p class="line-clamp-1 max-w-sm font-semibold text-[#0F2A44]">{{ $paket->nama_paket }}</p>
                                    <p class="mt-0.5 text-[0.7rem] text-slate-400">{{ $paket->durasi ?: 'Durasi fleksibel' }}</p>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-600">{{ $paket->programStudi?->nama ?? 'Lintas program' }}</td>
                                <td class="px-4 py-3.5 text-right text-sm font-semibold text-[#0F2A44] tabular-nums">{{ \App\Support\Format::rupiah($paket->harga) }}</td>
                                <td class="px-4 py-3.5 text-center text-xs font-semibold text-slate-600 tabular-nums">{{ $paket->galleries_count }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('admin.tour-packages.edit', $paket) }}" class="inline-flex items-center gap-1 rounded-full border border-slate-200 px-3 py-1.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-slate-50">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
