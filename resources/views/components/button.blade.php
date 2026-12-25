@props([
    'href' => null,
    'variant' => 'gold',
    'size' => 'md',
    'icon' => null,
    'iconRight' => null,
    'type' => 'button',
    'target' => null,
    'disabled' => false,
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-full font-semibold leading-none tracking-wide transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C89B3C] focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-60';

    $variants = [
        'gold' => 'bg-[#C89B3C] text-[#0F2A44] shadow-sm hover:bg-[#D4AF37] hover:shadow-md active:scale-[0.98]',
        'navy' => 'bg-[#0F2A44] text-white shadow-sm hover:bg-[#163A5C] hover:shadow-md active:scale-[0.98]',
        'outline' => 'border border-slate-300 bg-white text-[#0F2A44] hover:border-[#0F2A44] hover:bg-slate-50',
        'outline-light' => 'border border-white/40 bg-white/5 text-white backdrop-blur-sm hover:bg-white hover:text-[#0F2A44]',
        'ghost' => 'text-[#0F2A44] hover:bg-[#0F2A44]/5',
        'white' => 'bg-white text-[#0F2A44] shadow-sm hover:bg-[#FBF4E4]',
        'whatsapp' => 'bg-[#15803D] text-white shadow-sm hover:bg-[#166534] hover:shadow-md active:scale-[0.98]',
    ];

    $sizes = [
        'sm' => 'px-4 py-2.5 text-xs',
        'md' => 'px-5 py-3 text-sm',
        'lg' => 'px-7 py-3.5 text-sm sm:text-[0.95rem]',
    ];

    $classes = $base . ' ' . ($variants[$variant] ?? $variants['gold']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}"
        @if ($target === '_blank') target="_blank" rel="noopener noreferrer" @elseif ($target) target="{{ $target }}" @endif
        {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" class="h-4 w-4 shrink-0" />@endif
        <span>{{ $slot }}</span>
        @if ($iconRight)<x-icon :name="$iconRight" class="h-4 w-4 shrink-0" />@endif
    </a>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" class="h-4 w-4 shrink-0" />@endif
        <span>{{ $slot }}</span>
        @if ($iconRight)<x-icon :name="$iconRight" class="h-4 w-4 shrink-0" />@endif
    </button>
@endif
