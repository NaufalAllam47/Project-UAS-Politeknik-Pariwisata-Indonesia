@props([
    'title' => 'Siap Memulai Perjalanan Karier Global?',
    'description' => 'Bergabunglah bersama ribuan mahasiswa vokasi pariwisata yang telah berkarier di hotel, maskapai, agen perjalanan, dan industri kreatif di seluruh dunia.',
    'primaryLabel' => 'Daftar PMB Sekarang',
    'primaryHref' => null,
    'secondaryLabel' => 'Hubungi Kami',
    'secondaryHref' => null,
])

@php
    $primaryHref = $primaryHref ?? route('pmb');
    $secondaryHref = $secondaryHref ?? route('kontak.index');
@endphp

<section class="pb-16 md:pb-20 lg:pb-24" aria-label="Ajakan mendaftar">
    <div class="container-page">
        <div class="relative overflow-hidden rounded-[2rem] bg-[#0F2A44] px-6 py-12 text-white shadow-soft sm:px-10 lg:px-16 lg:py-16">
            <div class="pointer-events-none absolute inset-0 bg-navy-glow" aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-0 bg-grid-pattern opacity-50" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full border border-[#D4AF37]/25" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-24 right-24 h-56 w-56 rounded-full bg-[#C89B3C]/15 blur-3xl" aria-hidden="true"></div>

            <div class="relative flex flex-col items-start gap-8 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <p class="inline-flex items-center gap-2 rounded-full border border-[#D4AF37]/30 bg-[#D4AF37]/10 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-[0.2em] text-[#E8C878]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#D4AF37]" aria-hidden="true"></span>
                        Penerimaan Mahasiswa Baru 2027/2028
                    </p>
                    <h2 class="mt-4 text-balance text-3xl font-bold leading-tight tracking-tight sm:text-4xl">{{ $title }}</h2>
                    <p class="mt-4 text-sm leading-relaxed text-white/70 sm:text-base">{{ $description }}</p>
                </div>

                <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row lg:flex-col xl:flex-row">
                    <x-button :href="$primaryHref" variant="gold" size="lg" icon-right="arrow-right">{{ $primaryLabel }}</x-button>
                    <x-button :href="$secondaryHref" variant="outline-light" size="lg">{{ $secondaryLabel }}</x-button>
                </div>
            </div>
        </div>
    </div>
</section>
