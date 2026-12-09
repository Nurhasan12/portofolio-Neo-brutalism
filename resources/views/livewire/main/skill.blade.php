@php
    $categoryConfigs = [
        'Core / Backend Development' => [
            'title' => 'Core / Backend',
            'dot' => 'bg-[#2B3378] dark:bg-[#818CF8]',
            'tile' => 'bg-[#EEF2FF]/95 dark:bg-[#E0E7FF]/95 border-[#C7D2FE]/90',
            'monogram' => 'bg-gradient-to-br from-[#2B3378] to-[#0278C2] text-white',
        ],
        'Frontend & UI Experience' => [
            'title' => 'Frontend & UI',
            'dot' => 'bg-[#0278C2] dark:bg-[#38BDF8]',
            'tile' => 'bg-[#E0F2FE]/95 dark:bg-[#BAE6FD]/95 border-[#7DD3FC]/80',
            'monogram' => 'bg-gradient-to-br from-[#0278C2] to-[#38BDF8] text-white',
        ],
        'Tools & Infrastructure' => [
            'title' => 'Tools & AI',
            'dot' => 'bg-[#EAB308] dark:bg-[#FFED03]',
            'tile' => 'bg-[#FEFCE8]/95 dark:bg-[#FEF9C3]/95 border-[#FDE047]/75',
            'monogram' => 'bg-gradient-to-br from-[#F0FEA6] to-[#FFED03] text-[#14193E]',
        ],
    ];

    $defaultCategoryMeta = [
        'title' => 'Other',
        'dot' => 'bg-[#64748B]',
        'tile' => 'bg-white/95 border-white/90',
        'monogram' => 'bg-gradient-to-br from-[#2B3378] to-[#0278C2] text-white',
    ];

    $categoryOrder = array_flip(array_keys($categoryConfigs));
    $allSkills = collect($skills ?? [])
        ->sortBy(fn($skill) => [$categoryOrder[$skill->category] ?? 99, mb_strtolower((string) $skill->name)])
        ->values();

    $tileRotations = ['-rotate-2', 'rotate-2', '-rotate-1', 'rotate-1', '-rotate-2', 'rotate-1', 'rotate-2'];
@endphp

