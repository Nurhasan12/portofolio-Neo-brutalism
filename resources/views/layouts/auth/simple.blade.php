<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.head')
</head>

<body class="citrus-landing font-sans antialiased bg-[#F4F7FC] text-[#0F172A] dark:bg-[#070B18] dark:text-[#F8FAFC] min-h-screen overflow-x-hidden transition-colors duration-300 selection:bg-[#FFED03] selection:text-[#14193E]">
    {{-- Ambient Citrus Light-Leak Backdrop --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden z-0">
        <div class="absolute -top-32 right-[-6%] w-[560px] h-[520px] rounded-full opacity-55 dark:opacity-45 blur-[110px]"
            style="background: linear-gradient(145deg, #2B3378 0%, #0278C2 45%, #F0FEA6 82%, #FFED03 100%);"></div>
        <div class="absolute bottom-[-12%] left-[-8%] w-[480px] h-[480px] rounded-full opacity-40 dark:opacity-35 blur-[115px]"
            style="background: linear-gradient(135deg, #0278C2 0%, #F0FEA6 65%, #FFED03 100%);"></div>
    </div>

    <div class="relative z-10 min-h-svh flex flex-col justify-between p-4 sm:p-8">
        {{-- Top Utility Bar: Back to Portfolio + Theme Toggle --}}
        <div class="w-full max-w-5xl mx-auto flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" wire:navigate
                class="liquid-glass-pill inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold text-[#0F172A] dark:text-[#F8FAFC] hover:-translate-y-0.5 transition-all">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Portfolio</span>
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

        {{-- Centered Liquid Glass Auth Card --}}
        <div class="w-full max-w-[420px] mx-auto my-8 space-y-5">
            <a href="{{ route('home') }}" wire:navigate class="flex flex-col items-center gap-3 group">
                <div class="citrus-monogram-ring p-1 rounded-[20px] shadow-md transition-transform duration-200 group-hover:scale-105">
                    <div class="w-14 h-14 rounded-[16px] bg-[#10173A]/80 backdrop-blur-md border border-white/25 flex items-center justify-center">
                        <span class="font-[family-name:var(--font-display)] text-2xl font-extrabold text-white tracking-tight inline-flex items-baseline">
                            N<span class="w-1.5 h-1.5 rounded-full bg-[#FFED03] ml-0.5"></span>
                        </span>
                    </div>
                </div>
                <span class="px-3.5 py-1 rounded-full bg-[#F0FEA6] dark:bg-[#F0FEA6]/15 border border-white/80 dark:border-[#F0FEA6]/35 font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-[0.16em] text-[#14193E] dark:text-[#F0FEA6]">
                    Nurhasan · Admin Access
                </span>
            </a>

            <div class="liquid-glass-elevated rounded-[32px] p-7 sm:p-8">
                {{ $slot }}
            </div>
        </div>

        <p class="text-center text-xs text-[#64748B] dark:text-[#94A3B8]">
            © {{ date('Y') }} Nurhasan · Portfolio Workspace
        </p>
    </div>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>

</html>
