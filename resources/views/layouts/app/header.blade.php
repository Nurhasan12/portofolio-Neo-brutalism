@php
    $pageTitle = match (true) {
        request()->routeIs('admin.dashboard') => 'Dashboard',
        request()->routeIs('admin.projects') => 'Projects',
        request()->routeIs('admin.certificates') => 'Certificates',
        request()->routeIs('admin.experience') => 'Experience',
        request()->routeIs('admin.skills') => 'Skills',
        request()->routeIs('admin.messages') => 'Messages',
        default => 'Admin Workspace',
    };
@endphp

<header class="sticky top-4 z-30 px-4 sm:px-6 pt-4">
    <div class="liquid-glass-pill rounded-2xl px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0">
            <button type="button"
                class="md:hidden liquid-glass-pill w-9 h-9 rounded-full inline-flex items-center justify-center text-[#0F172A] dark:text-[#F8FAFC] shrink-0 cursor-pointer"
                data-sidebar-open aria-label="Open navigation menu">
                <span class="material-symbols-outlined text-[20px]">menu</span>
            </button>

            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-2 h-2 rounded-full bg-[#FFED03] shrink-0"></span>
                <h1 class="font-[family-name:var(--font-display)] text-base sm:text-lg font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC] truncate">
                    {{ $pageTitle }}
                </h1>
            </div>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                class="liquid-glass-pill hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold text-[#0F172A] dark:text-[#F8FAFC] hover:-translate-y-0.5 transition-all">
                <span>Live Site</span>
                <span class="material-symbols-outlined text-[14px]">arrow_outward</span>
            </a>

            <button type="button" data-theme-toggle
                class="liquid-glass-pill inline-flex items-center gap-1 p-1 rounded-full cursor-pointer transition-transform active:scale-95"
                aria-label="Toggle color theme">
                <span class="sr-only">Toggle color theme</span>
                <span class="theme-toggle-sun-active items-center gap-1">
                    <span class="w-7 h-7 rounded-full bg-[#FFED03] text-[#14193E] inline-flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-[16px]">light_mode</span>
                    </span>
                    <span class="w-7 h-7 rounded-full text-[#475569] inline-flex items-center justify-center">
                        <span class="material-symbols-outlined text-[16px]">dark_mode</span>
                    </span>
                </span>
                <span class="theme-toggle-moon-active items-center gap-1">
                    <span class="w-7 h-7 rounded-full text-[#94A3B8] inline-flex items-center justify-center">
                        <span class="material-symbols-outlined text-[16px]">light_mode</span>
                    </span>
                    <span class="w-7 h-7 rounded-full bg-[#0278C2] text-white inline-flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-[16px]">dark_mode</span>
                    </span>
                </span>
            </button>
        </div>
    </div>
</header>
