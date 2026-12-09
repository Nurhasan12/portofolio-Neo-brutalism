<div class="p-4 sm:p-6 space-y-6 max-w-7xl mx-auto">
    @php
        $isReadOnly = $modalMode === 'view';
    @endphp

    {{-- Header --}}
    <section class="liquid-glass-elevated rounded-[28px] p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div class="space-y-1.5">
            <p class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.18em] text-[#0278C2] dark:text-[#F0FEA6]">
                PORTFOLIO PROJECTS
            </p>
            <h2 class="font-[family-name:var(--font-display)] text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
                Projects Command
            </h2>
            <p class="text-xs sm:text-sm text-[#475569] dark:text-[#94A3B8] max-w-xl">
                Manage shipped projects, pin featured highlights to the landing page, and organize technical stacks.
            </p>
        </div>

        <button type="button" wire:click="openModal"
            class="citrus-btn-primary inline-flex items-center gap-2 px-5 py-3 rounded-full text-xs sm:text-sm font-bold shrink-0 cursor-pointer">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Add Project</span>
        </button>
    </section>

    {{-- Status Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-4 px-1">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-[#FFED03]"></span>
            <h3 class="font-[family-name:var(--font-mono)] text-xs font-semibold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8]">
                Active Operations
            </h3>
        </div>
        <div class="flex flex-wrap gap-2 text-xs font-semibold">
            <span class="px-3 py-1 rounded-full bg-[#F0FEA6] dark:bg-[#F0FEA6]/15 text-[#14193E] dark:text-[#F0FEA6]">
                Live: {{ $activeCount }}
            </span>
            <span class="liquid-glass-pill px-3 py-1 rounded-full text-[#0278C2] dark:text-[#38BDF8]">
                Pending: {{ $pendingCount }}
            </span>
            <span class="liquid-glass-pill px-3 py-1 rounded-full text-[#475569] dark:text-[#94A3B8]">
                Archived: {{ $doneCount }}
            </span>
        </div>
    </div>

    {{-- Projects Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($projects as $project)
            @php
                $techList = collect($project->tech_stack ?? [])->filter();
            @endphp
            <article class="liquid-glass rounded-[26px] p-4 flex flex-col justify-between group transition-all duration-300 hover:-translate-y-1 project-card-item">
                <div>
                    <div class="relative aspect-[16/10] w-full rounded-[18px] overflow-hidden mb-4"
                        style="background: linear-gradient(145deg, #2B3378 0%, #0278C2 58%, #F0FEA6 100%);">
                        @if ($project->asset)
                            <img src="{{ asset('storage/' . $project->asset) }}" alt="{{ $project->title }}"
                                class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500" />
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <span class="material-symbols-outlined text-4xl text-white/40">grid_view</span>
                            </div>
                        @endif

                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/85 dark:bg-[#070B18]/80 backdrop-blur-md text-[10px] font-bold uppercase tracking-wide text-[#0F172A] dark:text-[#F8FAFC]">
                            {{ $project->sector }}
                        </span>

                        @if ($project->is_pinned)
                            <span class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full bg-[#FFED03] text-[#14193E] text-[9px] font-bold uppercase tracking-wide shadow">
                                ★ PINNED
                            </span>
                        @endif
                    </div>

                    <h4 class="font-[family-name:var(--font-display)] text-base font-bold text-[#0F172A] dark:text-[#F8FAFC] tracking-tight mb-1">
                        {{ $project->title }}
                    </h4>
                    <p class="text-[11px] text-[#64748B] dark:text-[#94A3B8] flex items-center gap-1.5 mb-3">
                        <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                        <span>Deployed {{ $project->deployment_date }}</span>
                    </p>

                    <div class="flex flex-wrap gap-1.5 mb-4">
                        @foreach ($techList as $tech)
                            <span class="px-2.5 py-0.5 rounded-full bg-white/65 dark:bg-white/10 border border-white/80 dark:border-white/15 text-[10px] font-medium text-[#1E293B] dark:text-[#E2E8F0]">
                                {{ $tech }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="pt-3 border-t border-[#0F172A]/10 dark:border-white/10 flex items-center justify-end gap-2">
                    <button type="button" wire:click="togglePin({{ $project->id }})"
                        class="w-9 h-9 rounded-full inline-flex items-center justify-center transition-all cursor-pointer {{ $project->is_pinned
                            ? 'bg-[#FFED03] text-[#14193E]'
                            : 'liquid-glass-pill text-[#475569] dark:text-[#CBD5E1] hover:text-[#0278C2]' }}"
                        title="{{ $project->is_pinned ? 'Unpin project' : 'Pin project' }}">
                        <span class="material-symbols-outlined text-[17px]">push_pin</span>
                    </button>

                    <button type="button" wire:click="viewProject({{ $project->id }})"
                        class="liquid-glass-pill w-9 h-9 rounded-full inline-flex items-center justify-center text-[#0F172A] dark:text-[#F8FAFC] hover:text-[#0278C2] transition-all cursor-pointer"
                        title="View project">
                        <span class="material-symbols-outlined text-[17px]">visibility</span>
                    </button>

                    <button type="button" wire:click="editProject({{ $project->id }})"
                        class="liquid-glass-pill w-9 h-9 rounded-full inline-flex items-center justify-center text-[#0F172A] dark:text-[#F8FAFC] hover:text-[#0278C2] transition-all cursor-pointer"
                        title="Edit project">
                        <span class="material-symbols-outlined text-[17px]">edit</span>
                    </button>

                    <button type="button"
                        onclick="return portfolioConfirmLivewireAction(event, { title: 'Delete Project', text: 'Are you sure you want to delete this project?', confirmText: 'Yes, delete it' }, 'deleteProject', {{ $project->id }})"
                        class="liquid-glass-pill w-9 h-9 rounded-full inline-flex items-center justify-center text-red-600 dark:text-red-400 hover:bg-red-500 hover:text-white transition-all cursor-pointer"
                        title="Delete project">
                        <span class="material-symbols-outlined text-[17px]">delete</span>
                    </button>
                </div>
            </article>
        @empty
            <div class="col-span-full liquid-glass rounded-[24px] py-12 text-center">
                <span class="material-symbols-outlined text-3xl text-[#64748B] dark:text-[#94A3B8] mb-2 block">folder_open</span>
                <p class="text-xs font-medium text-[#64748B] dark:text-[#94A3B8]">No projects deployed yet.</p>
            </div>
        @endforelse
    </div>

    <div class="flex justify-center">
        {{ $projects->links('components.pagination') }}
    </div>

    {{-- Modal: View / Create / Edit Project --}}
    <div class="fixed inset-0 z-[60] items-center justify-center p-4 md:p-8 bg-[#070B18]/55 backdrop-blur-md transition-all"
        style="display: {{ $showModal ? 'flex' : 'none' }}; pointer-events: {{ $showModal ? 'auto' : 'none' }}">
        <div class="liquid-glass-elevated rounded-[28px] w-full max-w-2xl relative overflow-hidden flex flex-col max-h-[88vh]">
            {{-- Modal Header --}}
            <div class="px-6 py-4 flex items-center justify-between border-b border-[#0F172A]/10 dark:border-white/10">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#FFED03]"></span>
                    <h3 class="font-[family-name:var(--font-display)] text-base sm:text-lg font-extrabold text-[#0F172A] dark:text-[#F8FAFC]">
                        {{ $modalMode === 'view' ? 'Project Details' : ($modalMode === 'edit' ? 'Edit Project' : 'Deploy New Project') }}
                    </h3>
                </div>
                <button type="button" wire:click="closeModal"
                    class="liquid-glass-pill w-9 h-9 rounded-full inline-flex items-center justify-center text-[#0F172A] dark:text-[#F8FAFC] cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>

            <div class="overflow-y-auto">
                @if ($modalMode === 'view')
                    <div class="grid grid-cols-1 md:grid-cols-[1fr_220px] divide-y md:divide-y-0 md:divide-x divide-[#0F172A]/10 dark:divide-white/10">
                        <div class="p-6 space-y-5">
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($sector)
                                    <span class="px-3 py-1 rounded-full bg-[#F0FEA6] text-[#14193E] text-[11px] font-bold">
                                        {{ $sector }}
                                    </span>
                                @endif
                                @if ($status)
                                    <span class="liquid-glass-pill px-3 py-1 rounded-full text-[11px] font-semibold text-[#0278C2] dark:text-[#F0FEA6]">
                                        {{ ucfirst($status) }}
                                    </span>
                                @endif
                            </div>

                            <div>
                                <h2 class="font-[family-name:var(--font-display)] text-xl font-extrabold text-[#0F172A] dark:text-[#F8FAFC] mb-2">
                                    {{ $title }}
                                </h2>
                                <p class="text-sm text-[#334155] dark:text-[#CBD5E1] leading-relaxed">{{ $brief }}</p>
                            </div>

                            <div>
                                <p class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-wider text-[#64748B] dark:text-[#94A3B8] mb-2">
                                    Tech Stack
                                </p>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($tech_stack as $t)
                                        <span class="px-3 py-1 rounded-full bg-white/65 dark:bg-white/10 border border-white/80 dark:border-white/15 text-[11px] font-medium">
                                            {{ $t }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-4 border-t border-[#0F172A]/10 dark:border-white/10 pt-4 text-xs">
                                <div>
                                    <p class="text-[#64748B] dark:text-[#94A3B8] mb-0.5">Deployment</p>
                                    <p class="font-[family-name:var(--font-mono)] font-semibold">{{ $deployment_date ?: '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-[#64748B] dark:text-[#94A3B8] mb-0.5">Sector</p>
                                    <p class="font-semibold">{{ $sector ?: '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-[#64748B] dark:text-[#94A3B8] mb-0.5">Status</p>
                                    <p class="font-semibold">{{ ucfirst($status ?: '-') }}</p>
                                </div>
                            </div>

                            @if ($documentation)
                                <div class="border-t border-[#0F172A]/10 dark:border-white/10 pt-4">
                                    <a href="{{ $documentation }}" target="_blank" rel="noreferrer"
                                        class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0278C2] dark:text-[#F0FEA6] hover:underline">
                                        <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                                        <span>Open Documentation</span>
                                    </a>
                                </div>
                            @endif
                        </div>

                        <div class="p-5 space-y-4">
                            <div class="rounded-2xl overflow-hidden border border-white/70 dark:border-white/15 aspect-video bg-white/40 dark:bg-white/5 flex items-center justify-center">
                                @if ($assetPreview)
                                    <img class="w-full h-full object-cover" src="{{ asset('storage/' . $assetPreview) }}" alt="{{ $title }}">
                                @else
                                    <span class="material-symbols-outlined text-4xl text-[#64748B]">image</span>
                                @endif
                            </div>

                            <div class="liquid-glass rounded-2xl p-3.5 space-y-2.5 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="text-[#64748B] dark:text-[#94A3B8]">Pinned</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $is_pinned ? 'bg-[#FFED03] text-[#14193E]' : 'bg-white/60 dark:bg-white/10' }}">
                                        {{ $is_pinned ? 'Yes' : 'No' }}
                                    </span>
                                </div>
                                <div class="pt-2 border-t border-[#0F172A]/10 dark:border-white/10">
                                    <p class="text-[#64748B] dark:text-[#94A3B8] mb-0.5">Created</p>
                                    <p class="font-[family-name:var(--font-mono)] text-[11px]">
                                        {{ optional(\App\Models\Project::find($editingProjectId))->created_at ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-4 flex gap-3 border-t border-[#0F172A]/10 dark:border-white/10">
                        <button type="button" wire:click="editProject({{ $editingProjectId }})"
                            class="citrus-btn-primary flex-1 py-2.5 rounded-full text-xs font-bold cursor-pointer">
                            Edit Project
                        </button>
                        <button type="button" wire:click="closeModal"
                            class="liquid-glass-pill px-5 py-2.5 rounded-full text-xs font-semibold cursor-pointer">
                            Close
                        </button>
                    </div>
                @elseif (in_array($modalMode, ['edit', 'create']))
                    <form wire:submit.prevent="save" class="p-6 space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                                    Project Title
                                </label>
                                <input wire:model="title" type="text" placeholder="e.g. AI Certificate Extractor"
                                    @if ($isReadOnly) disabled @endif class="citrus-input" />
                                @error('title') <p class="text-red-500 text-xs font-semibold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                                    Sector
                                </label>
                                <select wire:model.live="sector" @if ($isReadOnly) disabled @endif class="citrus-input">
                                    <option value="">Select Sector</option>
                                    <option value="Website">Website</option>
                                    <option value="Mobile App">Mobile App</option>
                                    <option value="AI Applications">AI Applications</option>
                                    <option value="Other">Other</option>
                                </select>
                                @if ($sector === 'Other')
                                    <input wire:model="custom_sector" type="text" placeholder="Enter custom sector..."
                                        @if ($isReadOnly) disabled @endif class="citrus-input mt-2" />
                                @endif
                                @error('sector') <p class="text-red-500 text-xs font-semibold mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="md:col-span-2">
                                <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                                    Project Brief
                                </label>
                                <textarea wire:model="brief" rows="3" placeholder="Define core objectives..."
                                    @if ($isReadOnly) disabled @endif class="citrus-input"></textarea>
                                @error('brief') <p class="text-red-500 text-xs font-semibold mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                                    Deployment Date
                                </label>
                                <input type="date" wire:model="deployment_date"
                                    @if ($isReadOnly) disabled @endif class="citrus-input" />
                                @error('deployment_date') <p class="text-red-500 text-xs font-semibold mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-2">
                                Tech Stack
                            </label>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($availableStacks as $stack)
                                    <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full cursor-pointer text-xs font-semibold border transition-all bg-white/60 dark:bg-white/10 border-white/80 dark:border-white/15 has-[:checked]:bg-[#FFED03] has-[:checked]:text-[#14193E] has-[:checked]:border-[#FFED03]">
                                        <input type="checkbox" value="{{ $stack }}" wire:model="tech_stack"
                                            @if ($isReadOnly) disabled @endif class="hidden" />
                                        <span>{{ $stack }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('tech_stack') <p class="text-red-500 text-xs font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-stretch">
                            <div class="space-y-4">
                                <div>
                                    <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                                        Visual Asset
                                    </label>
                                    @if ($assetPreview)
                                        <div class="rounded-2xl overflow-hidden border border-white/70 dark:border-white/15 mb-2">
                                            <img class="w-full h-32 object-cover" src="{{ asset('storage/' . $assetPreview) }}" alt="{{ $title ?: 'Project asset' }}">
                                        </div>
                                    @endif
                                    <label class="rounded-2xl border-2 border-dashed border-[#0278C2]/40 dark:border-white/25 p-4 text-center hover:bg-white/50 dark:hover:bg-white/5 cursor-pointer transition-colors flex flex-col items-center justify-center gap-1">
                                        <input type="file" wire:model="asset" class="hidden" @if ($isReadOnly) disabled @endif />
                                        <span class="material-symbols-outlined text-xl text-[#0278C2] dark:text-[#F0FEA6]">cloud_upload</span>
                                        <p class="text-xs font-semibold">Click to upload image</p>
                                        @if ($asset)
                                            <p class="text-[11px] break-all text-[#64748B] dark:text-[#94A3B8]">
                                                {{ $asset->getClientOriginalName() }}
                                            </p>
                                        @endif
                                    </label>
                                    @error('asset') <p class="text-red-500 text-xs font-semibold mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                                        Documentation Link
                                    </label>
                                    <input type="text" wire:model="documentation" @if ($isReadOnly) disabled @endif
                                        class="citrus-input" placeholder="https://..." />
                                    @error('documentation') <p class="text-red-500 text-xs font-semibold mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                                    Status
                                </label>
                                <div class="space-y-2">
                                    @foreach ([
                                        'active' => ['icon' => 'play_arrow', 'label' => 'Active'],
                                        'pending' => ['icon' => 'schedule', 'label' => 'Pending'],
                                        'done' => ['icon' => 'check_circle', 'label' => 'Done'],
                                    ] as $value => $opt)
                                        <label class="liquid-glass-pill flex items-center gap-2.5 px-4 py-3 rounded-2xl cursor-pointer transition-all has-[:checked]:bg-[#FFED03] has-[:checked]:text-[#14193E]">
                                            <input type="radio" wire:model="status" name="status"
                                                @if ($isReadOnly) disabled @endif value="{{ $value }}" class="hidden" />
                                            <span class="material-symbols-outlined text-[18px]">{{ $opt['icon'] }}</span>
                                            <span class="text-xs font-bold uppercase tracking-wide">{{ $opt['label'] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('status') <p class="text-red-500 text-xs font-semibold mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="pt-2 flex gap-3">
                            <button type="submit"
                                class="citrus-btn-primary flex-1 py-3 rounded-full text-xs sm:text-sm font-bold cursor-pointer">
                                {{ $modalMode === 'edit' ? 'Save Changes' : 'Confirm Deployment' }}
                            </button>
                            <button type="button" wire:click="closeModal"
                                class="liquid-glass-pill px-5 py-3 rounded-full text-xs sm:text-sm font-semibold cursor-pointer">
                                Cancel
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

@script
    <script>
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                @this.closeModal()
            }
        });
    </script>
@endscript
