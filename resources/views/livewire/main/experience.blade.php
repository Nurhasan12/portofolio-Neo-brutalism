<div id="experience" class="scroll-mt-28">
    @if ($experiences->isEmpty())
        <div class="liquid-glass rounded-[24px] p-8 text-center">
            <p class="font-[family-name:var(--font-mono)] text-xs uppercase tracking-widest text-[#64748B] dark:text-[#94A3B8]">
                No experience entries yet.
            </p>
        </div>
    @else
        @php
            $experienceCount = $experiences->count();
            $hasMoreExperiences = $experienceCount > 3;
        @endphp

        @if ($hasMoreExperiences)
            <div
                data-experience-scroller
                data-visible-count="3"
                tabindex="0"
                role="region"
                aria-label="Work experience timeline"
                class="experience-scroll-pane relative -ml-2 pl-2 pr-3 sm:pr-4 pt-2 pb-3 rounded-[24px] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0278C2] dark:focus-visible:outline-[#F0FEA6]"
            >
        @endif

        <div data-experience-track class="relative pl-6 sm:pl-9 space-y-4 sm:space-y-5">
            {{-- Vertical Timeline Spine --}}
            <div aria-hidden="true" class="absolute left-[7px] sm:left-2.5 top-5 bottom-5 w-[1.5px] bg-[#0F172A]/12 dark:bg-white/15"></div>

            @foreach ($experiences as $experience)
                @php
                    $descriptionItems = collect($experience->description ?? [])
                        ->filter(fn($item) => filled($item))
                        ->values();
                    $dateRange = $experience->start_date ? $experience->start_date->format('M Y') : '';
                    $dateRange .= ' — ' . ($experience->end_date ? $experience->end_date->format('M Y') : 'Present');
                    $isActive = Str::lower((string) $experience->status) === 'active';
                    $technologies = collect($experience->technologies ?? [])->filter()->take(5);
                @endphp

                <article data-experience-item class="relative group">
                    {{-- Timeline Marker --}}
                    <div aria-hidden="true"
                        class="absolute -left-[23px] sm:-left-[33px] top-6 w-3.5 h-3.5 rounded-full border-2 {{ $isActive
                            ? 'bg-[#FFED03] border-[#14193E] shadow-[0_0_12px_rgba(255,237,3,0.7)]'
                            : 'bg-[#F4F7FC] dark:bg-[#070B18] border-[#0278C2]' }}">
                    </div>

                    <div data-motion-card data-motion-index="{{ $loop->index }}" class="liquid-glass rounded-[22px] sm:rounded-[24px] p-4 sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-2 mb-3">
                            <div>
                                <h3 class="font-[family-name:var(--font-display)] text-base sm:text-lg font-bold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
                                    {{ $experience->position }}
                                </h3>
                                <p class="text-xs font-semibold text-[#0278C2] dark:text-[#F0FEA6] mt-0.5">
                                    <span class="block sm:inline">{{ $experience->company_name }}</span>
                                    <span class="text-[#64748B] dark:text-[#94A3B8] font-medium block sm:inline">
                                        <span class="hidden sm:inline"> · </span>{{ $dateRange }}
                                    </span>
                                </p>
                            </div>

                            @if ($experience->status)
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $isActive
                                    ? 'bg-[#FFED03] text-[#14193E]'
                                    : 'bg-white/65 dark:bg-white/10 text-[#334155] dark:text-[#CBD5E1] border border-white/80 dark:border-white/15' }}">
                                    {{ $experience->status }}
                                </span>
                            @endif
                        </div>

                        @if ($descriptionItems->isNotEmpty())
                            <ul class="space-y-1.5 mb-4 text-xs sm:text-[13px] text-[#334155] dark:text-[#CBD5E1] leading-relaxed">
                                @foreach ($descriptionItems->take(4) as $description)
                                    <li class="flex items-start gap-2">
                                        <span class="text-[#0278C2] dark:text-[#F0FEA6] font-bold shrink-0">—</span>
                                        <span>{{ $description }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        @if ($technologies->isNotEmpty() || $experience->certificate_path)
                            <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-[#0F172A]/10 dark:border-white/10">
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($technologies as $technology)
                                        <span class="px-2.5 py-0.5 rounded-full bg-white/65 dark:bg-white/10 border border-white/80 dark:border-white/15 text-[10px] font-medium text-[#1E293B] dark:text-[#E2E8F0]">
                                            {{ $technology }}
                                        </span>
                                    @endforeach
                                </div>

                                @if ($experience->certificate_path)
                                    <a href="{{ asset('storage/' . $experience->certificate_path) }}" target="_blank" rel="noreferrer"
                                        class="inline-flex items-center gap-1 text-xs font-semibold text-[#0278C2] dark:text-[#F0FEA6] hover:underline shrink-0">
                                        <span>Certificate</span>
                                        <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        @if ($hasMoreExperiences)
            </div>

            <div data-experience-scroll-hint data-at-end="false" class="mt-3 flex items-center justify-between gap-3 px-4 py-2 rounded-full liquid-glass-pill text-[10px] font-[family-name:var(--font-mono)] uppercase tracking-[0.14em] text-[#334155] dark:text-[#CBD5E1]">
                <span>Showing 3 latest · {{ $experienceCount }} total roles</span>
                <span class="inline-flex items-center gap-1 font-semibold text-[#0278C2] dark:text-[#F0FEA6]">
                    <span data-experience-hint-label>Scroll for more</span>
                    <span data-experience-hint-icon class="material-symbols-outlined text-[15px] transition-transform duration-200">expand_more</span>
                </span>
            </div>
        @endif
    @endif
</div>
