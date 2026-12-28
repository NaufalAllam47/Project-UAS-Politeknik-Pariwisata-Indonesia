@props(['transparent' => false])

@php
    $navLinks = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => 'home'],
        ['label' => 'Profil', 'route' => 'profil', 'active' => 'profil'],
        ['label' => 'Program Studi', 'route' => 'prodi.index', 'active' => 'prodi.*'],
        ['label' => 'Wisata Edukasi', 'route' => 'wisata-edukasi.index', 'active' => 'wisata-edukasi.*'],
        ['label' => 'Galeri', 'route' => 'galeri.index', 'active' => 'galeri.*'],
        ['label' => 'Berita & Agenda', 'route' => 'berita.index', 'active' => 'berita.*'],
        ['label' => 'Karier', 'route' => 'karier.index', 'active' => 'karier.*'],
        ['label' => 'Kontak', 'route' => 'kontak.index', 'active' => 'kontak.*'],
    ];
@endphp

<header
    x-data="{ transparent: @js((bool) $transparent), scrolled: false, open: false }"
    @scroll.window="scrolled = window.scrollY > 28"
    :class="(transparent && ! scrolled && ! open)
        ? 'border-transparent bg-transparent text-white'
        : 'border-slate-200/80 bg-white/95 text-[#0F2A44] shadow-[0_8px_30px_-18px_rgba(15,42,68,0.35)] backdrop-blur-md'"
    class="sticky top-0 z-50 border-b transition-colors duration-300"
>
    <div class="container-page flex h-20 items-center justify-between gap-4 lg:h-24">
        <x-logo class="shrink-0" />

        <nav class="hidden items-center gap-0.5 xl:flex" aria-label="Navigasi utama">
            @foreach ($navLinks as $link)
                @php $active = request()->routeIs($link['active']); @endphp
                <a href="{{ route($link['route']) }}"
                    @if ($active) aria-current="page" @endif
                    class="relative rounded-full px-3 py-2 text-[13px] font-semibold transition-colors duration-200 {{ $active ? 'text-[#C89B3C] after:absolute after:inset-x-3 after:-bottom-0.5 after:h-0.5 after:rounded-full after:bg-[#C89B3C]' : 'hover:text-[#C89B3C]' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-2 lg:flex xl:hidden">
            <x-button :href="route('pmb')" variant="gold" size="sm" icon="graduation-cap" class="px-5">Daftar PMB</x-button>
        </div>

        <div class="hidden shrink-0 xl:block">
            <x-button :href="route('pmb')" variant="gold" size="sm" icon="graduation-cap" class="px-5">Daftar PMB</x-button>
        </div>

        <div class="flex items-center gap-2 xl:hidden">
            <div class="hidden sm:block lg:hidden">
                <x-button :href="route('pmb')" variant="gold" size="sm" icon="graduation-cap" class="px-4">Daftar PMB</x-button>
            </div>

            <button type="button"
                @click="open = ! open"
                :aria-expanded="open.toString()"
                aria-controls="menu-mobile"
                :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                :class="(transparent && ! scrolled && ! open) ? 'border-white/30 bg-white/10 text-white hover:bg-white/20' : 'border-slate-200 bg-white text-[#0F2A44] hover:bg-slate-100'"
                class="inline-flex h-11 w-11 items-center justify-center rounded-full border transition-colors duration-200">
                <x-icon name="menu" class="h-5 w-5" x-show="! open" />
                <x-icon name="x" class="h-5 w-5" x-show="open" x-cloak />
            </button>
        </div>
    </div>

    <div id="menu-mobile" x-show="open" x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="border-t border-slate-200/80 bg-white text-[#0F2A44] shadow-xl xl:hidden">
        <nav class="container-page max-h-[calc(100vh-5rem)] overflow-y-auto py-4" aria-label="Navigasi seluler">
            <ul class="grid gap-1">
                @foreach ($navLinks as $link)
                    @php $active = request()->routeIs($link['active']); @endphp
                    <li>
                        <a href="{{ route($link['route']) }}" @click="open = false"
                            @if ($active) aria-current="page" @endif
                            class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold transition-colors {{ $active ? 'bg-[#FFEFD6] text-[#8A5A00]' : 'text-[#0F2A44] hover:bg-slate-50' }}">
                            <span>{{ $link['label'] }}</span>
                            <x-icon name="chevron-right" class="h-4 w-4 opacity-40" />
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="mt-4 grid gap-2 border-t border-slate-100 pt-4 sm:grid-cols-2">
                <x-button :href="route('pmb')" variant="gold" size="md" icon="graduation-cap" class="w-full">Daftar PMB Sekarang</x-button>
                <x-button :href="route('kontak.index')" variant="outline" size="md" icon="mail" class="w-full">Hubungi Kami</x-button>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                <a href="mailto:{{ $siteSettings['email_resmi'] ?? 'humas@poltekpar.ac.id' }}" class="hover:text-[#0F2A44]">{{ $siteSettings['email_resmi'] ?? 'humas@poltekpar.ac.id' }}</a>
                <span aria-hidden="true">&middot;</span>
                <span>{{ $siteSettings['jam_layanan'] ?? 'Senin – Jumat, 08.00 – 16.00 WITA' }}</span>
            </div>
        </nav>
    </div>
</header>
