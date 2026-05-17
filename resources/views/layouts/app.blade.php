<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{ $title ?? 'Chronicle Admin | Management Hub' }}</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Epilogue:wght@400;700;800;900&family=Inter:wght@400;500;700&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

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
    </style>
</head>

<body class="bg-background text-on-surface font-body-md min-h-screen overflow-x-hidden">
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
            <div class="flex-1">
                {{ $slot }}
            </div>

        </main>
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

    @livewireScripts
</body>

</html>
