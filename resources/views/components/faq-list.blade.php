@props(['items' => []])

<div class="space-y-3">
    @forelse ($items as $item)
        <details class="group rounded-2xl border border-slate-200/80 bg-white transition-all duration-200 open:border-[#C89B3C]/50 open:shadow-card">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 text-left sm:px-6 sm:py-5 [&::-webkit-details-marker]:hidden">
                <span class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#FFEFD6] text-[10px] font-bold text-[#8A5A00]">
                        {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="text-sm font-semibold leading-relaxed text-[#0F2A44] sm:text-base">{{ $item['q'] ?? '' }}</span>
                </span>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-[#0F2A44] transition-transform duration-200 group-open:rotate-180 group-open:border-[#C89B3C]/40 group-open:bg-[#FFEFD6]">
                    <x-icon name="chevron-down" class="h-4 w-4" />
                </span>
            </summary>
            <div class="px-5 pb-5 sm:px-6 sm:pb-6 sm:pl-[3.75rem]">
                <p class="text-sm leading-relaxed text-slate-600">{{ $item['a'] ?? '' }}</p>
            </div>
        </details>
    @empty
        <x-empty-state title="Belum ada FAQ" description="Pertanyaan yang sering diajukan akan segera ditambahkan." icon="info" />
    @endforelse
</div>