<section id="about" class="space-y-6 scroll-mt-28">
    {{-- Section Header --}}
    <div>
        <p data-gsap-fade wire:ignore
            class="font-[family-name:var(--font-mono)] text-[11px] font-semibold uppercase tracking-[0.2em] text-[#0278C2] dark:text-[#F0FEA6] mb-2">
            02 · ABOUT &amp; CAPABILITIES
        </p>
        <h2 data-gsap-words wire:ignore
            class="font-[family-name:var(--font-display)] text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
            Engineering Focus &amp; Technical Stack
        </h2>
    </div>

    {{-- Top Bento Row: Origin Narrative + Profile Snapshot --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-stretch">
        <div data-motion-card data-motion-index="0"
            class="lg:col-span-8 liquid-glass rounded-[24px] sm:rounded-[26px] p-5 sm:p-8 flex flex-col justify-between gap-5 sm:gap-6">
            <div>
                <p
                    class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.18em] text-[#0278C2] dark:text-[#F0FEA6] mb-3">
                    THE JOURNEY
                </p>
                <p class="text-sm sm:text-[15px] text-[#334155] dark:text-[#CBD5E1] leading-relaxed">
                    Born from a passion for building impactful digital products, Nurhasan works as a Software Engineer
                    designing scalable web platforms, resilient backend architectures, and applied AI systems—balancing
                    performance, clarity, and long-term maintainability across modern stacks.
                </p>
            </div>

            <blockquote
                class="rounded-2xl bg-white/55 dark:bg-[#0A1128]/65 border border-white/80 dark:border-white/10 border-l-4 border-l-[#FFED03] p-4 text-xs sm:text-sm font-medium italic text-[#0F172A] dark:text-[#F1F5F9] leading-relaxed">
                “Good web development is not just about visuals. It's about creating experiences that work seamlessly,
                scale efficiently, and solve real problems.”
            </blockquote>
        </div>

        <div data-motion-card data-motion-index="1"
            class="lg:col-span-4 liquid-glass rounded-[24px] sm:rounded-[26px] p-5 sm:p-8 flex flex-col justify-between">
            <div>
                <p
                    class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.18em] text-[#0278C2] dark:text-[#F0FEA6] mb-4">
                    PROFILE SNAPSHOT
                </p>
                <dl class="divide-y divide-[#0F172A]/10 dark:divide-white/10 text-xs">
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-[#64748B] dark:text-[#94A3B8]">Role</dt>
                        <dd class="font-semibold text-[#0F172A] dark:text-[#F8FAFC]">Software Engineer</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-[#64748B] dark:text-[#94A3B8]">Base</dt>
                        <dd class="font-semibold text-[#0F172A] dark:text-[#F8FAFC]">Jakarta, ID</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-[#64748B] dark:text-[#94A3B8]">Focus</dt>
                        <dd class="font-semibold text-[#0F172A] dark:text-[#F8FAFC]">Digital Products &amp; AI</dd>
                    </div>
                    <div class="flex items-center justify-between pt-3">
                        <dt class="text-[#64748B] dark:text-[#94A3B8]">Status</dt>
                        <dd class="font-bold text-[#0278C2] dark:text-[#F0FEA6]">Open to Work</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    {{-- Bottom Bento Row: Compact 2-Row Opposite-Direction Skills Marquee --}}
    @php
        $skillRows =
            $allSkills->count() <= 1
                ? [$allSkills]
                : [
                    $allSkills->slice(0, (int) ceil($allSkills->count() / 2))->values(),
                    $allSkills->slice((int) ceil($allSkills->count() / 2))->values(),
                ];
    @endphp

    <div id="skills" data-motion-card="enter-only" data-motion-index="0"
        class="liquid-glass skills-grid-surface rounded-[26px] sm:rounded-[30px] p-4 sm:p-6 scroll-mt-24 sm:scroll-mt-28">
        <div
            class="flex flex-wrap items-center justify-between gap-3 pb-3 mb-3 sm:mb-4 border-b border-[#0F172A]/10 dark:border-white/10">
            <p
                class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.18em] text-[#0278C2] dark:text-[#F0FEA6]">
                TECHNICAL STACK
            </p>

            <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                @foreach ($categoryConfigs as $meta)
                    <span
                        class="inline-flex items-center gap-1.5 text-[11px] font-medium text-[#334155] dark:text-[#CBD5E1]">
                        <span class="w-2.5 h-2.5 rounded-full {{ $meta['dot'] }}"></span>
                        <span>{{ $meta['title'] }}</span>
                    </span>
                @endforeach
            </div>
        </div>

        @if ($allSkills->isNotEmpty())
            <div class="skills-marquee-viewport space-y-2 sm:space-y-3">
                @foreach ($skillRows as $rowIndex => $rowItems)
                    @php
                        $direction = $rowIndex % 2 === 0 ? 'left' : 'right';
                        $repeatCount = max(1, (int) ceil(10 / max(1, $rowItems->count())));
                    @endphp
                    <div class="skills-marquee-row py-1.5" data-marquee-direction="{{ $direction }}">
                        <div class="skills-marquee-track">
                            @for ($groupIndex = 0; $groupIndex < 2; $groupIndex++)
                                <div class="skills-marquee-group"
                                    @if ($groupIndex === 1) aria-hidden="true" data-marquee-clone @endif>
                                    @for ($pass = 0; $pass < $repeatCount; $pass++)
                                        @foreach ($rowItems as $skill)
                                            @php
                                                $meta = $categoryConfigs[$skill->category] ?? $defaultCategoryMeta;
                                                $rotation =
                                                    $tileRotations[($loop->index + $rowIndex) % count($tileRotations)];
                                                $isFiller = $groupIndex === 1 || $pass > 0;
                                            @endphp
                                            <div title="{{ $skill->name }} · {{ $meta['title'] }}"
                                                @if ($groupIndex === 0 && $pass > 0) aria-hidden="true" data-marquee-clone @endif
                                                class="group flex flex-col items-center text-center shrink-0">
                                                <div
                                                    class="w-14 h-14 sm:w-16 sm:h-16 rounded-[18px] sm:rounded-[20px] border {{ $meta['tile'] }} shadow-[0_10px_24px_-12px_rgba(43,51,120,0.22),inset_0_1px_0_rgba(255,255,255,0.9)] dark:shadow-[0_12px_24px_-12px_rgba(0,0,0,0.55)] flex items-center justify-center p-2.5 {{ $rotation }} group-hover:rotate-0 group-hover:-translate-y-1 group-hover:scale-105 transition-transform duration-200 motion-reduce:rotate-0 motion-reduce:transition-none motion-reduce:transform-none">
                                                    @if ($skill->logo)
                                                        <img src="{{ asset('storage/' . $skill->logo) }}"
                                                            alt="{{ $isFiller ? '' : $skill->name . ' logo' }}"
                                                            loading="lazy"
                                                            class="w-8 h-8 sm:w-9 sm:h-9 object-contain" />
                                                    @else
                                                        <span aria-hidden="true"
                                                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-[11px] {{ $meta['monogram'] }} inline-flex items-center justify-center font-[family-name:var(--font-display)] text-xs sm:text-[13px] font-extrabold tracking-tight shadow-sm">
                                                            {{ $skill->monogram() }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <span
                                                    class="mt-1.5 font-[family-name:var(--font-mono)] text-[9px] sm:text-[10px] font-semibold leading-tight tracking-wide text-[#334155] dark:text-[#CBD5E1] truncate max-w-[70px] sm:max-w-[82px]">
                                                    {{ $skill->name }}
                                                </span>
                                            </div>
                                        @endforeach
                                    @endfor
                                </div>
                            @endfor
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-[#64748B] dark:text-[#94A3B8] text-center py-6">
                No skills added yet.
            </p>
        @endif
    </div>
</section>
