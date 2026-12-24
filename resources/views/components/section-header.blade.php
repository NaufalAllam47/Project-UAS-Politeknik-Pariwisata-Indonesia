@props([
    'eyebrow' => null,
    'title' => null,
    'description' => null,
    'align' => 'left',
    'theme' => 'light',
])

@php
    $centered = $align === 'center';
@endphp

<div {{ $attributes->merge(['class' => $centered ? 'mx-auto max-w-3xl text-center' : 'max-w-3xl']) }}>
    @if ($eyebrow)
        <p class="inline-flex items-center gap-2.5 text-[11px] font-bold uppercase tracking-[0.22em] text-[#C89B3C]">
            @unless ($centered)<span class="h-px w-7 bg-[#C89B3C]" aria-hidden="true"></span>@endunless
            <span>{{ $eyebrow }}</span>
            @if ($centered)<span class="h-px w-7 bg-[#C89B3C]" aria-hidden="true"></span>@endif
        </p>
    @endif

    @if ($title)
        <h2 class="mt-4 text-balance text-3xl font-bold leading-[1.15] tracking-tight sm:text-4xl lg:text-[2.6rem] {{ $theme === 'dark' ? 'text-white' : 'text-[#0F2A44]' }}">
            {{ $title }}
        </h2>
    @endif

    @if ($description)
        <p class="mt-4 text-base leading-relaxed {{ $theme === 'dark' ? 'text-white/70' : 'text-slate-600' }}">
            {{ $description }}
        </p>
    @endif

    {{ $slot }}
</div>
