@php
    $sectorTabs = [
        'all' => ['label' => 'All', 'count' => $totalProjects],
        'web_mobile' => ['label' => 'Website & Mobile', 'count' => $websiteMobileProjects],
        'ai' => ['label' => 'AI Apps', 'count' => $aiProjects],
        'other' => ['label' => 'Other', 'count' => $otherProjects],
    ];
@endphp

<section id="projects" class="scroll-mt-28">
    {{-- Header + Sector Filter Bar --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 sm:gap-5 mb-6 sm:mb-8">
        <div>
            <p data-gsap-fade wire:ignore class="font-[family-name:var(--font-mono)] text-[11px] font-semibold uppercase tracking-[0.2em] text-[#0278C2] dark:text-[#F0FEA6] mb-1.5 sm:mb-2">
                01 · FEATURED WORK
            </p>
            <h2 data-gsap-words wire:ignore class="font-[family-name:var(--font-display)] text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
                Selected Projects
            </h2>
        </div>

        {{-- Livewire Sector Filter Bar (horizontal swipeable on mobile) --}}
        <div data-motion-card="enter-only" data-motion-index="0"
            x-data="{
                pendingSector: null,
                get currentSector() {
                    return this.pendingSector ?? $wire.selectedSector;
                },
            }"
            x-effect="if (pendingSector === $wire.selectedSector) pendingSector = null"
            class="liquid-glass-pill p-1.5 rounded-full flex flex-nowrap sm:flex-wrap items-center gap-1 w-full sm:w-fit max-w-full overflow-x-auto no-scrollbar snap-x"
            role="tablist" aria-label="Filter projects by sector">
            @foreach ($sectorTabs as $key => $tab)
                @php
                    $isActive = ($selectedSector ?? 'all') === $key;
                @endphp
                <button type="button" wire:key="sector-tab-{{ $key }}"
                    @click="if (currentSector !== '{{ $key }}') pendingSector = '{{ $key }}'"
                    wire:click="setSector('{{ $key }}')"
                    role="tab"
                    aria-selected="{{ $isActive ? 'true' : 'false' }}"
                    :aria-selected="currentSector === '{{ $key }}' ? 'true' : 'false'"
                    data-active="{{ $isActive ? 'true' : 'false' }}"
                    :data-active="currentSector === '{{ $key }}' ? 'true' : 'false'"
                    class="px-3.5 py-2 sm:py-1.5 min-h-[38px] sm:min-h-0 rounded-full text-xs whitespace-nowrap shrink-0 snap-start transition-all cursor-pointer data-[active=true]:bg-[#FFED03] data-[active=true]:text-[#14193E] data-[active=true]:font-bold data-[active=true]:shadow-sm data-[active=false]:text-[#334155] dark:data-[active=false]:text-[#CBD5E1] data-[active=false]:font-medium data-[active=false]:hover:bg-white/60 dark:data-[active=false]:hover:bg-white/10">
                    {{ $tab['label'] }} <span class="opacity-75">({{ $tab['count'] }})</span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Projects Bento Grid --}}
    @if ($projects->isEmpty())
        <div data-motion-card="enter-only" data-motion-index="0" class="liquid-glass rounded-[28px] p-12 text-center">
            <p class="font-[family-name:var(--font-mono)] text-xs uppercase tracking-[0.2em] text-[#64748B] dark:text-[#94A3B8]">
                No projects found for this sector yet.
            </p>
        </div>
    @else
        <div wire:loading.class="opacity-60 pointer-events-none"
            wire:target="setSector,nextPage('projectsPage'),previousPage('projectsPage')"
            class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6 relative transition-opacity duration-150">
            @foreach ($projects as $project)
                @php
                    $isHeroFeatured = $loop->first && ($selectedSector ?? 'all') === 'all' && $projects->onFirstPage();
                    $allTechItems = collect($project->tech_stack ?? [])->filter()->values();
                    $projectNumber = sprintf('%02d', ($projects->firstItem() ?? 1) + $loop->index);
                    $hasAsset = ! empty($project->asset);
                @endphp

                @if ($isHeroFeatured)
                    {{-- Asymmetric 2-Column Hero Featured Project Card --}}
                    <article wire:key="project-{{ $project->id }}-hero"
                        data-motion-card
                        data-motion-index="{{ $loop->index }}"
                        data-project-card-modal="project-modal-{{ $project->id }}"
                        class="col-span-2 liquid-glass-elevated rounded-[24px] sm:rounded-[28px] p-4 sm:p-6 grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-center group cursor-pointer">
                        <div class="lg:col-span-6 h-48 sm:h-72 rounded-[18px] sm:rounded-[20px] overflow-hidden relative citrus-gradient-stage p-2.5 sm:p-3">
                            @if ($hasAsset)
                                <img src="{{ asset('storage/' . $project->asset) }}"
                                    alt="{{ $project->title }}"
                                    decoding="async"
                                    class="w-full h-full object-cover rounded-[14px] group-hover:scale-[1.02] transition-transform duration-500" />
                            @else
                                <div class="w-full h-full rounded-[14px] bg-white/25 backdrop-blur-md border border-white/45 p-4 flex flex-col justify-between">
                                    <div class="flex items-center justify-between">
                                        <span class="px-2.5 py-1 rounded-full bg-[#FFED03] text-[#14193E] text-[10px] font-bold uppercase tracking-wider">
                                            {{ $project->sector ?? 'FEATURED' }}
                                        </span>
                                        <span class="font-[family-name:var(--font-mono)] text-[10px] text-white/90">
                                            #{{ $projectNumber }}
                                        </span>
                                    </div>
                                    <div class="space-y-2 bg-white/80 dark:bg-[#0F172A]/80 rounded-xl p-3">
                                        <div class="h-2.5 w-2/3 rounded-full bg-[#0278C2]"></div>
                                        <div class="h-2 w-1/2 rounded-full bg-[#94A3B8]/60"></div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="lg:col-span-6 flex flex-col justify-between h-full py-1 space-y-4">
                            <div class="space-y-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($project->is_pinned)
                                        <span class="px-3 py-1 rounded-full bg-[#FFED03] text-[#14193E] text-[10px] font-bold uppercase tracking-wide">
                                            ★ PINNED
                                        </span>
                                    @endif
                                    @if ($project->sector)
                                        <span class="px-3 py-1 rounded-full bg-white/65 dark:bg-white/10 border border-white/80 dark:border-white/15 text-[10px] font-bold uppercase tracking-wide text-[#334155] dark:text-[#CBD5E1]">
                                            {{ $project->sector }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="font-[family-name:var(--font-display)] text-xl sm:text-2xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
                                    {{ $project->title }}
                                </h3>

                                <p class="text-sm text-[#334155] dark:text-[#CBD5E1] leading-relaxed line-clamp-3">
                                    {{ $project->brief }}
                                </p>

                                @if ($allTechItems->isNotEmpty())
                                    <div class="flex flex-wrap gap-1.5 pt-1">
                                        @foreach ($allTechItems->take(4) as $tech)
                                            <span class="px-3 py-1 rounded-full bg-white/65 dark:bg-white/10 border border-white/80 dark:border-white/15 text-[11px] font-medium text-[#1E293B] dark:text-[#E2E8F0]">
                                                {{ $tech }}
                                            </span>
                                        @endforeach
                                        @if ($allTechItems->count() > 4)
                                            <span class="px-3 py-1 rounded-full bg-[#F0FEA6]/70 dark:bg-[#F0FEA6]/15 border border-white/80 dark:border-[#F0FEA6]/30 text-[11px] font-bold text-[#14193E] dark:text-[#F0FEA6]">
                                                +{{ $allTechItems->count() - 4 }}
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <div class="pt-2 flex flex-wrap items-center gap-2.5">
                                <button type="button"
                                    data-open-project-modal="project-modal-{{ $project->id }}"
                                    aria-label="View details for {{ $project->title }}"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 sm:py-2.5 rounded-full bg-[#2B3378] dark:bg-[#FFED03] text-white dark:text-[#14193E] text-xs font-bold hover:opacity-95 transition-all cursor-pointer">
                                    <span>View Details</span>
                                    <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                                </button>

                                @if (! empty($project->documentation))
                                    <a href="{{ $project->documentation }}" target="_blank" rel="noopener noreferrer"
                                        class="liquid-glass-pill w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 sm:py-2 rounded-full text-xs font-semibold text-[#0278C2] dark:text-[#F0FEA6] hover:-translate-y-0.5 transition-all">
                                        <span>Open Link</span>
                                        <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @else
                    {{-- Standard Liquid Glass Project Card --}}
                    <article wire:key="project-{{ $project->id }}-card"
                        data-motion-card
                        data-motion-index="{{ $loop->index }}"
                        data-project-card-modal="project-modal-{{ $project->id }}"
                        class="liquid-glass rounded-[20px] sm:rounded-[26px] p-3 sm:p-5 flex flex-col justify-between group cursor-pointer">
                        <div>
                            <div class="h-28 sm:h-40 rounded-[14px] sm:rounded-[18px] overflow-hidden relative mb-2.5 sm:mb-4"
                                style="background: linear-gradient(145deg, #2B3378 0%, #0278C2 55%, #F0FEA6 100%);">
                                @if ($hasAsset)
                                    <img src="{{ asset('storage/' . $project->asset) }}"
                                        alt="{{ $project->title }}"
                                        decoding="async"
                                        class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500" />
                                @else
                                    <div class="w-full h-full p-2.5 sm:p-3.5 flex flex-col justify-between">
                                        <div class="w-full h-full rounded-xl bg-white/20 backdrop-blur-sm border border-white/40 p-2 sm:p-3 flex flex-col justify-between">
                                            <span class="w-fit px-2 sm:px-2.5 py-0.5 rounded-full bg-white/90 text-[#0F172A] text-[8px] sm:text-[9px] font-bold uppercase tracking-wider truncate max-w-full">
                                                {{ $project->sector ?? 'PROJECT' }}
                                            </span>
                                            <div class="space-y-1.5">
                                                <div class="h-2 w-2/3 rounded-full bg-white/85"></div>
                                                <div class="h-1.5 w-1/2 rounded-full bg-white/50"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if ($project->is_pinned)
                                    <span class="absolute top-2 right-2 sm:top-3 sm:right-3 px-2 sm:px-2.5 py-0.5 rounded-full bg-[#FFED03] text-[#14193E] text-[8px] sm:text-[9px] font-bold uppercase tracking-wide shadow">
                                        ★ PINNED
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-2 mb-1 sm:mb-1.5">
                                <span class="font-[family-name:var(--font-mono)] text-[9px] sm:text-[10px] font-semibold uppercase tracking-wider text-[#0278C2] dark:text-[#F0FEA6] truncate">
                                    {{ $project->sector ?? 'Project' }}
                                </span>
                                <span class="font-[family-name:var(--font-mono)] text-[9px] sm:text-[10px] text-[#64748B] dark:text-[#94A3B8] shrink-0">
                                    #{{ $projectNumber }}
                                </span>
                            </div>

                            <h3 class="font-[family-name:var(--font-display)] text-sm sm:text-lg font-bold tracking-tight text-[#0F172A] dark:text-[#F8FAFC] leading-snug sm:leading-tight mb-1.5 line-clamp-2 sm:line-clamp-1">
                                {{ $project->title }}
                            </h3>

                            <p class="hidden sm:block text-xs text-[#334155] dark:text-[#CBD5E1] leading-relaxed line-clamp-2 mb-4">
                                {{ $project->brief }}
                            </p>
                        </div>

                        <div class="space-y-2.5 sm:space-y-3 pt-1">
                            @if ($allTechItems->isNotEmpty())
                                <div class="flex flex-wrap gap-1 sm:gap-1.5">
                                    @foreach ($allTechItems->take(3) as $tech)
                                        <span class="{{ $loop->index >= 2 ? 'hidden sm:inline-flex' : 'inline-flex' }} px-2 sm:px-2.5 py-0.5 rounded-full bg-white/65 dark:bg-white/10 border border-white/80 dark:border-white/15 text-[9px] sm:text-[10px] font-medium text-[#1E293B] dark:text-[#E2E8F0]">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                    @if ($allTechItems->count() > 2)
                                        <span class="sm:hidden inline-flex px-2 py-0.5 rounded-full bg-[#F0FEA6]/70 dark:bg-[#F0FEA6]/15 border border-white/80 dark:border-[#F0FEA6]/30 text-[9px] font-bold text-[#14193E] dark:text-[#F0FEA6]">
                                            +{{ $allTechItems->count() - 2 }}
                                        </span>
                                    @endif
                                    @if ($allTechItems->count() > 3)
                                        <span class="hidden sm:inline-flex px-2.5 py-0.5 rounded-full bg-[#F0FEA6]/70 dark:bg-[#F0FEA6]/15 border border-white/80 dark:border-[#F0FEA6]/30 text-[10px] font-bold text-[#14193E] dark:text-[#F0FEA6]">
                                            +{{ $allTechItems->count() - 3 }}
                                        </span>
                                    @endif
                                </div>
                            @endif

                            <div class="flex items-center justify-between gap-2 sm:gap-3 pt-0.5 sm:pt-1">
                                <button type="button"
                                    data-open-project-modal="project-modal-{{ $project->id }}"
                                    aria-label="View details for {{ $project->title }}"
                                    class="inline-flex items-center gap-1 sm:gap-1.5 text-[11px] sm:text-xs font-semibold text-[#0278C2] dark:text-[#F0FEA6] hover:underline cursor-pointer">
                                    <span>View Details</span>
                                    <span class="material-symbols-outlined text-[13px] sm:text-[14px]">arrow_forward</span>
                                </button>

                                @if (! empty($project->documentation))
                                    <a href="{{ $project->documentation }}" target="_blank" rel="noopener noreferrer"
                                        class="hidden sm:inline-flex items-center gap-1 text-[11px] font-semibold text-[#334155] dark:text-[#CBD5E1] hover:text-[#0278C2] dark:hover:text-[#F0FEA6] transition-colors shrink-0">
                                        <span>Open</span>
                                        <span class="material-symbols-outlined text-[13px]">open_in_new</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endif
            @endforeach
        </div>

        {{-- Native Project Detail Modals (outside card grid to avoid hover/click interference) --}}
        @foreach ($projects as $project)
            @php
                $allTechItems = collect($project->tech_stack ?? [])->filter()->values();
                $projectNumber = sprintf('%02d', ($projects->firstItem() ?? 1) + $loop->index);
                $hasAsset = ! empty($project->asset);
                $formattedDate = $project->deployment_date
                    ? \Illuminate\Support\Carbon::parse($project->deployment_date)->format('M Y')
                    : null;
            @endphp

            <dialog wire:key="project-modal-{{ $project->id }}"
                id="project-modal-{{ $project->id }}"
                closedby="any"
                aria-labelledby="project-modal-title-{{ $project->id }}"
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

                            <h1 id="project-modal-title-{{ $project->id }}"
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
    @endif

    {{-- Glass Pagination --}}
    <div class="mt-8 flex justify-center">
        {{ $projects->links('components.pagination') }}
    </div>
</section>
