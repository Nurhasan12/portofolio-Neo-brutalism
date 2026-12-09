@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-wrap items-center justify-center gap-2 mt-6">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="liquid-glass-pill min-h-[40px] inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold text-[#94A3B8] dark:text-[#64748B] opacity-60 cursor-not-allowed select-none">
                Prev
            </span>
        @else
            <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" wire:loading.attr="disabled"
                class="liquid-glass-pill min-h-[40px] inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold text-[#0F172A] dark:text-[#F8FAFC] hover:-translate-y-0.5 transition-all cursor-pointer">
                Prev
            </button>
        @endif

        {{-- Page Numbers --}}
        <div class="flex items-center gap-1.5">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 py-1 text-xs font-semibold text-[#64748B] dark:text-[#94A3B8]">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="w-10 h-10 rounded-full bg-[#FFED03] text-[#14193E] inline-flex items-center justify-center text-xs font-bold shadow-sm select-none">
                                {{ $page }}
                            </span>
                        @else
                            <button type="button" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                                class="liquid-glass-pill w-10 h-10 rounded-full inline-flex items-center justify-center text-xs font-semibold text-[#0F172A] dark:text-[#F8FAFC] hover:-translate-y-0.5 transition-all cursor-pointer">
                                {{ $page }}
                            </button>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" wire:loading.attr="disabled"
                class="liquid-glass-pill min-h-[40px] inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold text-[#0F172A] dark:text-[#F8FAFC] hover:-translate-y-0.5 transition-all cursor-pointer">
                Next
            </button>
        @else
            <span class="liquid-glass-pill min-h-[40px] inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold text-[#94A3B8] dark:text-[#64748B] opacity-60 cursor-not-allowed select-none">
                Next
            </span>
        @endif
    </nav>
@endif
