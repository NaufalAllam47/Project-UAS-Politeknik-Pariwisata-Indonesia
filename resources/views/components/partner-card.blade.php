@props(['mitra'])

@php
    $website = \App\Support\Media::externalUrl($mitra->website_url ?? null);
    $logo = trim((string) ($mitra->logo_path ?? ''));
    $initials = \App\Support\Media::initials($mitra->nama_perusahaan ?? 'Mitra');
@endphp

@if ($website)
    <a href="{{ $website }}" target="_blank" rel="noopener noreferrer"
        class="group flex h-full items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:border-[#C89B3C]/50 hover:shadow-card"
        aria-label="Kunjungi situs {{ $mitra->nama_perusahaan }}">
@else
    <div class="group flex h-full items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
@endif
    @if ($logo !== '')
        <span class="flex h-14 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-50 p-2 grayscale transition-all duration-300 group-hover:grayscale-0">
            <x-img :src="$mitra->logo_path" fallback="images/placeholder-logo.svg" :alt="'Logo ' . $mitra->nama_perusahaan" class="h-full w-full object-contain" />
        </span>
    @else
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#0F2A44] font-display text-base font-bold text-[#E8C878] shadow-sm transition-colors duration-300 group-hover:bg-[#C89B3C] group-hover:text-[#0F2A44]">
            {{ $initials }}
        </span>
    @endif

    <span class="min-w-0 flex-1">
        <span class="block truncate text-sm font-bold text-[#0F2A44]">{{ $mitra->nama_perusahaan }}</span>
        <span class="mt-0.5 block truncate text-xs text-slate-500">{{ $mitra->sektor ?: 'Mitra Industri' }}</span>
    </span>

    @if ($website)
        <x-icon name="arrow-up-right" class="h-4 w-4 shrink-0 text-slate-300 transition-colors group-hover:text-[#C89B3C]" />
    @endif
@if ($website)
    </a>
@else
    </div>
@endif
