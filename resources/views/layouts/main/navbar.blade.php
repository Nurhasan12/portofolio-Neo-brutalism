{{-- Floating Optical Liquid Glass Navbar --}}
<header class="sticky top-3 sm:top-4 z-50 max-w-[1280px] mx-auto px-3 sm:px-6 lg:px-8">
    <div data-gsap-nav
        class="liquid-glass-pill rounded-2xl sm:rounded-3xl px-3.5 sm:px-6 py-2 sm:py-3 flex items-center justify-between gap-3 sm:gap-4">

        {{-- Brand Logo --}}
        <a href="#home" class="inline-flex items-center gap-1.5 group shrink-0">
            <span
                class="font-[family-name:var(--font-display)] text-lg sm:text-xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
                Nurhasan
            </span>
            {{-- <span class="w-2 h-2 rounded-full bg-[#FFED03] shadow-[0_0_10px_rgba(255,237,3,0.85)] translate-y-0.5 transition-transform duration-200 group-hover:scale-125"></span> --}}
        </a>

        {{-- Desktop Navigation --}}
        <nav aria-label="Primary Navigation" class="hidden lg:flex items-center gap-1">
            @foreach ([
        'Projects' => '#projects',
        'About' => '#about',
        'Skills' => '#skills',
        'Experience' => '#experience',
        'Credentials' => '#credentials',
        'Contact' => '#contact',
    ] as $label => $href)
                <a href="{{ $href }}"
                    class="nav-link citrus-nav-link px-3.5 py-1.5 rounded-full text-[13px] font-semibold border border-transparent {{ $loop->first ? 'active-nav' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        {{-- Right Actions: Theme Switcher + Hire Me + Mobile Trigger --}}
        <div class="flex items-center gap-2.5 shrink-0">
            {{-- Light / Dark Override Toggle --}}
            <button type="button" data-theme-toggle
                class="liquid-glass-pill inline-flex items-center gap-1 p-1 rounded-full cursor-pointer transition-transform active:scale-95"
                aria-label="Toggle color theme">
                <span class="sr-only">Toggle color theme</span>
                {{-- Light mode active state --}}
                <span class="theme-toggle-sun-active items-center gap-1">
                    <span
                        class="w-7 h-7 rounded-full bg-[#FFED03] text-[#14193E] inline-flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-[16px]">light_mode</span>
                    </span>
                    <span class="w-7 h-7 rounded-full text-[#475569] inline-flex items-center justify-center">
                        <span class="material-symbols-outlined text-[16px]">dark_mode</span>
                    </span>
                </span>
                {{-- Dark mode active state --}}
                <span class="theme-toggle-moon-active items-center gap-1">
                    <span class="w-7 h-7 rounded-full text-[#94A3B8] inline-flex items-center justify-center">
                        <span class="material-symbols-outlined text-[16px]">light_mode</span>
                    </span>
                    <span
                        class="w-7 h-7 rounded-full bg-[#0278C2] text-white inline-flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-[16px]">dark_mode</span>
                    </span>
                </span>
            </button>

            <a href="#contact"
                class="citrus-btn-primary hidden sm:inline-flex items-center justify-center px-4 sm:px-5 py-2 rounded-full text-xs sm:text-[13px] font-bold tracking-tight">
                Hire Me
            </a>

            {{-- Mobile Menu Toggle --}}
            <button id="mobile-menu-btn" type="button"
                class="lg:hidden liquid-glass-pill w-10 h-10 rounded-full inline-flex items-center justify-center text-[#0F172A] dark:text-[#F8FAFC] cursor-pointer active:scale-95 transition-transform"
                aria-label="Open navigation menu" aria-expanded="false" aria-controls="mobile-menu">
                <span class="material-symbols-outlined text-[20px]">menu</span>
            </button>
        </div>
    </div>
</header>

{{-- Mobile Liquid Glass Drawer --}}
<div id="mobile-menu" class="lg:hidden fixed inset-0 z-[60] pointer-events-none" aria-hidden="true">
    <div id="mobile-menu-backdrop"
        class="absolute inset-0 bg-[#070B18]/45 backdrop-blur-sm opacity-0 transition-opacity duration-300 pointer-events-none">
    </div>

    <div id="mobile-menu-panel"
        class="liquid-glass-elevated absolute top-3 right-3 bottom-3 w-[min(86vw,320px)] rounded-3xl translate-x-[110%] transition-transform duration-300 flex flex-col overflow-hidden">

        <div class="flex items-center justify-between px-6 py-4 border-b border-white/40 dark:border-white/10">
            <div class="inline-flex items-center gap-1.5">
                <span
                    class="font-[family-name:var(--font-display)] text-base font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
                    Navigation
                </span>
                <span class="w-1.5 h-1.5 rounded-full bg-[#FFED03]"></span>
            </div>
            <button id="mobile-menu-close" type="button"
                class="liquid-glass-pill w-8 h-8 rounded-full inline-flex items-center justify-center text-[#0F172A] dark:text-[#F8FAFC] cursor-pointer"
                aria-label="Close navigation menu">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>

        <nav aria-label="Mobile Navigation" class="flex flex-col p-4 gap-1.5 flex-1 overflow-y-auto">
            @foreach ([
        '01' => ['Projects', '#projects'],
        '02' => ['About', '#about'],
        '03' => ['Skills', '#skills'],
        '04' => ['Experience', '#experience'],
        '05' => ['Credentials', '#credentials'],
        '06' => ['Contact', '#contact'],
    ] as $num => [$label, $href])
                <a href="{{ $href }}"
                    class="mobile-nav-link min-h-[48px] flex items-center justify-between px-4 py-3 rounded-2xl text-sm font-semibold text-[#0F172A] dark:text-[#F8FAFC] hover:bg-[#F0FEA6]/70 dark:hover:bg-white/10 hover:text-[#14193E] dark:hover:text-[#F0FEA6] transition-colors">
                    <span>{{ $label }}</span>
                    <span
                        class="font-[family-name:var(--font-mono)] text-[11px] text-[#0278C2] dark:text-[#F0FEA6]">{{ $num }}</span>
                </a>
            @endforeach
        </nav>

        <div
            class="p-4 pb-[max(1rem,env(safe-area-inset-bottom))] border-t border-white/40 dark:border-white/10 space-y-3">
            <div class="grid grid-cols-3 gap-2">
                <a href="https://github.com/Nurhasan12" target="_blank" rel="noopener noreferrer"
                    class="liquid-glass-pill py-2.5 rounded-xl text-center text-[11px] font-semibold text-[#0F172A] dark:text-[#F8FAFC]">
                    GitHub
                </a>
                <a href="https://www.linkedin.com/in/nurhasans/" target="_blank" rel="noopener noreferrer"
                    class="liquid-glass-pill py-2.5 rounded-xl text-center text-[11px] font-semibold text-[#0F172A] dark:text-[#F8FAFC]">
                    LinkedIn
                </a>
                <a href="mailto:hello.nurhasansz@gmail.com"
                    class="liquid-glass-pill py-2.5 rounded-xl text-center text-[11px] font-semibold text-[#0F172A] dark:text-[#F8FAFC]">
                    Email
                </a>
            </div>
            <a href="#contact"
                class="mobile-nav-link citrus-btn-primary w-full inline-flex items-center justify-center gap-2 py-3.5 rounded-full text-sm font-bold">
                Hire Me
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>
    </div>
</div>
