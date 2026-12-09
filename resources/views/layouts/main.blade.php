<!DOCTYPE html>
<html lang="en">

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
    <title>Nurhasan — Software Engineer</title>
    <meta name="description" content="Nurhasan — Software Engineer building scalable digital products, backend architectures, and applied AI systems." />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="citrus-landing font-sans antialiased bg-[#F4F7FC] text-[#0F172A] dark:bg-[#070B18] dark:text-[#F8FAFC] overflow-x-clip transition-colors duration-300 selection:bg-[#FFED03] selection:text-[#14193E]">

    {{-- Ambient Citrus Light-Leak Backdrop --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden z-0">
        <div class="absolute -top-24 sm:-top-36 right-[-14%] sm:right-[-8%] w-[340px] h-[300px] sm:w-[640px] sm:h-[560px] rounded-full opacity-55 dark:opacity-45 blur-[80px] sm:blur-[110px]"
            style="background: linear-gradient(145deg, #2B3378 0%, #0278C2 45%, #F0FEA6 82%, #FFED03 100%);"></div>
        <div class="absolute top-20 sm:top-24 right-[-6%] sm:right-[4%] w-[260px] h-[250px] sm:w-[420px] sm:h-[400px] rounded-full opacity-60 dark:opacity-25 blur-[75px] sm:blur-[100px]"
            style="background: linear-gradient(135deg, #F0FEA6 0%, #FFED03 100%);"></div>
        <div class="absolute top-12 -left-24 sm:-left-32 w-[260px] h-[260px] sm:w-[420px] sm:h-[420px] rounded-full opacity-15 dark:opacity-40 blur-[80px] sm:blur-[110px]"
            style="background: #0278C2;"></div>

        <div class="absolute top-[42%] -left-24 sm:-left-32 w-[300px] h-[300px] sm:w-[520px] sm:h-[520px] rounded-full opacity-30 dark:opacity-35 blur-[85px] sm:blur-[125px]"
            style="background: linear-gradient(145deg, #2B3378 0%, #0278C2 65%, #F0FEA6 100%);"></div>
        <div class="absolute top-[54%] right-[-14%] sm:right-[-10%] w-[300px] h-[280px] sm:w-[520px] sm:h-[480px] rounded-full opacity-45 dark:opacity-20 blur-[85px] sm:blur-[120px]"
            style="background: linear-gradient(145deg, #0278C2 0%, #F0FEA6 55%, #FFED03 100%);"></div>
    </div>

    @include('layouts.main.navbar')

    <main class="relative z-10 max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 pt-4 sm:pt-6 pb-14 sm:pb-16">
        @isset($slot)
            {{ $slot }}
        @else
            @yield('content')
        @endisset
    </main>

    @include('layouts.main.footer')
    @livewireScripts

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            @if (session('portfolio_swal'))
                window.dispatchEvent(new CustomEvent('portfolio-swal', {
                    detail: @json(session('portfolio_swal'))
                }));
            @endif

            @if (session('contact_success') && !session('portfolio_swal'))
                window.dispatchEvent(new CustomEvent('portfolio-swal', {
                    detail: {
                        title: 'Message Sent',
                        text: @json(session('contact_success')),
                        icon: 'success'
                    }
                }));
            @endif
        });
    </script>
</body>

</html>
