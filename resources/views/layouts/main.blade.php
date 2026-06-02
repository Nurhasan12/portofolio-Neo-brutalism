<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Nurhasan's portfolio</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Epilogue:wght@700;800;900&amp;family=Inter:wght@400;500;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        .site-loader {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: grid;
            place-items: center;
            background:
                radial-gradient(circle at 20% 20%, rgba(204, 255, 0, 0.22), transparent 40%),
                radial-gradient(circle at 80% 10%, rgba(0, 0, 0, 0.08), transparent 45%),
                #fcf9f8;
            transition: opacity 220ms ease, transform 220ms ease;
        }

        .site-loader.is-hidden {
            opacity: 0;
            transform: scale(1.02);
            pointer-events: none;
        }

        .site-loader__panel {
            text-align: center;
            border: 4px solid #000000;
            background: #ffffff;
            padding: 2rem 2.5rem;
            box-shadow: 10px 10px 0px 0px rgba(0, 0, 0, 1);
        }

        .site-loader__burst {
            width: 60px;
            height: 60px;
            margin: 0 auto 1rem;
            background: #ccff00;
            border: 3px solid #000000;
            clip-path: polygon(50% 0%, 62% 26%, 90% 10%, 74% 38%, 100% 50%, 74% 62%, 90% 90%, 62% 74%, 50% 100%, 38% 74%, 10% 90%, 26% 62%, 0% 50%, 26% 38%, 10% 10%, 38% 26%);
            animation: loaderPulse 900ms ease-in-out infinite;
        }

        .site-loader__spinner {
            width: 36px;
            height: 36px;
            margin: 0 auto 0.75rem;
            border: 4px solid #000000;
            border-top-color: transparent;
            border-radius: 9999px;
            animation: loaderSpin 650ms linear infinite;
        }

        .site-loader__text {
            font-family: 'Epilogue', sans-serif;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-size: 0.75rem;
        }

        @keyframes loaderSpin {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes loaderPulse {

            0%,
            100% {
                transform: scale(0.9);
                box-shadow: 0 0 0 rgba(0, 0, 0, 0.1);
            }

            50% {
                transform: scale(1.08);
                box-shadow: 0 0 18px rgba(204, 255, 0, 0.6);
            }
        }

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

    <div id="site-loader" class="site-loader" aria-live="polite" aria-busy="true">
        <div class="site-loader__panel">
            <div class="site-loader__burst"></div>
            <div class="site-loader__spinner"></div>
            <p class="site-loader__text">Loading the Chronicle...</p>
        </div>
    </div>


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

    <script>
        (() => {
            const loader = document.getElementById('site-loader');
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
