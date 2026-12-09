<footer class="relative z-10 max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 pb-[max(2.5rem,env(safe-area-inset-bottom))]">
    <div class="border-t border-[#0F172A]/10 dark:border-white/10 pt-8 flex flex-col md:flex-row items-center justify-between gap-6">

        {{-- Brand Identity --}}
        <div class="flex items-center gap-2.5">
            <a href="#home" class="inline-flex items-center gap-1.5">
                <span class="font-[family-name:var(--font-display)] text-lg font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
                    Nurhasan
                </span>
                <span class="w-1.5 h-1.5 rounded-full bg-[#FFED03] translate-y-0.5"></span>
            </a>
            <span class="text-xs font-medium text-[#64748B] dark:text-[#94A3B8]">/ Software Engineer</span>
        </div>

        {{-- Navigation Links --}}
        <nav aria-label="Footer Navigation" class="flex flex-wrap justify-center gap-x-5 gap-y-1 text-xs font-medium text-[#334155] dark:text-[#CBD5E1]">
            @foreach ([
                'Home' => '#home',
                'Projects' => '#projects',
                'About' => '#about',
                'Experience' => '#experience',
                'Contact' => '#contact',
            ] as $label => $href)
                <a href="{{ $href }}" class="py-1.5 px-1 hover:text-[#0278C2] dark:hover:text-[#F0FEA6] transition-colors">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        {{-- Status Pill & Copyright --}}
        <div class="flex items-center gap-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#F0FEA6] dark:bg-[#F0FEA6]/15 border border-white/80 dark:border-[#F0FEA6]/30 text-[11px] font-bold text-[#14193E] dark:text-[#F0FEA6]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#14193E] dark:bg-[#FFED03] animate-pulse"></span>
                Open to Work
            </div>
            <p class="text-xs text-[#64748B] dark:text-[#94A3B8]">
                © {{ date('Y') }} Nurhasan
            </p>
        </div>

    </div>
</footer>
