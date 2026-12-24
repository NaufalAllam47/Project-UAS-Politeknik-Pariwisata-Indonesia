@props([
    'title' => 'Belum ada data',
    'description' => null,
    'icon' => 'info',
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white/70 px-6 py-14 text-center']) }}>
    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#FFEFD6] text-[#8A5A00]">
        <x-icon :name="$icon" class="h-7 w-7" />
    </span>
    <h3 class="mt-4 text-lg font-bold text-[#0F2A44]">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1.5 max-w-md text-sm leading-relaxed text-slate-500">{{ $description }}</p>
    @endif
    {{ $slot }}
</div>
