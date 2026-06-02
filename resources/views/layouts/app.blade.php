<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{ $title ?? 'Chronicle Admin' }}</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Epilogue:wght@400;700;800;900&family=Inter:wght@400;500;700&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        .portfolio-swal-popup {
            position: relative !important;
            overflow: hidden !important;
            border: 4px solid #000000 !important;
            border-radius: 0 !important;
            box-shadow: 18px 18px 0px 0px rgba(0, 0, 0, 1) !important;
            background:
                radial-gradient(circle at top right, rgba(204, 255, 0, 0.2), transparent 34%),
                linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(240, 237, 237, 0.96)) !important;
            padding: 1.5rem 1.5rem 1.35rem !important;
        }

        .portfolio-swal-popup::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(28, 27, 27, 0.02) 1px, transparent 1px), linear-gradient(90deg, rgba(28, 27, 27, 0.02) 1px, transparent 1px);
            background-size: 18px 18px;
            pointer-events: none;
            opacity: 0.65;
        }

        .portfolio-swal-title {
            font-family: 'Epilogue', sans-serif !important;
            font-weight: 900 !important;
            text-transform: uppercase !important;
            letter-spacing: -0.04em !important;
            color: #1c1b1b !important;
        }

        .portfolio-swal-html {
            font-family: 'Inter', sans-serif !important;
            color: #444933 !important;
            text-transform: uppercase !important;
            font-weight: 700 !important;
            letter-spacing: 0.08em !important;
            font-size: 0.8rem !important;
            line-height: 1.6 !important;
            margin-top: 0.75rem !important;
        }

        .portfolio-swal-confirm {
            border: 3px solid #000000 !important;
            border-radius: 0 !important;
            background: #ccff00 !important;
            color: #000000 !important;
            font-family: 'Inter', sans-serif !important;
            font-weight: 900 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.12em !important;
            box-shadow: 6px 6px 0px 0px rgba(0, 0, 0, 1) !important;
        }

        .portfolio-swal-icon {
            border: 3px solid #000000 !important;
            border-radius: 18px !important;
            box-shadow: 4px 4px 0px 0px rgba(0, 0, 0, 1) !important;
            background: linear-gradient(135deg, #ccff00, #f6f3f2) !important;
            margin: 0.5rem auto 0 !important;
        }

        .portfolio-swal-symbol {
            font-size: 2.35rem !important;
            line-height: 1 !important;
            color: #1c1b1b !important;
            font-variation-settings: 'FILL' 1;
        }

        .portfolio-swal-actions {
            gap: 0.75rem !important;
            margin-top: 1rem !important;
        }

        .portfolio-swal-close {
            color: #1c1b1b !important;
            font-size: 1.25rem !important;
        }
    </style>

    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-tertiary-fixed-variant": "#454747",
                        "on-tertiary-container": "#696b6b",
                        "primary-fixed-dim": "#abd600",
                        "primary-container": "#ccff00",
                        "secondary-container": "#e2e2e2",
                        "on-secondary-container": "#646464",
                        "on-secondary": "#ffffff",
                        "primary-fixed": "#c3f400",
                        "on-secondary-fixed-variant": "#474747",
                        "outline": "#747a60",
                        "surface-container-high": "#eae7e7",
                        "on-tertiary": "#ffffff",
                        "tertiary-fixed": "#e2e2e2",
                        "on-primary-fixed-variant": "#3c4d00",
                        "on-error-container": "#93000a",
                        "surface-variant": "#e5e2e1",
                        "surface-tint": "#506600",
                        "on-primary": "#ffffff",
                        "on-error": "#ffffff",
                        "inverse-primary": "#abd600",
                        "on-surface-variant": "#444933",
                        "on-secondary-fixed": "#1b1b1b",
                        "on-background": "#1c1b1b",
                        "on-primary-fixed": "#161e00",
                        "surface-dim": "#dcd9d9",
                        "error": "#ba1a1a",
                        "surface-container": "#f0eded",
                        "on-surface": "#1c1b1b",
                        "secondary-fixed-dim": "#c6c6c6",
                        "outline-variant": "#c4c9ac",
                        "tertiary-container": "#ededed",
                        "secondary": "#5e5e5e",
                        "error-container": "#ffdad6",
                        "secondary-fixed": "#e2e2e2",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f6f3f2",
                        "surface-container-highest": "#e5e2e1",
                        "inverse-surface": "#313030",
                        "tertiary": "#5d5f5f",
                        "on-primary-container": "#5b7300",
                        "surface-bright": "#fcf9f8",
                        "primary": "#506600",
                        "surface": "#fcf9f8",
                        "background": "#fcf9f8",
                        "inverse-on-surface": "#f3f0ef",
                        "tertiary-fixed-dim": "#c6c6c7",
                        "on-tertiary-fixed": "#1a1c1c"
                    },
                    borderRadius: {
                        "DEFAULT": "0px",
                        "lg": "0px",
                        "xl": "0px",
                        "full": "9999px"
                    },
                    spacing: {
                        "stack-lg": "48px",
                        "unit": "4px",
                        "margin-page": "64px",
                        "gutter": "32px",
                        "stack-md": "24px",
                        "stack-sm": "12px"
                    },
                    fontFamily: {
                        "headline-xl": ["Epilogue"],
                        "body-md": ["Inter"],
                        "label-bold": ["Inter"],
                        "headline-lg": ["Epilogue"],
                        "headline-md": ["Epilogue"],
                        "body-lg": ["Inter"]
                    },
                    fontSize: {
                        "headline-xl": ["80px", {
                            "lineHeight": "1.0",
                            "letterSpacing": "-0.04em",
                            "fontWeight": "900"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "1.5",
                            "fontWeight": "400"
                        }],
                        "label-bold": ["14px", {
                            "lineHeight": "1.0",
                            "fontWeight": "700"
                        }],
                        "headline-lg": ["48px", {
                            "lineHeight": "1.1",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "800"
                        }],
                        "headline-md": ["32px", {
                            "lineHeight": "1.2",
                            "fontWeight": "700"
                        }],
                        "body-lg": ["20px", {
                            "lineHeight": "1.6",
                            "fontWeight": "500"
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        .halftone-bg {
            background-color: #fcf9f8;
            background-image: radial-gradient(#1c1b1b 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: 0.05;
        }

        .comic-page-shell {
            animation: modernPageIn 560ms cubic-bezier(0.2, 0.85, 0.2, 1) both;
            transform-origin: top center;
            will-change: transform, opacity, filter;
        }

        .comic-page-shell.is-exiting {
            animation: modernPageOut 220ms ease both;
        }

        .comic-page-shell.is-entering {
            animation: modernPageIn 560ms cubic-bezier(0.2, 0.85, 0.2, 1) both;
        }

        .comic-page-shell[data-direction="down"].is-entering {
            animation: modernPageInDown 560ms cubic-bezier(0.2, 0.85, 0.2, 1) both;
        }

        .comic-page-shell[data-direction="up"].is-entering {
            animation: modernPageInUp 560ms cubic-bezier(0.2, 0.85, 0.2, 1) both;
        }

        .comic-page-shell[data-direction="down"].is-exiting {
            animation: modernPageOutUp 220ms ease both;
        }

        .comic-page-shell[data-direction="up"].is-exiting {
            animation: modernPageOutDown 220ms ease both;
        }

        .comic-route-transition {
            pointer-events: none;
            opacity: 0;
            transform: scale(1.03);
            backdrop-filter: blur(14px) saturate(140%);
            transition: opacity 180ms ease, transform 180ms ease;
        }

        .comic-route-transition.is-active {
            opacity: 1;
            transform: scale(1);
        }

        .comic-route-transition__backdrop {
            background:
                radial-gradient(circle at 20% 20%, rgba(171, 214, 0, 0.28), transparent 26%),
                radial-gradient(circle at 80% 22%, rgba(80, 102, 0, 0.18), transparent 22%),
                linear-gradient(135deg, rgba(252, 249, 248, 0.94), rgba(234, 231, 231, 0.82));
        }

        .comic-route-transition__grid {
            background-image:
                linear-gradient(rgba(28, 27, 27, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(28, 27, 27, 0.04) 1px, transparent 1px);
            background-size: 32px 32px;
            mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.85), transparent 80%);
        }

        .comic-route-transition__orb {
            filter: blur(20px);
            opacity: 0.9;
            animation: orbFloat 1.8s ease-in-out infinite alternate;
        }

        .comic-route-transition__orb--alt {
            animation-delay: 180ms;
            animation-duration: 2.2s;
        }

        .comic-route-transition__loader {
            transform-origin: left center;
            transform: scaleX(0.2);
            animation: loaderSweep 1.4s ease-in-out infinite;
        }

        .comic-route-transition__card {
            box-shadow: 0 18px 60px rgba(28, 27, 27, 0.16);
            backdrop-filter: blur(18px) saturate(160%);
        }

        .comic-route-transition__pulse {
            animation: pulseRing 1.2s ease-in-out infinite;
        }

        .comic-route-transition__title {
            letter-spacing: 0.24em;
        }

        .comic-route-transition__sub {
            letter-spacing: 0.12em;
        }

        @keyframes modernPageIn {
            from {
                opacity: 0;
                transform: translateY(18px) scale(0.97);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes modernPageInDown {
            from {
                opacity: 0;
                transform: translateY(34px) scale(0.965);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes modernPageInUp {
            from {
                opacity: 0;
                transform: translateY(-34px) scale(0.965);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes modernPageOut {
            from {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

            to {
                opacity: 0;
                transform: translateY(-12px) scale(0.985);
            }
        }

        @keyframes modernPageOutUp {
            from {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

            to {
                opacity: 0;
                transform: translateY(-28px) scale(0.98);
            }
        }

        @keyframes modernPageOutDown {
            from {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

            to {
                opacity: 0;
                transform: translateY(28px) scale(0.98);
            }
        }

        @keyframes loaderSweep {
            0% {
                transform: scaleX(0.18);
                opacity: 0.5;
            }

            50% {
                transform: scaleX(1);
                opacity: 1;
            }

            100% {
                transform: scaleX(0.18);
                opacity: 0.5;
            }
        }

        @keyframes orbFloat {
            from {
                transform: translateY(0) scale(1);
            }

            to {
                transform: translateY(-12px) scale(1.04);
            }
        }

        @keyframes pulseRing {
            0% {
                transform: scale(0.96);
                opacity: 0.22;
            }

            70% {
                transform: scale(1.03);
                opacity: 0.08;
            }

            100% {
                transform: scale(1.06);
                opacity: 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .comic-page-shell,
            .comic-page-shell.is-exiting,
            .comic-page-shell.is-entering,
            .comic-route-transition,
            .comic-route-transition.is-active,
            .comic-route-transition__backdrop,
            .comic-route-transition__grid,
            .comic-route-transition__orb,
            .comic-route-transition__loader,
            .comic-route-transition__pulse {
                animation: none !important;
                transition: none !important;
            }
        }

        .comic-shadow {
            box-shadow: 8px 8px 0px 0px #1c1b1b;
        }

        .comic-shadow-sm {
            box-shadow: 4px 4px 0px 0px #1c1b1b;
        }

        /* Logika transisi dan interaksi tombol disatukan di CSS murni */
        .btn-interact {
            transition: all 0.1s ease;
        }

        .btn-interact:hover {
            transform: translate(-2px, -2px);
            box-shadow: 10px 10px 0px 0px #1c1b1b;
        }

        /* Menggantikan fungsi logika JavaScript active-push sebelumnya */
        .btn-interact:active {
            transform: translate(6px, 6px) !important;
            box-shadow: 2px 2px 0px 0px #1c1b1b !important;
        }

        .admin-loader {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: grid;
            place-items: center;
            background:
                radial-gradient(circle at 20% 20%, rgba(204, 255, 0, 0.18), transparent 38%),
                radial-gradient(circle at 80% 15%, rgba(0, 0, 0, 0.08), transparent 42%),
                #fcf9f8;
            transition: opacity 220ms ease, transform 220ms ease;
        }

        .admin-loader.is-hidden {
            opacity: 0;
            transform: scale(1.02);
            pointer-events: none;
        }

        .admin-loader__panel {
            text-align: center;
            border: 4px solid #000000;
            background: #ffffff;
            padding: 2rem 2.5rem;
            box-shadow: 10px 10px 0px 0px rgba(0, 0, 0, 1);
        }

        .admin-loader__spinner {
            width: 40px;
            height: 40px;
            margin: 0 auto 0.75rem;
            border: 4px solid #000000;
            border-top-color: transparent;
            border-radius: 9999px;
            animation: adminLoaderSpin 650ms linear infinite;
        }

        .admin-loader__text {
            font-family: 'Epilogue', sans-serif;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            font-size: 0.7rem;
        }

        @keyframes adminLoaderSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .admin-action-loader {
            position: fixed;
            inset: 0;
            z-index: 99990;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(252, 249, 248, 0.82);
            backdrop-filter: blur(6px);
        }

        .admin-action-loader__panel {
            border: 4px solid #000000;
            background: #ffffff;
            padding: 1.25rem 1.5rem;
            box-shadow: 8px 8px 0px 0px rgba(0, 0, 0, 1);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .admin-action-loader__dot {
            width: 10px;
            height: 10px;
            border-radius: 9999px;
            background: #000000;
            animation: adminPulse 900ms ease-in-out infinite;
        }

        .admin-action-loader__dot:nth-child(2) {
            animation-delay: 150ms;
        }

        .admin-action-loader__dot:nth-child(3) {
            animation-delay: 300ms;
        }

        @keyframes adminPulse {

            0%,
            100% {
                transform: translateY(0);
                opacity: 0.5;
            }

            50% {
                transform: translateY(-6px);
                opacity: 1;
            }
        }
    </style>
</head>

<body class="bg-background text-on-surface font-body-md min-h-screen overflow-x-hidden"
    data-admin-route="{{ request()->route()?->getName() }}">
    <div id="admin-loader" class="admin-loader" aria-live="polite" aria-busy="true">
        <div class="admin-loader__panel">
            <div class="admin-loader__spinner"></div>
            <p class="admin-loader__text">Loading Admin...</p>
        </div>
    </div>

    <div class="admin-action-loader" wire:loading.delay.flex>
        <div class="admin-action-loader__panel">
            <div class="flex items-center gap-2">
                <span class="admin-action-loader__dot"></span>
                <span class="admin-action-loader__dot"></span>
                <span class="admin-action-loader__dot"></span>
            </div>
            <span class="text-xs font-black uppercase tracking-[0.2em]">Processing</span>
        </div>
    </div>

    <!-- Halftone Texture Layer -->
    <div class="fixed inset-0 halftone-bg pointer-events-none z-0"></div>

    <div class="relative min-h-screen flex w-full">

        <!-- SIDEBAR -->
        <x-layouts::app.sidebar />

        <!-- Main Content Area -->
        <main class="flex-1 flex flex-col relative z-10 min-h-screen min-w-0">

            <!-- HEADER -->
            <x-layouts::app.header />

            <!-- KONTEN HALAMAN -->
            <div data-page-shell class="flex-1 comic-page-shell">
                {{ $slot }}
            </div>

        </main>
    </div>

    <div data-route-transition class="comic-route-transition fixed inset-0 z-[60]" data-direction="down">
        <div class="comic-route-transition__backdrop absolute inset-0"></div>
        <div class="comic-route-transition__grid absolute inset-0 opacity-70"></div>
        <div
            class="comic-route-transition__orb absolute left-[12%] top-[18%] h-44 w-44 rounded-full bg-primary-container/60">
        </div>
        <div
            class="comic-route-transition__orb comic-route-transition__orb--alt absolute right-[8%] bottom-[16%] h-56 w-56 rounded-full bg-primary/40">
        </div>
        <div class="absolute inset-x-0 top-0 h-1 bg-on-background/10">
            <div class="comic-route-transition__loader h-full w-full bg-primary"></div>
        </div>
        <div class="absolute inset-0 flex items-center justify-center px-6" data-route-transition-body>
            <div
                class="comic-route-transition__card relative w-full max-w-md rounded-[28px] border border-white/60 bg-white/55 px-6 py-8 text-center text-on-surface shadow-[0_20px_70px_rgba(28,27,27,0.14)]">
                <div
                    class="comic-route-transition__pulse absolute inset-[-14px] rounded-[34px] border border-primary/20">
                </div>
                <div
                    class="mb-4 inline-flex items-center gap-2 rounded-full border border-on-background/10 bg-white/60 px-4 py-2 text-[10px] font-bold uppercase tracking-[0.35em] text-on-surface-variant">
                    Switching page
                </div>
                <div
                    class="comic-route-transition__title text-2xl md:text-3xl font-black uppercase tracking-[0.28em] leading-none">
                    Loading
                </div>
                <div
                    class="comic-route-transition__sub mt-3 text-[11px] md:text-xs font-semibold uppercase text-on-surface-variant">
                    Please wait while the next screen is being prepared
                </div>
            </div>
        </div>
    </div>

    <div data-sidebar-overlay
        class="fixed inset-0 z-40 bg-black/50 opacity-0 pointer-events-none transition-opacity duration-200 md:hidden">
    </div>

    <script>
        (() => {
            const sidebar = document.querySelector('[data-sidebar]');
            const overlay = document.querySelector('[data-sidebar-overlay]');
            const openButtons = document.querySelectorAll('[data-sidebar-open]');
            const closeButtons = document.querySelectorAll('[data-sidebar-close]');

            if (!sidebar || !overlay) return;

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
        })();
    </script>

    <script>
        (() => {
            const loader = document.getElementById('admin-loader');
            if (!loader) return;
            let hidden = false;

            const hideLoader = () => {
                if (hidden) return;
                hidden = true;
                loader.classList.add('is-hidden');
                window.setTimeout(() => loader.remove(), 350);
            };

            if (document.readyState === 'complete') {
                hideLoader();
                return;
            }

            window.addEventListener('load', hideLoader, {
                once: true
            });
            document.addEventListener('DOMContentLoaded', () => {
                window.setTimeout(hideLoader, 500);
            }, {
                once: true
            });
            window.setTimeout(hideLoader, 3000);
        })();
    </script>

    @livewireScripts
</body>

</html>
