@props(['variant' => 'gold'])

@php
    $classes = match ($variant) {
        'navy' => 'bg-[#0F2A44] text-white',
        'gold' => 'bg-[#FFEFD6] text-[#6B4700] ring-1 ring-[#C89B3C]/25',
        'success' => 'bg-[#DCFCE7] text-[#14532D]',
        'warning' => 'bg-[#FEF3C7] text-[#78350F]',
        'danger' => 'bg-[#FFDAD6] text-[#8A1100]',
        'neutral' => 'bg-slate-100 text-slate-600',
        'outline' => 'border border-slate-200 bg-white text-slate-600',
        'glass' => 'bg-black/50 text-white backdrop-blur-sm',
        default => 'bg-[#FFEFD6] text-[#6B4700] ring-1 ring-[#C89B3C]/25',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1 text-[11px] font-bold uppercase leading-none tracking-wider ' . $classes]) }}>{{ $slot }}</span>
