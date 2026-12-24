@props(['berita'])

@php
    $kategori = \App\Support\Format::kategoriBerita($berita->kategori ?? null);
    $excerpt = \Illuminate\Support\Str::limit(preg_replace('/\s+/u', ' ', strip_tags((string) $berita->konten)) ?? '', 120);
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#C89B3C]/50 hover:shadow-soft">
    <a href="{{ route('berita.show', $berita) }}" class="relative block aspect-[16/10] overflow-hidden bg-slate-100" aria-label="Baca {{ $berita->judul }}">
        <x-img :src="$berita->thumbnail_path" fallback="images/placeholder-news.svg" :alt="'Ilustrasi berita ' . $berita->judul" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
        <span class="absolute left-4 top-4">
            <x-badge :variant="$kategori['variant']">{{ $kategori['label'] }}</x-badge>
        </span>
    </a>

    <div class="flex flex-1 flex-col p-6">
        <time datetime="{{ $berita->published_at?->toDateString() }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500">
            <x-icon name="calendar" class="h-4 w-4 text-[#C89B3C]" />
            {{ \App\Support\Format::tanggal($berita->published_at) }}
        </time>

        <h3 class="mt-2.5 text-xl font-bold leading-snug text-[#0F2A44]">
            <a href="{{ route('berita.show', $berita) }}" class="transition-colors duration-200 hover:text-[#B4842A]">{{ $berita->judul }}</a>
        </h3>

        <p class="mt-2.5 text-sm leading-relaxed text-slate-600">{{ $excerpt }}</p>

        <div class="mt-auto pt-5">
            <a href="{{ route('berita.show', $berita) }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#0F2A44] transition-colors hover:text-[#C89B3C]">
                Baca Selengkapnya
                <x-icon name="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" />
            </a>
        </div>
    </div>
</article>
