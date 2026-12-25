@extends('layouts.admin')

@section('title', 'Pesan Kontak')

@section('content')
    <x-admin.page-header
        title="Pesan Kontak Masuk"
        description="Pantau dan tindak lanjuti pesan yang dikirim melalui formulir kontak situs publik."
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
        $tabs = array_merge(['' => 'Semua'], $statusLabels);
    @endphp

    <div class="mb-4 flex flex-wrap gap-2" role="tablist" aria-label="Filter status pesan">
        @foreach ($tabs as $key => $label)
            @php
                $isActive = $status === (string) $key;
                $count = $key === '' ? ($counts['semua'] ?? 0) : ($counts[$key] ?? 0);
                $query = array_filter(['q' => $q, 'status' => $key], static fn ($value) => $value !== '');
            @endphp
            <a href="{{ route('admin.pesan.index', $query) }}"
                class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-xs font-semibold transition-colors {{ $isActive ? 'border-[#0F2A44] bg-[#0F2A44] text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-[#0F2A44] hover:text-[#0F2A44]' }}">
                {{ $label }}
                <span class="rounded-full px-2 py-0.5 text-[0.65rem] font-bold tabular-nums {{ $isActive ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $count }}</span>
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.pesan.index') }}" class="mb-5 flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
        <input type="hidden" name="status" value="{{ $status }}">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <x-icon name="search" class="h-4 w-4" />
            </span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama pengirim, email, subjek, atau pesan..." class="field-input pl-10" aria-label="Cari pesan kontak">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0F2A44] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#163A5C]">
                <x-icon name="search" class="h-3.5 w-3.5" />
                Cari
            </button>
            @if ($q !== '')
                <a href="{{ route('admin.pesan.index', array_filter(['status' => $status])) }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 transition-colors hover:border-slate-300 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[860px] text-left text-sm">
                <thead class="bg-slate-50/80 text-[0.68rem] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Pengirim</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Subjek &amp; Pesan</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Tanggal</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($pesans as $pesan)
                        <tr class="transition-colors hover:bg-slate-50/70 {{ $pesan->status === 'baru' ? 'bg-[#FBF4E4]/40' : '' }}">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-[#0F2A44]">{{ $pesan->nama_pengirim }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $pesan->email }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="line-clamp-1 max-w-sm font-semibold text-slate-700">{{ $pesan->subjek }}</p>
                                <p class="mt-0.5 line-clamp-1 max-w-sm text-xs text-slate-500">{{ $pesan->pesan }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-500 tabular-nums whitespace-nowrap">{{ $pesan->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="px-4 py-3.5">
                                <x-badge :variant="$statusVariants[$pesan->status] ?? 'neutral'">{{ $statusLabels[$pesan->status] ?? ucfirst((string) $pesan->status) }}</x-badge>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.pesan.show', $pesan) }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-slate-50">
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                        Lihat
                                    </a>
                                    @if (auth()->user()?->isAdmin())
                                        <x-admin.delete-button
                                            :action="route('admin.pesan.destroy', $pesan)"
                                            label="Hapus"
                                            :confirm="'Hapus pesan dari ' . $pesan->nama_pengirim . '? Tindakan ini tidak dapat dibatalkan.'"
                                        />
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 ring-1 ring-slate-200/80">
                                    <x-icon name="inbox" class="h-5 w-5" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-slate-600">{{ $q !== '' || $status !== '' ? 'Tidak ada pesan yang cocok' : 'Kotak masuk kosong' }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $q !== '' || $status !== '' ? 'Coba ubah kata kunci, status, atau reset filter.' : 'Pesan dari formulir kontak publik akan tampil di sini.' }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $pesans->links('pagination.tailwind') }}
@endsection
