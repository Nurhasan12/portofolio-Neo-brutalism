@guest
    <div class="mx-4 md:mx-6 mt-4 relative overflow-hidden border-4 border-on-background bg-primary-container shadow-[6px_6px_0px_0px_rgba(0,0,0,1)]"
        x-data="{ open: true }" x-show="open" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2">
        {{-- Halftone decoration --}}
        <div class="absolute inset-0 halftone opacity-10 pointer-events-none"></div>

        {{-- Diagonal stripe accent --}}
        <div class="absolute top-0 left-0 w-2 h-full bg-on-background"></div>

        <div
            class="relative z-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pl-6 pr-4 py-3">
            <div class="flex items-center gap-3">
                {{-- Icon --}}
                <div
                    class="w-9 h-9 bg-on-background text-surface flex items-center justify-center border-2 border-on-background shrink-0">
                    <span class="material-symbols-outlined text-lg"
                        style="font-variation-settings: 'wght' 700;">visibility</span>
                </div>
                <div>
                    <p class="text-[11px] font-black uppercase tracking-widest text-on-background leading-none mb-0.5">
                        👁 View Only Mode
                    </p>
                    <p class="text-xs text-on-primary-container font-bold leading-tight">
                        You are browsing as a guest. Read-only access is enabled for this page.
                    </p>
                </div>
            </div>

            <button @click="open = false" type="button"
                class="w-8 h-8 flex items-center justify-center border-2 border-on-background hover:bg-on-background hover:text-surface transition-colors"
                aria-label="Dismiss">
                <span class="material-symbols-outlined text-sm">close</span>
            </button>
        </div>
    </div>
@endguest
