<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="color-scheme" content="light dark" />
    <script>
        (() => {
            let stored = null;
            try {
                stored = localStorage.getItem('color-scheme');
            } catch (_) {}

            const meta = document.querySelector('meta[name="color-scheme"]');
            if (meta) {
                meta.content = stored === 'light' || stored === 'dark' ? stored : 'light dark';
            }

            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const isDark = stored === 'dark' || (stored !== 'light' && prefersDark);
            document.documentElement.classList.toggle('dark', isDark);
        })();
    </script>

    <title>{{ $title ?? 'Admin Workspace — Nurhasan' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="citrus-landing font-sans antialiased bg-[#F4F7FC] text-[#0F172A] dark:bg-[#070B18] dark:text-[#F8FAFC] min-h-screen overflow-x-hidden transition-colors duration-300 selection:bg-[#FFED03] selection:text-[#14193E]"
    data-admin-route="{{ request()->route()?->getName() }}">

    {{-- Ambient Citrus Light-Leak Backdrop --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden z-0">
        <div class="absolute -top-36 right-[-8%] w-[620px] h-[520px] rounded-full opacity-45 dark:opacity-35 blur-[120px]"
            style="background: linear-gradient(145deg, #2B3378 0%, #0278C2 45%, #F0FEA6 82%, #FFED03 100%);"></div>
        <div class="absolute bottom-[-18%] left-[12%] w-[500px] h-[460px] rounded-full opacity-30 dark:opacity-25 blur-[130px]"
            style="background: linear-gradient(135deg, #0278C2 0%, #F0FEA6 68%, #FFED03 100%);"></div>
    </div>

    {{-- Sleek Livewire Action Indicator --}}
    <div class="fixed bottom-5 right-5 z-[70] hidden items-center" wire:loading.delay.flex>
        <div class="liquid-glass-pill px-4 py-2.5 rounded-full flex items-center gap-2.5">
            <span class="w-2 h-2 rounded-full bg-[#FFED03] animate-ping"></span>
            <span class="font-[family-name:var(--font-mono)] text-[11px] font-semibold uppercase tracking-wider text-[#0F172A] dark:text-[#F8FAFC]">
                Processing...
            </span>
        </div>
    </div>

    <div class="relative z-10 min-h-screen flex w-full">
        <x-layouts::app.sidebar />

        <main class="flex-1 flex flex-col min-h-screen min-w-0">
            <x-layouts::app.header />

            <div data-page-shell class="flex-1">
                {{ $slot }}
            </div>
        </main>
    </div>

    <div data-sidebar-overlay
        class="fixed inset-0 z-40 bg-[#070B18]/45 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-200 md:hidden">
    </div>

    <script>
        (() => {
            const initSidebar = () => {
                const sidebar = document.querySelector('[data-sidebar]');
                const overlay = document.querySelector('[data-sidebar-overlay]');
                const openButtons = document.querySelectorAll('[data-sidebar-open]');
                const closeButtons = document.querySelectorAll('[data-sidebar-close]');

                if (!sidebar || !overlay || sidebar.dataset.bound === '1') return;
                sidebar.dataset.bound = '1';

                const openSidebar = () => {
                    sidebar.classList.remove('-translate-x-full');
                    sidebar.classList.add('translate-x-0');
                    overlay.classList.remove('opacity-0', 'pointer-events-none');
                    overlay.classList.add('opacity-100', 'pointer-events-auto');
                };

                const closeSidebar = () => {
                    sidebar.classList.add('-translate-x-full');
                    sidebar.classList.remove('translate-x-0');
                    overlay.classList.add('opacity-0', 'pointer-events-none');
                    overlay.classList.remove('opacity-100', 'pointer-events-auto');
                };

                openButtons.forEach((button) => button.addEventListener('click', openSidebar));
                closeButtons.forEach((button) => button.addEventListener('click', closeSidebar));
                overlay.addEventListener('click', closeSidebar);

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') closeSidebar();
                });
            };

            initSidebar();
            document.addEventListener('livewire:navigated', initSidebar);
        })();
    </script>

    @livewireScripts
</body>

</html>
