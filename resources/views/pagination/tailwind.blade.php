@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="mt-10 flex flex-col items-center justify-between gap-4 sm:flex-row">
        <p class="text-xs text-slate-500 sm:text-sm">
            Menampilkan
            <span class="font-semibold text-[#0F2A44]">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-[#0F2A44]">{{ $paginator->lastItem() }}</span>
            dari <span class="font-semibold text-[#0F2A44]">{{ $paginator->total() }}</span> hasil
        </p>

        <ul class="flex flex-wrap items-center justify-center gap-1.5">
            {{-- Tombol sebelumnya --}}
            <li>
                @if ($paginator->onFirstPage())
                    <span class="inline-flex h-9 items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3.5 text-xs font-semibold text-slate-300" aria-disabled="true" aria-label="Halaman sebelumnya">
                        <x-icon name="chevron-left" class="h-4 w-4" />
                        <span class="hidden sm:inline">Sebelumnya</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex h-9 items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-slate-50" aria-label="Halaman sebelumnya">
                        <x-icon name="chevron-left" class="h-4 w-4" />
                        <span class="hidden sm:inline">Sebelumnya</span>
                    </a>
                @endif
            </li>

            {{-- Nomor halaman --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li>
                        <span class="inline-flex h-9 w-9 items-center justify-center text-xs font-semibold text-slate-400" aria-hidden="true">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#0F2A44] text-xs font-bold text-white shadow-sm">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-slate-50" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            {{-- Tombol berikutnya --}}
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex h-9 items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-slate-50" aria-label="Halaman berikutnya">
                        <span class="hidden sm:inline">Berikutnya</span>
                        <x-icon name="chevron-right" class="h-4 w-4" />
                    </a>
                @else
                    <span class="inline-flex h-9 items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3.5 text-xs font-semibold text-slate-300" aria-disabled="true" aria-label="Halaman berikutnya">
                        <span class="hidden sm:inline">Berikutnya</span>
                        <x-icon name="chevron-right" class="h-4 w-4" />
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
