@props([
    'title',
    'description' => null,
    'back' => null,
    'backLabel' => 'Kembali',
])

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div class="min-w-0">
        @if ($back)
            <a href="{{ $back }}" class="mb-2 inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition-colors hover:text-[#0F2A44]">
                <x-icon name="chevron-left" class="h-3.5 w-3.5" />
                {{ $backLabel }}
            </a>
        @endif
        <h1 class="text-2xl font-bold tracking-tight text-[#0F2A44] sm:text-[1.75rem]">{{ $title }}</h1>
        @if ($description)
            <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-slate-500">{{ $description }}</p>
        @endif
    </div>

    @if (! $slot->isEmpty())
        <div class="flex shrink-0 flex-wrap items-center gap-2">
            {{ $slot }}
        </div>
    @endif
</div>
