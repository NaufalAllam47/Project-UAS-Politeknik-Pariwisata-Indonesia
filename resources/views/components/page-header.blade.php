@props([
    'title',
    'eyebrow' => null,
    'description' => null,
    'breadcrumbs' => [],
])

<section class="relative overflow-hidden bg-[#0F2A44] text-white">
    <div class="absolute inset-0 bg-navy-glow" aria-hidden="true"></div>
    <div class="absolute inset-0 bg-grid-pattern opacity-60" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full border border-[#D4AF37]/25" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-10 top-10 h-48 w-48 rounded-full border border-[#D4AF37]/20" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-32 left-1/3 h-64 w-64 rounded-full bg-[#C89B3C]/10 blur-3xl" aria-hidden="true"></div>

    <div class="container-page relative py-12 sm:py-16 lg:py-20">
        @if (count($breadcrumbs))
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1.5 text-xs font-medium text-white/55 sm:text-sm">
                    @foreach ($breadcrumbs as $crumb)
                        <li class="flex items-center gap-2">
                            @if (! empty($crumb['url']) && ! $loop->last)
                                <a href="{{ $crumb['url'] }}" class="transition-colors hover:text-[#E8C878]">{{ $crumb['label'] }}</a>
                            @else
                                <span @if ($loop->last) aria-current="page" @endif class="{{ $loop->last ? 'text-white/90' : '' }}">{{ $crumb['label'] }}</span>
                            @endif
                            @unless ($loop->last)
                                <x-icon name="chevron-right" class="h-3.5 w-3.5 text-white/30" />
                            @endunless
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif

        <div class="mt-6 max-w-3xl lg:mt-8">
            @if ($eyebrow)
                <p class="inline-flex items-center gap-2 rounded-full border border-[#D4AF37]/30 bg-[#D4AF37]/10 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-[0.2em] text-[#E8C878]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#D4AF37]" aria-hidden="true"></span>
                    {{ $eyebrow }}
                </p>
            @endif

            <h1 class="mt-4 text-balance text-3xl font-bold leading-[1.1] tracking-tight sm:text-4xl lg:text-[3.1rem]">{{ $title }}</h1>

            @if ($description)
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-white/70 sm:text-base lg:mt-5">{{ $description }}</p>
            @endif

            @if ($slot->isNotEmpty())
                <div class="mt-7 flex flex-wrap items-center gap-3">{{ $slot }}</div>
            @endif
        </div>
    </div>
</section>
