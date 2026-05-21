<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>THE PORTFOLIO TIMES | NURHASAN</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Epilogue:wght@700;800;900&amp;family=Inter:wght@400;500;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        /* Styling state hover sebelum aktif */
        .nav-link:not(.active-nav):hover {
            background-color: var(--primary-container, #ccff00);
            /* sesuaikan kode warna primary kamu */
            border-color: #000000;
            color: #000000;
        }

        /* Styling khusus ketika menu ACTIVE */
        .active-nav {
            background-color: var(--primary-container, #ccff00);
            /* sesuaikan kode warna primary kamu */
            border-color: #000000 !important;
            color: #000000 !important;
            box-shadow: 4px 4px 0px 0px rgba(0, 0, 0, 1);
            transform: translate(-2px, -2px);
        }
    </style>

    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary-container": "#ccff00",
                        "surface-container-low": "#f6f3f2",
                        "outline-variant": "#c4c9ac",
                        "surface-tint": "#506600",
                        "surface-container-high": "#eae7e7",
                        "on-surface": "#1c1b1b",
                        "on-primary": "#ffffff",
                        "error-container": "#ffdad6",
                        "primary": "#506600",
                        "surface-dim": "#dcd9d9",
                        "on-secondary-fixed-variant": "#474747",
                        "inverse-primary": "#abd600",
                        "on-error-container": "#93000a",
                        "on-secondary-fixed": "#1b1b1b",
                        "tertiary-fixed-dim": "#c6c6c7",
                        "on-background": "#1c1b1b",
                        "tertiary-fixed": "#e2e2e2",
                        "inverse-surface": "#313030",
                        "secondary-container": "#e2e2e2",
                        "surface-bright": "#fcf9f8",
                        "on-surface-variant": "#444933",
                        "error": "#ba1a1a",
                        "on-secondary-container": "#646464",
                        "surface-variant": "#e5e2e1",
                        "on-error": "#ffffff",
                        "tertiary-container": "#ededed",
                        "secondary": "#5e5e5e",
                        "secondary-fixed-dim": "#c6c6c6",
                        "on-secondary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "surface-container": "#f0eded",
                        "surface-container-highest": "#e5e2e1",
                        "on-tertiary": "#ffffff",
                        "on-primary-fixed": "#161e00",
                        "inverse-on-surface": "#f3f0ef",
                        "background": "#fcf9f8",
                        "on-primary-fixed-variant": "#3c4d00",
                        "surface": "#fcf9f8",
                        "on-tertiary-fixed": "#1a1c1c",
                        "tertiary": "#5d5f5f",
                        "primary-fixed-dim": "#abd600",
                        "on-tertiary-fixed-variant": "#454747",
                        "on-primary-container": "#5b7300",
                        "outline": "#747a60",
                        "secondary-fixed": "#e2e2e2",
                        "on-tertiary-container": "#696b6b",
                        "primary-fixed": "#c3f400"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "fontFamily": {
                        "body-md": ["Inter"],
                        "headline-xl": ["Epilogue"],
                        "headline-lg": ["Epilogue"],
                        "label-bold": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-md": ["Epilogue"]
                    }
                }
            }
        }
    </script>
</head>

<body class="font-body-md text-on-surface overflow-x-hidden">


    @include('layouts.main.navbar')

    <main class="max-w-[1440px] mx-auto px-4 md:px-12 py-12">
        @isset($slot)
            {{ $slot }}
        @else
            @yield('content')
        @endisset
    </main>


    @include('layouts.main.footer')
    @livewireScripts
</body>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const navLinks = document.querySelectorAll(".nav-link");
        // Ambil ID target dari href masing-masing nav-link
        const sections = Array.from(navLinks).map(link => {
            const id = link.getAttribute("href");
            return document.querySelector(id);
        }).filter(section => section !== null);

        // Konfigurasi deteksi: Seksi dianggap aktif jika memenuhi 40% dari viewport
        const options = {
            root: null,
            rootMargin: "-20% 0px -40% 0px",
            threshold: 0
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const activeId = entry.target.getAttribute("id");

                    navLinks.forEach(link => {
                        if (link.getAttribute("href") === `#${activeId}`) {
                            // Tambahkan kelas active dan hapus border transparan
                            link.classList.add("active-nav");
                            link.classList.remove("border-transparent");
                        } else {
                            // Kembalikan ke state normal jika tidak aktif
                            link.classList.remove("active-nav");
                            link.classList.add("border-transparent");
                        }
                    });
                }
            });
        }, options);

        // Daftarkan semua seksi ke observer
        sections.forEach(section => observer.observe(section));
    });
</script>

</html>
