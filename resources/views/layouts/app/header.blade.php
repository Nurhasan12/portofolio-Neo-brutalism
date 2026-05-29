<!-- Top Navigation -->
<header
    class="flex justify-between items-center gap-3 px-4 md:px-gutter py-3 md:py-stack-sm w-full sticky top-0 z-50 bg-surface border-b-4 border-on-background shadow-[0px_8px_0px_0px_rgba(0,0,0,1)]">
    <div class="flex items-center gap-3 md:gap-stack-md min-w-0 flex-1">
        <button type="button"
            class="md:hidden w-11 h-11 flex items-center justify-center border-2 border-on-background bg-primary-container text-on-primary-container comic-shadow-sm btn-interact shrink-0"
            data-sidebar-open aria-label="Open navigation menu">
            <span class="material-symbols-outlined">menu</span>
        </button>
        <span
            class="font-headline-lg text-lg md:text-headline-lg font-black text-on-surface italic uppercase leading-none truncate">
            The Comic Chronicle
        </span>
        {{-- <div class="relative hidden xl:block">
            <span
                class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
            <input
                class="pl-10 pr-4 py-2 bg-white border-2 border-on-background font-bold text-sm focus:ring-0 focus:border-primary w-64 uppercase"
                placeholder="SEARCH DATABASE..." type="text" />
        </div> --}}
    </div>
    <div class="hidden md:flex items-center gap-4">
        {{-- <button
            class="px-6 py-2 bg-primary-container text-on-primary-container border-4 border-on-background font-black uppercase tracking-widest comic-shadow-sm btn-interact">
            New Entry
        </button> --}}
        <div class="flex gap-2">
            {{-- <button
                class="w-10 h-10 flex items-center justify-center border-2 border-on-background hover:bg-secondary-container transition-colors">
                <span class="material-symbols-outlined">notifications</span>
            </button> --}}
            {{-- <button
                class="w-10 h-10 flex items-center justify-center border-2 border-on-background hover:bg-secondary-container transition-colors">
                <span class="material-symbols-outlined">account_circle</span>
            </button> --}}
        </div>
    </div>
</header>
