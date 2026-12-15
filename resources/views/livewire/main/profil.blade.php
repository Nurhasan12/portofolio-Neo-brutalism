@php
    $hasIdResume = !empty($resume?->resume_id_path);
    $hasEnResume = !empty($resume?->resume_en_path);
    $folderProjects = $heroProjects ?? collect();
    $folderCount = $folderProjects->count();
    $firstFolderProject = $folderProjects->first();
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
                class="relative w-full max-w-[320px] sm:max-w-[360px] lg:max-w-[390px] xl:max-w-[420px] hero-portrait-stage {{ $folderCount > 0 ? 'mb-[56px] sm:mb-[64px]' : '' }}">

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

                        {{-- Bottom gradient scrim for floating folder contrast --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-[#090F24]/75 via-[#090F24]/25 to-transparent">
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

                        @if ($folderCount === 0)
                            {{-- Fallback Liquid Glass Identity Dock when no projects exist --}}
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
                        @endif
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

                {{-- Layer 5: Compact Sculpted 3D Opening Citrus Folder (Half-In / Half-Out) --}}
                @if ($folderCount > 0)
                    <div data-project-folder
                        data-folder-open="false"
                        data-count="{{ $folderCount }}"
                        class="hero-folder-widget absolute left-1/2 -translate-x-1/2 -bottom-[42px] sm:-bottom-[48px] z-30">

                        <svg aria-hidden="true" width="0" height="0" class="absolute pointer-events-none">
                            <defs>
                                <clipPath id="hero-folder-front-clip" clipPathUnits="objectBoundingBox">
                                    <path d="M 0.0598 0.18 L 0.5 0.18 C 0.538 0.18, 0.5598 0.14, 0.5815 0.09 C 0.6033 0.04, 0.6304 0.02, 0.6685 0.02 L 0.9402 0.02 Q 0.9891 0.02, 0.9837 0.12 L 0.9511 0.89 Q 0.9457 0.98, 0.8967 0.98 L 0.1033 0.98 Q 0.0543 0.98, 0.0489 0.89 L 0.0163 0.28 Q 0.0109 0.18, 0.0598 0.18 Z" />
                                </clipPath>
                            </defs>
                        </svg>

                        <div data-folder-stage
                            role="region"
                            aria-roledescription="carousel"
                            aria-label="Featured portfolio folder"
                            tabindex="0"
                            class="project-folder-stage hero-folder-stage">

                            {{-- Authentic macOS / iOS S-Curve Back Folder Silhouette --}}
                            <div aria-hidden="true" class="hero-folder-back">
                                <svg class="hero-folder-mac-svg" viewBox="0 0 184 126" preserveAspectRatio="none">
                                    <defs>
                                        <linearGradient id="hero-folder-mac-back-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" stop-color="#38BDF8" />
                                            <stop offset="38%" stop-color="#0278C2" />
                                            <stop offset="76%" stop-color="#2B3378" />
                                            <stop offset="100%" stop-color="#14193E" />
                                        </linearGradient>
                                    </defs>
                                    <path d="M 20 6 H 66 C 73 6 77 11 82 17 C 86 21 90 22 96 22 H 164 C 171 22 175 26 175 33 V 112 C 175 119 170 124 163 124 H 21 C 14 124 10 119 10 112 V 16 C 10 10 14 6 20 6 Z"
                                        fill="url(#hero-folder-mac-back-grad)"
                                        stroke="rgba(255,255,255,0.48)"
                                        stroke-width="1.6"
                                        vector-effect="non-scaling-stroke" />
                                </svg>
                            </div>

                            {{-- Fanned Project Cards Deck --}}
                            <div class="project-folder-deck hero-folder-deck">
                                @foreach ($folderProjects as $project)
                                    @php
                                        $projectNumber = sprintf('%02d', $loop->iteration);
                                        $hasAsset = ! empty($project->asset);

                                        if ($folderCount <= 1) {
                                            $initialOffset = 0;
                                        } elseif ($folderCount === 2) {
                                            $initialOffset = $loop->index;
                                        } else {
                                            $half = intdiv($folderCount, 2);
                                            $raw = $loop->index;
                                            if ($raw > $half) {
                                                $raw -= $folderCount;
                                            }
                                            $initialOffset = abs($raw) <= 2 ? $raw : 'hidden';
                                        }
                                    @endphp

                                    <article data-folder-card
                                        data-card-index="{{ $loop->index }}"
                                        data-card-offset="{{ $initialOffset }}"
                                        data-project-title="{{ $project->title }}"
                                        data-project-sector="{{ $project->sector ?? 'Project' }}"
                                        data-project-modal="hero-project-modal-{{ $project->id }}"
                                        class="project-folder-card hero-folder-card group">

                                        <div class="hero-folder-card-header">
                                            <span class="font-[family-name:var(--font-display)] text-[8px] sm:text-[9px] font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC] truncate">
                                                {{ $project->title }}
                                            </span>
                                            <span class="text-[7px] sm:text-[8px] font-semibold text-[#0278C2] dark:text-[#F0FEA6] font-[family-name:var(--font-mono)] shrink-0">
                                                #{{ $projectNumber }}
                                            </span>
                                        </div>

                                        <div class="hero-folder-card-body">
                                            @if ($hasAsset)
                                                <img src="{{ asset('storage/' . $project->asset) }}"
                                                    alt="{{ $project->title }}"
                                                    decoding="async"
                                                    draggable="false"
                                                    class="w-full h-full object-cover object-top select-none" />
                                            @else
                                                <div class="w-full h-full citrus-gradient-stage p-1.5 flex flex-col justify-between">
                                                    <div class="w-full h-full rounded-md bg-white/85 dark:bg-[#0B122E]/85 backdrop-blur-sm border border-white/75 dark:border-white/15 p-1.5 flex flex-col justify-between">
                                                        <span class="w-fit px-1.5 py-0.5 rounded-full bg-[#FFED03] text-[#14193E] text-[6.5px] font-bold uppercase tracking-wider truncate max-w-full">
                                                            {{ $project->sector ?? 'PROJECT' }}
                                                        </span>
                                                        <div class="space-y-1">
                                                            <div class="h-1 w-3/4 rounded-full bg-[#0278C2]/80"></div>
                                                            <div class="h-1 w-1/2 rounded-full bg-[#94A3B8]/60"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            <button type="button"
                                                data-open-project-modal="hero-project-modal-{{ $project->id }}"
                                                aria-label="View details for {{ $project->title }}"
                                                class="hero-folder-card-pill">
                                                <span>Details</span>
                                                <span class="material-symbols-outlined text-[10px]">open_in_new</span>
                                            </button>
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            {{-- Front 3D Tilting Liquid Glass Pocket with Left Cekungan & Raised Right Shoulder --}}
                            <button type="button"
                                data-folder-toggle
                                aria-expanded="false"
                                aria-label="Toggle portfolio folder"
                                class="hero-folder-front cursor-pointer">
                                <span class="hero-folder-front-surface"
                                    style="clip-path: url(#hero-folder-front-clip);">
                                    <svg aria-hidden="true" class="hero-folder-front-rim" viewBox="0 0 184 100" preserveAspectRatio="none">
                                        <defs>
                                            <linearGradient id="hero-folder-front-rim-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                                                <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.92" />
                                                <stop offset="50%" stop-color="#F0FEA6" stop-opacity="0.72" />
                                                <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.82" />
                                            </linearGradient>
                                            <linearGradient id="hero-folder-front-sheen-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                                                <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.26" />
                                                <stop offset="45%" stop-color="#FFFFFF" stop-opacity="0.06" />
                                                <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0" />
                                            </linearGradient>
                                        </defs>
                                        <path d="M 0 0 L 106 0 L 64 100 L 0 100 Z"
                                            fill="url(#hero-folder-front-sheen-grad)" />
                                        <path d="M 11 18 L 92 18 C 99 18, 103 14, 107 9 C 111 4, 116 2, 123 2 L 173 2 Q 182 2, 181 12 L 175 89 Q 174 98, 165 98 L 19 98 Q 10 98, 9 89 L 3 28 Q 2 18, 11 18 Z"
                                            fill="none"
                                            stroke="url(#hero-folder-front-rim-grad)"
                                            stroke-width="2"
                                            vector-effect="non-scaling-stroke" />
                                    </svg>

                                    <span class="hero-folder-front-top">
                                        <span data-folder-counter
                                            class="ml-auto inline-flex items-center px-1.5 py-0.5 rounded-full bg-white/15 border border-white/25 font-[family-name:var(--font-mono)] text-[7px] sm:text-[8px] font-semibold tracking-wider text-white/95">
                                            01/{{ sprintf('%02d', $folderCount) }}
                                        </span>
                                    </span>

                                    <span class="hero-folder-front-bottom flex items-end justify-between gap-1.5">
                                        <span class="min-w-0">
                                            <span class="block font-[family-name:var(--font-display)] text-[13px] sm:text-[14px] font-extrabold tracking-tight text-white leading-none">
                                                Portfolio
                                            </span>
                                            <span data-folder-active-title
                                                class="project-folder-active-title block mt-1 text-[9px] sm:text-[10px] font-semibold text-[#F0FEA6] leading-tight truncate">
                                                {{ $firstFolderProject->title }}
                                            </span>
                                        </span>
                                        <span aria-hidden="true" class="hero-folder-chevron material-symbols-outlined text-[16px] shrink-0">expand_less</span>
                                    </span>
                                </span>
                            </button>

                            {{-- Flanking Left / Right Click Controls (Appear When Folder Opens) --}}
                            @if ($folderCount > 1)
                                <button type="button"
                                    data-folder-prev
                                    aria-label="Previous project"
                                    class="hero-folder-nav-btn hero-folder-nav-prev liquid-glass-pill cursor-pointer">
                                    <span class="material-symbols-outlined text-[16px]">chevron_left</span>
                                </button>

                                <button type="button"
                                    data-folder-next
                                    aria-label="Next project"
                                    class="hero-folder-nav-btn hero-folder-nav-next liquid-glass-pill cursor-pointer">
                                    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                                </button>
                            @endif
                        </div>

                        <div class="sr-only" aria-live="polite" data-folder-live></div>
                    </div>
                @endif

            </div>
        </div>

    </div>

    {{-- Native Top-Layer Project Detail Modals for Hero Mini Folder --}}
    @foreach ($folderProjects as $project)
        @php
            $allTechItems = collect($project->tech_stack ?? [])->filter()->values();
            $projectNumber = sprintf('%02d', $loop->iteration);
            $hasAsset = ! empty($project->asset);
            $formattedDate = $project->deployment_date
                ? \Illuminate\Support\Carbon::parse($project->deployment_date)->format('M Y')
                : null;
        @endphp

        <dialog id="hero-project-modal-{{ $project->id }}"
            closedby="any"
            aria-labelledby="hero-project-modal-title-{{ $project->id }}"
            class="project-dialog m-auto p-0 rounded-[24px] sm:rounded-[28px] liquid-glass-elevated w-[95vw] sm:w-[min(92vw,760px)] max-h-[90dvh] max-w-none overflow-hidden text-[#0F172A] dark:text-[#F8FAFC]">
            <div class="flex flex-col max-h-[90dvh]">
                <div class="flex items-start justify-between gap-3 p-4 sm:p-6 pb-3 sm:pb-4 border-b border-[#0F172A]/10 dark:border-white/10">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                            <span class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.16em] text-[#0278C2] dark:text-[#F0FEA6]">
                                #{{ $projectNumber }}
                            </span>
                            @if ($project->is_pinned)
                                <span class="px-2.5 py-0.5 rounded-full bg-[#FFED03] text-[#14193E] text-[10px] font-bold uppercase tracking-wide">
                                    ★ PINNED
                                </span>
                            @endif
                            @if ($project->sector)
                                <span class="px-2.5 py-0.5 rounded-full bg-white/65 dark:bg-white/10 border border-white/80 dark:border-white/15 text-[10px] font-bold uppercase tracking-wide text-[#334155] dark:text-[#CBD5E1]">
                                    {{ $project->sector }}
                                </span>
                            @endif
                            @if ($project->status)
                                <span class="px-2.5 py-0.5 rounded-full bg-[#F0FEA6]/75 dark:bg-[#F0FEA6]/15 border border-white/75 dark:border-[#F0FEA6]/30 text-[10px] font-bold uppercase tracking-wide text-[#14193E] dark:text-[#F0FEA6]">
                                    {{ \Illuminate\Support\Str::headline($project->status) }}
                                </span>
                            @endif
                            @if ($formattedDate)
                                <span class="font-[family-name:var(--font-mono)] text-[10px] text-[#64748B] dark:text-[#94A3B8]">
                                    {{ $formattedDate }}
                                </span>
                            @endif
                        </div>

                        <h1 id="hero-project-modal-title-{{ $project->id }}"
                            class="font-[family-name:var(--font-display)] text-lg sm:text-2xl font-extrabold tracking-tight mt-2 text-[#0F172A] dark:text-[#F8FAFC]">
                            {{ $project->title }}
                        </h1>
                    </div>

                    <form method="dialog" class="shrink-0">
                        <button type="submit"
                            autofocus
                            aria-label="Close project details"
                            class="liquid-glass-pill w-9 h-9 rounded-full inline-flex items-center justify-center text-[#0F172A] dark:text-[#F8FAFC] hover:-translate-y-0.5 transition-all cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </form>
                </div>

                <div class="project-dialog-body flex-1 overflow-y-auto p-4 sm:p-6 space-y-5">
                    @if ($hasAsset)
                        <div class="rounded-[18px] sm:rounded-[20px] overflow-hidden citrus-gradient-stage p-2.5 sm:p-3">
                            <img src="{{ asset('storage/' . $project->asset) }}"
                                alt="{{ $project->title }}"
                                loading="lazy"
                                decoding="async"
                                class="w-full max-h-[38dvh] object-cover rounded-[14px]" />
                        </div>
                    @else
                        <div class="rounded-[18px] sm:rounded-[20px] citrus-gradient-stage p-4 sm:p-5 flex items-center justify-between gap-3">
                            <span class="px-3 py-1 rounded-full bg-[#FFED03] text-[#14193E] text-[10px] font-bold uppercase tracking-wider">
                                {{ $project->sector ?? 'PROJECT' }}
                            </span>
                            <span class="font-[family-name:var(--font-mono)] text-xs font-semibold text-white/95">
                                Project #{{ $projectNumber }}
                            </span>
                        </div>
                    @endif

                    <div>
                        <p class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.18em] text-[#0278C2] dark:text-[#F0FEA6] mb-2">
                            Overview
                        </p>
                        @if (filled($project->brief))
                            <p class="text-sm sm:text-[15px] text-[#334155] dark:text-[#CBD5E1] leading-relaxed whitespace-pre-line">
                                {{ $project->brief }}
                            </p>
                        @else
                            <p class="text-sm text-[#64748B] dark:text-[#94A3B8] italic">
                                No project description provided yet.
                            </p>
                        @endif
                    </div>

                    @if ($allTechItems->isNotEmpty())
                        <div>
                            <p class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.18em] text-[#0278C2] dark:text-[#F0FEA6] mb-2.5">
                                Tech Stack
                            </p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($allTechItems as $tech)
                                    <span class="px-3 py-1 rounded-full bg-white/70 dark:bg-white/10 border border-white/85 dark:border-white/15 text-xs font-medium text-[#1E293B] dark:text-[#E2E8F0]">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="p-4 sm:p-6 pt-3 sm:pt-4 border-t border-[#0F172A]/10 dark:border-white/10 flex flex-wrap items-center justify-between gap-3">
                    <form method="dialog">
                        <button type="submit"
                            class="liquid-glass-pill inline-flex items-center justify-center px-4 py-2 rounded-full text-xs font-semibold text-[#0F172A] dark:text-[#F8FAFC] hover:-translate-y-0.5 transition-all cursor-pointer">
                            Close
                        </button>
                    </form>

                    @if (! empty($project->documentation))
                        <a href="{{ $project->documentation }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-[#2B3378] dark:bg-[#FFED03] text-white dark:text-[#14193E] text-xs font-bold hover:opacity-95 transition-all">
                            <span>Open Project</span>
                            <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                        </a>
                    @endif
                </div>
            </div>
        </dialog>
    @endforeach
</section>
