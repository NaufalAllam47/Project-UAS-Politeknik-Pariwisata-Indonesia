@props(['prodi'])

@php
    $akreditasi = trim((string) ($prodi->akreditasi ?? ''));
    $badgeVariant = strtolower($akreditasi) === 'unggul' ? 'gold' : 'warning';
    $cover = $prodi->gambar_path ?? \App\Support\Media::prodiCover($prodi->slug);
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#C89B3C]/50 hover:shadow-soft">
    <a href="{{ route('prodi.show', $prodi) }}" class="relative block aspect-[4/3] overflow-hidden bg-slate-100" aria-label="Lihat detail program studi {{ $prodi->nama }}">
        <x-img :src="$cover" fallback="images/placeholder-prodi.svg" :alt="'Kegiatan praktik program studi ' . $prodi->nama" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
        <span class="absolute inset-0 bg-gradient-to-t from-[#0F2A44]/75 via-[#0F2A44]/10 to-transparent" aria-hidden="true"></span>
        <span class="absolute left-4 top-4 flex flex-wrap gap-2">
            <x-badge variant="navy">{{ $prodi->jenjang }}</x-badge>
            <x-badge :variant="$badgeVariant">{{ $akreditasi !== '' ? 'Akreditasi ' . $akreditasi : 'Terakreditasi' }}</x-badge>
        </span>
    </a>

    <div class="flex flex-1 flex-col p-6">
        <h3 class="text-xl font-bold leading-snug text-[#0F2A44] transition-colors duration-200 group-hover:text-[#B4842A]">
            <a href="{{ route('prodi.show', $prodi) }}">{{ $prodi->nama }}</a>
        </h3>

        <p class="mt-3 text-sm leading-relaxed text-slate-600">
            {{ \Illuminate\Support\Str::limit((string) $prodi->deskripsi, 135) }}
        </p>

        <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs font-medium text-slate-500">
            <span class="inline-flex items-center gap-1.5">
                <x-icon name="building" class="h-4 w-4 text-[#C89B3C]" />
                {{ (int) ($prodi->fasilitas_count ?? 0) }} fasilitas praktik
            </span>
            <span class="inline-flex items-center gap-1.5">
                <x-icon name="compass" class="h-4 w-4 text-[#C89B3C]" />
                {{ (int) ($prodi->tour_packages_count ?? 0) }} paket edukasi
            </span>
        </div>

        <div class="mt-auto pt-6">
            <a href="{{ route('prodi.show', $prodi) }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#0F2A44] transition-colors hover:text-[#C89B3C]">
                Lihat Detail
                <x-icon name="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" />
            </a>
        </div>
    </div>
</article>
