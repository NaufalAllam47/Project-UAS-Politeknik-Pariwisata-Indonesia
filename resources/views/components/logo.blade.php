@props(['compact' => false])

<a href="{{ route('home') }}" {{ $attributes->merge(['class' => 'group inline-flex items-center gap-3']) }} aria-label="Politeknik Pariwisata Indonesia — Beranda">
    <span class="relative flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-br from-[#E8C878] to-[#C89B3C] shadow-sm ring-1 ring-black/5">
        <svg viewBox="0 0 48 48" class="h-8 w-8" fill="none" aria-hidden="true">
            <path d="M24 5 39 13v13c0 8.2-6.2 13.9-15 16.5C15.2 39.9 9 34.2 9 26V13L24 5Z" fill="#0F2A44"/>
            <path d="M18 31V19l6-4 6 4v12h-4v-8h-4v8h-4Z" fill="#F5D48A"/>
            <path d="M16 34h16" stroke="#F5D48A" stroke-width="2.2" stroke-linecap="round"/>
        </svg>
    </span>
    <span class="flex flex-col leading-none">
        <span class="font-display text-[1.02rem] font-bold tracking-tight text-current sm:text-[1.12rem]">Politeknik Pariwisata</span>
        <span class="mt-1 text-[0.6rem] font-bold uppercase tracking-[0.24em] text-current opacity-70">Indonesia</span>
    </span>
</a>
