@php
    $hasIdResume = !empty($resume?->resume_id_path);
    $hasEnResume = !empty($resume?->resume_en_path);
@endphp

<section id="home" class="pt-4 sm:pt-10 lg:pt-12 pb-2 sm:pb-4">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-10 xl:gap-12 items-center">

        {{-- Left Column: Editorial Headline & CTAs --}}
        <div class="lg:col-span-7 space-y-5 sm:space-y-7">

            {{-- Status & Role Row --}}
            <div wire:ignore class="flex flex-wrap items-center gap-2.5 sm:gap-3">
                {{-- <div data-gsap-hero-badge class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#F0FEA6]/90 dark:bg-[#F0FEA6]/15 border border-white/85 dark:border-[#F0FEA6]/35 shadow-sm backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-[#14193E] dark:bg-[#FFED03] animate-pulse"></span>
                    <span class="text-[11px] sm:text-xs font-semibold tracking-tight text-[#14193E] dark:text-[#F0FEA6]">
                        Available for Work · Semarang, ID
                    </span>
                </div> --}}

                <span data-gsap-hero-badge
                    class="font-[family-name:var(--font-mono)] text-[10px] sm:text-[11px] font-semibold uppercase tracking-[0.2em] text-[#0278C2] dark:text-[#F0FEA6]">
                    SOFTWARE & AI ENGINEER
                </span>
            </div>

            {{-- Editorial Display Headline --}}
            <div class="space-y-3.5 sm:space-y-4">
                <h1 data-gsap-words="hero" wire:ignore
                    class="font-[family-name:var(--font-display)] text-[34px] leading-[1.08] sm:text-5xl lg:text-[52px] xl:text-[60px] font-extrabold tracking-tight sm:leading-[1.06] text-[#0F172A] dark:text-[#F8FAFC] text-balance">
                    Building scalable digital <br class="hidden xl:inline" />products &amp; AI.
                </h1>
                <div data-gsap-hero-bar wire:ignore class="citrus-accent-bar h-1.5 w-36 sm:w-64 rounded-full"></div>
            </div>

            <p data-gsap-hero-copy wire:ignore
                class="text-[15px] sm:text-lg text-[#334155] dark:text-[#CBD5E1] leading-relaxed max-w-xl">
                Designing end-to-end web platforms, resilient backend systems, and applied AI solutions built for
                performance, clarity, and scale.
            </p>

            {{-- CTA Row: Full-width primary + balanced 2-col grid on mobile --}}
            <div wire:ignore
                class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2.5 sm:gap-3 pt-1">
                <a href="#projects" data-gsap-hero-cta
                    class="citrus-btn-primary w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 sm:py-3 rounded-full text-sm font-bold">
                    <span>Explore Work</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>

                <div class="grid grid-cols-2 sm:flex sm:flex-wrap gap-2.5 sm:gap-3 w-full sm:w-auto">
                    <a href="https://www.linkedin.com/in/nurhasans/" target="_blank" rel="noopener noreferrer"
                        data-gsap-hero-cta data-motion-pill
                        class="liquid-glass-pill inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-3 rounded-full text-xs sm:text-sm font-semibold text-[#0F172A] dark:text-[#F8FAFC] transition-[border-color,box-shadow,background-color] duration-200">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                        </svg>
                        <span>LinkedIn</span>
                    </a>

                    <a href="https://github.com/Nurhasan12" target="_blank" rel="noopener noreferrer" data-gsap-hero-cta
                        data-motion-pill
                        class="liquid-glass-pill inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-3 rounded-full text-xs sm:text-sm font-semibold text-[#0F172A] dark:text-[#F8FAFC] transition-[border-color,box-shadow,background-color] duration-200">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12" />
                        </svg>
                        <span>GitHub</span>
                    </a>

                    @if ($hasIdResume && $hasEnResume)
                        <a href="{{ asset('storage/' . $resume->resume_id_path) }}" download="Resume_Nurhasan_ID"
                            data-gsap-hero-cta data-motion-pill
                            class="liquid-glass-pill inline-flex items-center justify-center gap-1.5 px-4 py-3 rounded-full text-xs sm:text-sm font-semibold text-[#0F172A] dark:text-[#F8FAFC] transition-[border-color,box-shadow,background-color] duration-200">
                            <span class="material-symbols-outlined text-[16px]">download</span>
                            <span>Resume ID</span>
                        </a>
                        <a href="{{ asset('storage/' . $resume->resume_en_path) }}" download="Resume_Nurhasan_EN"
                            data-gsap-hero-cta data-motion-pill
                            class="liquid-glass-pill inline-flex items-center justify-center gap-1.5 px-4 py-3 rounded-full text-xs sm:text-sm font-semibold text-[#0F172A] dark:text-[#F8FAFC] transition-[border-color,box-shadow,background-color] duration-200">
                            <span class="material-symbols-outlined text-[16px]">download</span>
                            <span>Resume EN</span>
                        </a>
                    @elseif ($hasIdResume || $hasEnResume)
                        <a href="{{ asset('storage/' . ($resume->resume_id_path ?? $resume->resume_en_path)) }}"
                            download="Resume_Nurhasan_{{ $hasIdResume ? 'ID' : 'EN' }}" data-gsap-hero-cta
                            data-motion-pill
                            class="col-span-2 sm:col-span-1 liquid-glass-pill inline-flex items-center justify-center gap-1.5 px-5 py-3 rounded-full text-xs sm:text-sm font-semibold text-[#0F172A] dark:text-[#F8FAFC] transition-[border-color,box-shadow,background-color] duration-200">
                            <span class="material-symbols-outlined text-[16px]">download</span>
                            <span>Resume ({{ $hasIdResume ? 'ID' : 'EN' }})</span>
                        </a>
                    @else
                        <button type="button" disabled data-gsap-hero-cta
                            class="col-span-2 sm:col-span-1 liquid-glass-pill inline-flex items-center justify-center gap-1.5 px-5 py-3 rounded-full text-xs sm:text-sm font-semibold text-[#64748B] dark:text-[#94A3B8] opacity-55 cursor-not-allowed">
                            <span class="material-symbols-outlined text-[16px]">block</span>
                            <span>Resume N/A</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Column: Optical Liquid Glass Portrait Showcase --}}
        <div class="lg:col-span-5 flex justify-center lg:justify-end">
            <div wire:ignore data-gsap-hero-visual
                class="relative w-full max-w-[320px] sm:max-w-[360px] lg:max-w-[390px] xl:max-w-[420px] hero-portrait-stage">

                {{-- Layer 1: Ambient Citrus Light-Leak Aura --}}
                <div aria-hidden="true"
                    class="hero-portrait-aura pointer-events-none absolute -inset-4 sm:-inset-6 rounded-[40px] opacity-85 dark:opacity-75">
                </div>

                {{-- Layer 2: Architectural Offset Glass Backing Plate --}}
                <div aria-hidden="true"
                    class="hero-portrait-backing liquid-glass pointer-events-none absolute inset-0 translate-x-2.5 translate-y-2.5 sm:translate-x-3 sm:translate-y-3 rotate-[3deg] rounded-[30px] sm:rounded-[34px] opacity-80 dark:opacity-65 transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)]">
                </div>

                {{-- Layer 3: Main Optical Liquid Glass Portrait Card --}}
                <div data-hero-tilt
                    class="hero-portrait-card liquid-glass-elevated relative rounded-[30px] sm:rounded-[34px] p-2.5 sm:p-3 group">
                    <div
                        class="relative aspect-[4/5] rounded-[22px] sm:rounded-[26px] overflow-hidden ring-1 ring-inset ring-white/45 dark:ring-white/15 bg-[#14193E]">
                        <picture class="block w-full h-full">
                            <source srcset="{{ asset('images/nurhasan-hero.webp') }}?v=3" type="image/webp" />
                            <img src="{{ asset('images/nurhasan-hero.jpg') }}?v=3"
                                alt="Portrait of Nurhasan, Software and AI Engineer, wearing a dark zip hoodie and headphones while holding a laptop"
                                width="896" height="1200" fetchpriority="high" decoding="async"
                                class="w-full h-full object-cover object-[50%_15%] transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.035] motion-reduce:transition-none motion-reduce:group-hover:scale-100" />
                        </picture>

                        {{-- Pointer-tracking optical glass specular sheen --}}
                        <div aria-hidden="true" class="hero-portrait-sheen pointer-events-none absolute inset-0"></div>

                        {{-- Bottom gradient scrim for dock legibility --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-2/5 bg-gradient-to-t from-[#090F24]/85 via-[#090F24]/30 to-transparent">
                        </div>

                        {{-- Top-left compact status pill --}}
                        <div
                            class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#0A1026]/60 backdrop-blur-md border border-white/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#FFED03] animate-pulse"></span>
                            <span
                                class="font-[family-name:var(--font-mono)] text-[9px] font-semibold tracking-[0.16em] text-white uppercase">
                                AVAILABLE
                            </span>
                        </div>

                        {{-- Bottom Liquid Glass Identity Dock --}}
                        <div
                            class="liquid-glass-dock absolute inset-x-3 bottom-3 rounded-[18px] px-3.5 py-2.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p
                                    class="font-[family-name:var(--font-display)] text-sm font-extrabold tracking-tight text-white leading-tight truncate">
                                    Nurhasan
                                </p>
                                <p
                                    class="font-[family-name:var(--font-mono)] text-[10px] font-medium text-[#F0FEA6] tracking-wide truncate">
                                    Fullstack · Applied AI
                                </p>
                            </div>
                            <span aria-hidden="true"
                                class="w-9 h-9 rounded-xl bg-[#FFED03] text-[#14193E] inline-flex items-center justify-center font-[family-name:var(--font-mono)] text-xs font-extrabold shadow-[0_6px_16px_-4px_rgba(255,237,3,0.6)] shrink-0">
                                &lt;/&gt;
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Layer 4: Top-Right Floating Highlight Badge --}}
                <div data-gsap-hero-float
                    class="hero-float-badge liquid-glass-pill absolute -top-3 right-3 sm:-right-3 z-20 rounded-2xl px-3.5 py-2 flex items-center gap-2.5">
                    <span
                        class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#2B3378] to-[#0278C2] text-white inline-flex items-center justify-center shadow-sm shrink-0">
                        <span class="material-symbols-outlined text-[17px]">code</span>
                    </span>
                    <div class="leading-tight">
                        @if (($totalProjects ?? 0) > 0)
                            <p
                                class="font-[family-name:var(--font-display)] text-xs font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
                                {{ $totalProjects }}+ Shipped
                            </p>
                            <p
                                class="font-[family-name:var(--font-mono)] text-[9px] font-semibold uppercase tracking-[0.14em] text-[#0278C2] dark:text-[#F0FEA6]">
                                Software &amp; AI Engineer
                            </p>
                        @else
                            <p
                                class="font-[family-name:var(--font-display)] text-xs font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
                                Fullstack &amp; AI
                            </p>
                            <p
                                class="font-[family-name:var(--font-mono)] text-[9px] font-semibold uppercase tracking-[0.14em] text-[#0278C2] dark:text-[#F0FEA6]">
                                PRODUCTION READY
                            </p>
                        @endif
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>
