@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
    <section class="relative flex min-h-[70vh] items-center overflow-hidden bg-[#0F2A44] py-20 text-white">
        <div class="pointer-events-none absolute inset-0 bg-navy-glow" aria-hidden="true"></div>
        <div class="pointer-events-none absolute inset-0 bg-grid-pattern opacity-50" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-24 top-10 h-80 w-80 rounded-full border border-[#D4AF37]/25" aria-hidden="true"></div>

        <div class="container-page relative text-center">
            <p class="font-display text-[7rem] font-bold leading-none tracking-tight text-[#C89B3C] sm:text-[10rem]">404</p>
            <h1 class="mt-2 text-balance font-display text-3xl font-bold leading-tight sm:text-4xl">Halaman Tidak Ditemukan</h1>
            <p class="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-white/70 sm:text-base">
                Maaf, halaman yang Anda cari tidak tersedia, telah dipindahkan, atau alamatnya tidak sesuai. Silakan kembali ke beranda atau jelajahi halaman berikut.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <x-button :href="route('home')" variant="gold" size="lg" icon="home">Kembali ke Beranda</x-button>
                <x-button :href="route('prodi.index')" variant="outline-light" size="lg">Program Studi</x-button>
                <x-button :href="route('berita.index')" variant="outline-light" size="lg">Berita &amp; Agenda</x-button>
            </div>
        </div>
    </section>
@endsection
