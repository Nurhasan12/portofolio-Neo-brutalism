<div>
    @php($isGuest = !auth()->check())
    @php($isReadOnly = $isGuest || $modalMode === 'view')
    <x-guest-banner />
    <div class="p-4 md:p-6 space-y-4">
        <!-- Hero Header Section - Compressed -->
        <section
            class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-l-4 md:border-l-8 border-primary pl-4 md:pl-6 py-3 bg-surface-container-lowest relative overflow-hidden">
            <div class="absolute inset-0 halftone pointer-events-none"></div>
            <div class="relative z-10">
                <h2 class="text-4xl font-black uppercase mb-3 leading-none">Mission Command</h2>
                <p class="font-body-lg text-xs md:text-sm mt-1 max-w-xl text-on-surface-variant">Manage high-stakes
                    projects, deploy new initiatives, and maintain ecosystem operational excellence.</p>
            </div>
            <button
                class="relative z-10 w-full sm:w-auto px-4 py-2.5 bg-primary-container border-2 md:border-4 border-on-background shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] flex items-center justify-center gap-2 active:translate-x-1 active:translate-y-1 active:shadow-none transition-all"
                wire:click="openModal">
                <span class="material-symbols-outlined font-bold text-sm" data-icon="add">add</span>
                <span class="font-label-bold text-xs md:text-sm uppercase tracking-wider">Add Mission</span>
            </button>
        </section>

        <!-- Projects Table / Neo-Brutalist Grid -->
        <div class="neo-card p-0 overflow-hidden border-2 md:border-4 border-on-background">
            <div class="bg-on-background p-3 text-surface flex items-center justify-between flex-wrap gap-2">
                <h3 class="text-sm md:text-base font-bold uppercase tracking-wider">Active Operations</h3>
                <div class="flex gap-1.5 text-[10px] md:text-xs">
                    <span class="bg-primary px-2 py-0.5 font-bold">LIVE: {{ $activeCount }}</span>
                    <span class="bg-primary-container text-on-primary-container px-2 py-0.5 font-bold">PENDING:
                        {{ $pendingCount }}</span>
                    <span class="bg-secondary-fixed text-on-secondary-fixed px-2 py-0.5 font-bold">ARCHIVED:
                        {{ $doneCount }}</span>
                </div>
            </div>
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse min-w-[600px] md:min-w-full">
                    <thead
                        class="border-b-2 md:border-b-4 border-on-background bg-surface-container-high text-xs md:text-sm">
                        <tr>
                            <th class="p-3 font-bold uppercase tracking-wider">Project Title</th>
                            <th class="p-3 font-bold uppercase tracking-wider">Tech Stack</th>
                            <th class="p-3 font-bold uppercase tracking-wider">Deployment</th>
                            <th class="p-3 font-bold uppercase tracking-wider">Sector</th>
                            <th class="p-3 font-bold uppercase tracking-wider text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-on-background text-xs md:text-sm">
                        <!-- Row 1 -->
                        @forelse ($projects as $project)
                            <tr class="hover:bg-primary-container/10 transition-colors group">
                                <td class="p-3">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 md:w-10 md:h-10 border-2 border-on-background overflow-hidden flex-shrink-0">

                                            @if ($project->asset)
                                                <img class="w-full h-full object-cover"
                                                    src="{{ asset('storage/' . $project->asset) }}"
                                                    alt="{{ $project->title }}">
                                            @else
                                                <img class="w-full h-full object-cover"
                                                    data-alt="Futuristic server room"
                                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAT8sx_S_n3zE5GeR0JE6s70WpK9Qw8M9nTUeXnMBJEvo7cRG24CpYcw6NvPF0_q5_17NwoKc1TK32jnKda1HOXJFo4lbROoncGONdvlBmy3frAPPmLJYyjzgekKVwu3radL6wvJoXbnqhufhsS8NHTDr2jXpSoHeVUtuD9GvFiEn_IUNK4U4wHvNz1xwC64do9nLn9bgkzyaEUda67_fRWm5U2zfXqHGUVRM6EvBnhUfYnG-Lr5wyGaLDLp4L8x2CtNtQq5gf8E42s" />
                                            @endif
                                        </div>
                                        <span
                                            class="font-bold underline decoration-2 decoration-primary underline-offset-2 tracking-tight">{{ $project->title }}</span>
                                    </div>
                                </td>
                                <td class="p-3">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($project->tech_stack as $tech)
                                            <span
                                                class="px-2 py-0.5 bg-on-background text-surface text-[9px] font-bold uppercase">{{ $tech }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="p-3 font-mono text-on-surface-variant font-bold text-[11px] md:text-xs">
                                    {{ $project->deployment_date }}</td>
                                <td class="p-3">
                                    <span
                                        class="px-2 py-0.5 bg-on-background text-surface text-[9px] font-black uppercase">{{ $project->sector }}</span>
                                </td>
                                <td class="p-3 text-right">
                                    <div class="flex justify-end gap-1.5">
                                        @auth
                                            <button type="button" wire:click="togglePin({{ $project->id }})"
                                                class="p-1.5 border-2 border-on-background hover:bg-primary-container transition-all active:translate-y-0.5"
                                                title="{{ $project->is_pinned ? 'Unpin project' : 'Pin project' }}">
                                                <span class="material-symbols-outlined text-sm"
                                                    @if ($project->is_pinned) style="font-variation-settings: 'FILL' 1;" @endif
                                                    data-icon="push_pin">push_pin</span>
                                            </button>
                                        @else
                                            <button
                                                class="p-1.5 border-2 border-on-background opacity-50 cursor-not-allowed"
                                                disabled aria-disabled="true">
                                                <span class="material-symbols-outlined text-sm"
                                                    data-icon="push_pin">push_pin</span>
                                            </button>
                                        @endauth
                                        <button type="button" wire:click="viewProject({{ $project->id }})"
                                            class="p-1.5 border-2 border-on-background hover:bg-primary transition-all active:translate-y-0.5">
                                            <span class="material-symbols-outlined text-sm"
                                                data-icon="visibility">visibility</span>
                                        </button>
                                        @auth
                                            <button type="button" wire:click="editProject({{ $project->id }})"
                                                class="p-1.5 border-2 border-on-background hover:bg-secondary-fixed transition-all active:translate-y-0.5">
                                                <span class="material-symbols-outlined text-sm" data-icon="edit">edit</span>
                                            </button>
                                            <button type="button"
                                                onclick="return portfolioConfirmLivewireAction(event, { title: 'Delete Project', text: 'Are you sure you want to delete this project?', confirmText: 'Yes, delete it' }, 'deleteProject', {{ $project->id }})"
                                                class="p-1.5 border-2 border-on-background hover:bg-error hover:text-on-error transition-all active:translate-y-0.5"><span
                                                    class="material-symbols-outlined text-sm"
                                                    data-icon="delete">delete</span></button>
                                        @else
                                            <button
                                                class="p-1.5 border-2 border-on-background opacity-50 cursor-not-allowed"
                                                disabled aria-disabled="true"><span
                                                    class="material-symbols-outlined text-sm"
                                                    data-icon="edit">edit</span></button>
                                            <button type="button"
                                                class="p-1.5 border-2 border-on-background opacity-50 cursor-not-allowed"
                                                disabled aria-disabled="true"><span
                                                    class="material-symbols-outlined text-sm"
                                                    data-icon="delete">delete</span></button>
                                        @endauth
                                    </div>
                                </td>
                            </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Dashboard Stats Overlay (Asymmetrical but Compacter) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="neo-card p-4 bg-primary-container flex flex-col justify-between border-2 border-on-background">
                <span class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Success Rate</span>
                <span class="text-3xl font-black text-primary my-1">98.4%</span>
                <div
                    class="border-t-2 border-on-background pt-2 mt-2 flex items-center justify-between text-xs font-bold">
                    <span>Global Benchmarks</span>
                    <span class="material-symbols-outlined text-sm" data-icon="trending_up">trending_up</span>
                </div>
            </div>
            <div
                class="neo-card p-4 md:col-span-2 relative overflow-hidden flex items-center justify-center border-2 border-on-background min-h-[80px]">
                <div class="absolute inset-0 halftone opacity-10"></div>
                <div class="text-center relative z-10">
                    <h4 class="text-xs md:text-sm font-bold uppercase italic">"Execution is the only currency that
                        matters."</h4>
                    <p class="text-[10px] font-bold mt-1 text-on-surface-variant">— CHRONICLE OPS MANUAL v.4</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Add New Mission - Highly Optimized for Layout and Screens -->
    <!-- Modal -->
    <div class="fixed inset-0 z-[60] items-center justify-center p-4 md:p-8 bg-on-background/60 backdrop-blur-sm transition-all"
        style="display: {{ $showModal ? 'flex' : 'none' }}; pointer-events: {{ $showModal ? 'auto' : 'none' }}">
        <div
            class="neo-card w-full max-w-2xl bg-surface relative overflow-hidden flex flex-col max-h-[85vh] border-4 border-on-background shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]">

            <!-- Header -->
            <div
                class="bg-primary-container border-b-2 md:border-b-4 border-on-background p-4 flex justify-between items-center">
                <h3 class="text-base md:text-lg font-black uppercase tracking-tight">
                    {{ $modalMode === 'view' ? 'Project Details' : ($modalMode === 'edit' ? 'Edit Project' : 'Deploy New Project') }}
                </h3>

                <button type="button" wire:click="closeModal" class="hover:rotate-90 transition-transform">

                    <span class="material-symbols-outlined text-2xl" data-icon="close">
                        close
                    </span>
                </button>
            </div>

            <div class="overflow-y-auto">

                {{-- ═══════════════════════════════════════════════════
         VIEW MODE — Detail card only
    ═══════════════════════════════════════════════════ --}}
                @if ($modalMode === 'view')
                    <div
                        class="grid grid-cols-1 md:grid-cols-[1fr_200px] divide-y md:divide-y-0 md:divide-x divide-on-background/20">

                        {{-- Left: Main Info --}}
                        <div class="p-6 flex flex-col gap-5">

                            {{-- Badges --}}
                            <div class="flex items-center gap-2">
                                @if ($sector)
                                    <span
                                        class="px-3 py-0.5 rounded-full bg-error/10 text-error text-[11px] font-medium">
                                        {{ $sector }}
                                    </span>
                                @endif
                                @if ($status)
                                    <span
                                        class="px-3 py-0.5 rounded-full bg-primary/10 text-primary text-[11px] font-medium">
                                        {{ ucfirst($status) }}
                                    </span>
                                @endif
                            </div>

                            {{-- Title & Brief --}}
                            <div>
                                <h2 class="text-xl font-bold text-on-surface leading-snug mb-2">{{ $title }}
                                </h2>
                                <p class="text-sm text-on-surface-variant leading-relaxed">{{ $brief }}</p>
                            </div>

                            {{-- Tech Stack --}}
                            <div>
                                <p
                                    class="text-[10px] font-medium uppercase tracking-widest text-on-surface-variant mb-2">
                                    Tech Stack</p>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($tech_stack as $t)
                                        <span
                                            class="px-2.5 py-0.5 bg-surface-container text-on-surface-variant text-[11px] font-medium rounded-md">
                                            {{ $t }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Meta --}}
                            <div class="grid grid-cols-3 gap-4 border-t border-on-background/10 pt-5">
                                <div>
                                    <p class="text-[10px] text-on-surface-variant mb-1 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm">calendar_today</span>
                                        Deployment
                                    </p>
                                    <p class="text-sm font-mono font-medium text-on-surface">
                                        {{ $deployment_date ?: '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-on-surface-variant mb-1 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm">domain</span>
                                        Sector
                                    </p>
                                    <p class="text-sm font-medium text-on-surface">{{ $sector ?: '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-on-surface-variant mb-1 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm">pulse_alert</span>
                                        Status
                                    </p>
                                    <p class="text-sm font-medium text-on-surface">{{ ucfirst($status ?: '-') }}</p>
                                </div>
                            </div>

                            {{-- Documentation --}}
                            @if ($documentation)
                                <div class="border-t border-on-background/10 pt-4">
                                    <p
                                        class="text-[10px] font-medium uppercase tracking-widest text-on-surface-variant mb-2">
                                        Documentation</p>
                                    <a href="{{ $documentation }}" target="_blank"
                                        class="inline-flex items-center gap-1.5 text-sm font-medium text-primary hover:underline">
                                        <span class="material-symbols-outlined text-sm">open_in_new</span>
                                        Open documentation
                                    </a>
                                </div>
                            @endif

                        </div>

                        {{-- Right: Sidebar --}}
                        <div class="p-5 flex flex-col gap-4">

                            {{-- Asset Preview --}}
                            <div
                                class="rounded-lg overflow-hidden border border-on-background/10 aspect-video bg-surface-container flex items-center justify-center">
                                @if ($assetPreview)
                                    <img class="w-full h-full object-cover"
                                        src="{{ asset('storage/' . $assetPreview) }}" alt="{{ $title }}">
                                @else
                                    <span
                                        class="material-symbols-outlined text-4xl text-on-surface-variant/40">image</span>
                                @endif
                            </div>

                            {{-- Meta Box --}}
                            <div class="border border-on-background/10 rounded-lg p-3 flex flex-col gap-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-[11px] text-on-surface-variant flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm">push_pin</span>
                                        Pinned
                                    </span>
                                    @if ($is_pinned)
                                        <span
                                            class="px-2 py-0.5 rounded-full bg-primary/10 text-primary text-[11px] font-medium">Yes</span>
                                    @else
                                        <span
                                            class="px-2 py-0.5 rounded-full bg-on-background/5 text-on-surface-variant text-[11px] font-medium">No</span>
                                    @endif
                                </div>
                                <div class="border-t border-on-background/10 pt-3">
                                    <p class="text-[11px] text-on-surface-variant flex items-center gap-1 mb-1">
                                        <span class="material-symbols-outlined text-sm">schedule</span>
                                        Created
                                    </p>
                                    <p class="text-xs font-mono font-medium text-on-surface-variant">
                                        {{ optional(\App\Models\Project::find($editingProjectId))->created_at ?? '-' }}
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- View Actions --}}
                    <div class="px-6 pb-6 flex gap-3 border-t border-on-background/10 pt-4">
                        @auth
                            <button type="button" wire:click="editProject({{ $editingProjectId }})"
                                class="flex-1 py-3 bg-primary-container border-2 border-on-background shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] text-xs md:text-sm font-bold uppercase active:translate-x-0.5 active:translate-y-0.5 active:shadow-none transition-all {{ $isGuest ? 'opacity-50 cursor-not-allowed' : '' }}"
                                @if ($isGuest) disabled aria-disabled="true" @endif>
                                Edit Project
                            </button>
                        @endauth
                        <button type="button" wire:click="closeModal"
                            class="px-4 py-3 border-2 border-on-background text-xs md:text-sm font-bold uppercase hover:bg-error hover:text-on-error transition-all">
                            Close
                        </button>
                    </div>

                    {{-- ═══════════════════════════════════════════════════
         EDIT / CREATE MODE — Form only
    ═══════════════════════════════════════════════════ --}}
                @elseif (in_array($modalMode, ['edit', 'create']))
                    <form wire:submit.prevent="save" class="p-4 md:p-6 space-y-4">

                        {{-- Title + Sector --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-xs font-bold uppercase">Project Title</label>
                                <input wire:model="title" type="text" placeholder="e.g. Operation Darkstar"
                                    @if ($isReadOnly) disabled @endif
                                    class="w-full p-2.5 border-2 border-on-background focus:bg-primary-container/10 text-xs md:text-sm">
                                @error('title')
                                    <p class="text-red-500 text-xs font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs font-bold uppercase">Sector</label>
                                <select wire:model.live="sector" @if ($isReadOnly) disabled @endif
                                    class="w-full p-2.5 border-2 border-on-background text-xs md:text-sm bg-surface">
                                    <option value="">Select Sector</option>
                                    <option value="Website">Website</option>
                                    <option value="Mobile App">Mobile App</option>
                                    <option value="AI Applications">AI Applications</option>
                                    <option value="Other">Other</option>
                                </select>
                                @if ($sector === 'Other')
                                    <input wire:model="custom_sector" type="text"
                                        placeholder="Enter custom sector..."
                                        @if ($isReadOnly) disabled @endif
                                        class="w-full p-2.5 border-2 border-on-background focus:bg-primary-container/10 text-xs md:text-sm mt-2">
                                @endif
                                @error('sector')
                                    <p class="text-red-500 text-xs font-bold">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Brief + Deployment Date --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="md:col-span-2 space-y-1">
                                <label class="text-xs font-bold uppercase">Project Brief</label>
                                <textarea wire:model="brief" rows="3" placeholder="Define core objectives..."
                                    @if ($isReadOnly) disabled @endif
                                    class="w-full p-2.5 border-2 border-on-background text-xs md:text-sm"></textarea>
                                @error('brief')
                                    <p class="text-red-500 text-xs font-bold">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="space-y-1">
                                <label class="text-xs font-bold uppercase">Deployment Date</label>
                                <input type="date" wire:model="deployment_date"
                                    @if ($isReadOnly) disabled @endif
                                    class="w-full p-2.5 border-2 border-on-background text-xs md:text-sm bg-surface">
                                @error('deployment_date')
                                    <p class="text-red-500 text-xs font-bold">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Tech Stack --}}
                        <div class="space-y-2">
                            <label class="text-xs font-bold uppercase block">Tech Stack Deployment</label>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($availableStacks as $stack)
                                    <label
                                        class="flex items-center gap-1.5 px-2.5 py-1 border-2 border-on-background cursor-pointer hover:bg-primary-container text-xs font-bold has-[:checked]:bg-primary-container transition-colors">
                                        <input type="checkbox" value="{{ $stack }}" wire:model="tech_stack"
                                            @if ($isReadOnly) disabled @endif class="hidden">
                                        <span>{{ $stack }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('tech_stack')
                                <p class="text-red-500 text-xs font-bold">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Upload + Documentation + Status --}}
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-stretch">

                            {{-- Kiri: Upload & Documentation --}}
                            <div class="flex flex-col gap-4">
                                <div class="flex-1 flex flex-col space-y-1">
                                    <label class="text-xs font-bold uppercase">Visual Asset</label>
                                    @if ($assetPreview)
                                        <div
                                            class="border-2 border-on-background overflow-hidden bg-surface-container-lowest">
                                            <img class="w-full h-36 object-cover"
                                                src="{{ asset('storage/' . $assetPreview) }}"
                                                alt="{{ $title ?: 'Project asset' }}">
                                        </div>
                                    @endif
                                    <label
                                        class="flex-1 min-h-[100px] border-2 border-dashed border-on-background p-3 text-center hover:bg-surface-container-high cursor-pointer transition-colors flex flex-col items-center justify-center gap-1">
                                        <input type="file" wire:model="asset" class="hidden"
                                            @if ($isReadOnly) disabled @endif>
                                        <span class="material-symbols-outlined text-xl">cloud_upload</span>
                                        <p class="text-[10px] font-bold">CLICK TO UPLOAD</p>
                                        @if ($asset)
                                            <p class="text-[10px] break-all text-on-surface-variant mt-1">
                                                {{ $asset->getClientOriginalName() }}
                                            </p>
                                        @endif
                                    </label>
                                    @error('asset')
                                        <p class="text-red-500 text-xs font-bold">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex-1 flex flex-col space-y-1">
                                    <label class="text-xs font-bold uppercase">Documentation Link / Note</label>
                                    <div
                                        class="flex-1 min-h-[44px] flex items-center border-2 border-on-background bg-transparent px-3">
                                        <span
                                            class="material-symbols-outlined text-sm text-on-surface-variant mr-2">link</span>
                                        <input type="text" wire:model="documentation"
                                            @if ($isReadOnly) disabled @endif
                                            class="w-full border-0 bg-transparent text-xs outline-none focus:ring-0 p-0"
                                            placeholder="Enter documentation URL or note">
                                    </div>
                                    @error('documentation')
                                        <p class="text-red-500 text-xs font-bold">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- Kanan: Status --}}
                            <div class="flex flex-col space-y-1">
                                <label class="text-xs font-bold uppercase">Status</label>
                                <div
                                    class="flex flex-col border-2 border-on-background divide-y-2 divide-on-background h-full">
                                    @foreach ([
        'active' => ['icon' => 'play_arrow', 'label' => 'Active'],
        'pending' => ['icon' => 'schedule', 'label' => 'Pending'],
        'done' => ['icon' => 'check_circle', 'label' => 'Done'],
    ] as $value => $opt)
                                        <label
                                            class="flex items-center gap-1.5 px-3 flex-1 min-h-[48px] cursor-pointer transition-colors has-[:checked]:bg-on-background has-[:checked]:text-surface hover:bg-surface-container-high">
                                            <input type="radio" wire:model="status" name="status"
                                                @if ($isReadOnly) disabled @endif
                                                value="{{ $value }}" class="hidden">
                                            <span class="material-symbols-outlined text-sm">{{ $opt['icon'] }}</span>
                                            <span class="text-[10px] font-bold uppercase">{{ $opt['label'] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('status')
                                    <p class="text-red-500 text-xs font-bold">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Form Actions --}}
                        <div class="pt-2 flex gap-3">
                            <button type="submit"
                                class="flex-1 py-3 bg-primary-container border-2 border-on-background shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] text-xs md:text-sm font-bold uppercase active:translate-x-0.5 active:translate-y-0.5 active:shadow-none transition-all {{ $isReadOnly ? 'opacity-50 cursor-not-allowed' : '' }}"
                                @if ($isReadOnly) disabled aria-disabled="true" @endif>
                                {{ $modalMode === 'edit' ? 'Save Changes' : 'Confirm Deployment' }}
                            </button>
                            <button type="button" wire:click="closeModal"
                                class="px-4 py-3 border-2 border-on-background text-xs md:text-sm font-bold uppercase hover:bg-error hover:text-on-error transition-all">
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

        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateX(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('tbody tr').forEach((tr, i) => {
            tr.style.opacity = '0';
            tr.style.transform = `translateX(${i * 20}px)`;
            tr.style.transition = 'all 0.4s ease-out';

            observer.observe(tr);
        });
    </script>
@endscript
