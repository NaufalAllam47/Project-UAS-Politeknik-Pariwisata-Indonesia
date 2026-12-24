@props(['tourPackage'])

@php
    $fasilitas = is_array($tourPackage->fasilitas_termasuk)
        ? array_values(array_filter($tourPackage->fasilitas_termasuk, static fn ($item) => is_scalar($item) && trim((string) $item) !== ''))
        : [];
    $waLink = \App\Support\WhatsApp::packageLink($tourPackage);
    $program = $tourPackage->programStudi ?? null;
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#C89B3C]/50 hover:shadow-soft">
    <a href="{{ route('wisata-edukasi.show', $tourPackage) }}" class="relative block aspect-[16/10] overflow-hidden bg-slate-100" aria-label="Lihat detail paket {{ $tourPackage->nama_paket }}">
        <x-img :src="$tourPackage->thumbnail_path" fallback="images/placeholder-package.svg" :alt="'Kegiatan paket wisata edukasi ' . $tourPackage->nama_paket" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
        <span class="absolute inset-0 bg-gradient-to-t from-[#0F2A44]/75 via-[#0F2A44]/5 to-transparent" aria-hidden="true"></span>
        @if ($tourPackage->durasi)
            <span class="absolute left-4 top-4">
                <x-badge variant="gold" class="gap-1.5">
                    <x-icon name="clock" class="h-3.5 w-3.5" />
                    {{ $tourPackage->durasi }}
                </x-badge>
            </span>
        @endif
        @if ($program)
            <span class="absolute bottom-3 left-4 inline-flex items-center gap-1.5 text-xs font-semibold text-white/90">
                <x-icon name="graduation-cap" class="h-3.5 w-3.5 text-[#E8C878]" />
                {{ $program->nama }}
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-6">
        <h3 class="text-xl font-bold leading-snug text-[#0F2A44]">
            <a href="{{ route('wisata-edukasi.show', $tourPackage) }}" class="transition-colors duration-200 hover:text-[#B4842A]">{{ $tourPackage->nama_paket }}</a>
        </h3>

        <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
            {{ \Illuminate\Support\Str::limit((string) $tourPackage->deskripsi, 115) }}
        </p>

        <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-slate-500">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1.5 font-medium">
                <x-icon name="users" class="h-3.5 w-3.5 text-[#C89B3C]" />
                {{ $tourPackage->kapasitas_min ?: '-' }}–{{ $tourPackage->kapasitas_max ?: '-' }} peserta
            </span>
        </div>

        @if (count($fasilitas))
            <ul class="mt-4 space-y-2 text-sm text-slate-600">
                @foreach (array_slice($fasilitas, 0, 3) as $item)
                    <li class="flex items-start gap-2">
                        <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-[#C89B3C]" />
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
                @if (count($fasilitas) > 3)
                    <li class="pl-6 text-xs font-semibold text-slate-500">+{{ count($fasilitas) - 3 }} fasilitas lainnya</li>
                @endif
            </ul>
        @endif

        <div class="mt-auto space-y-4 border-t border-slate-100 pt-5">
            <div class="flex items-end justify-between gap-3">
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Mulai dari</span>
                    <span class="mt-0.5 block font-mono text-xl font-semibold tabular-nums text-[#0F2A44]">{{ \App\Support\Format::rupiah($tourPackage->harga) }}</span>
                </div>
                <span class="pb-1 text-xs text-slate-400">/ peserta</span>
            </div>

            <div class="grid grid-cols-2 gap-2">
                <x-button :href="route('wisata-edukasi.show', $tourPackage)" variant="outline" size="sm" class="w-full">Detail Paket</x-button>
                <x-button :href="$waLink" target="_blank" variant="gold" size="sm" icon="whatsapp" class="w-full">Pesan via WA</x-button>
            </div>
        </div>
    </div>
</article>
