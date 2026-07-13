<div class="relative min-h-screen bg-surface-container-lowest text-on-surface">
    @php
        $isGuest = !auth()->check();
    @endphp

    <x-guest-banner />

    <main class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        <header class="flex flex-col gap-2 pb-6 border-b border-on-background/5">
            <div class="flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                <h2 class="text-xs font-semibold uppercase tracking-widest text-on-surface-variant">Deployment Records
                </h2>
            </div>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-on-surface">Professional Experience</h1>
            <p class="text-sm max-w-2xl text-on-surface-variant/80 leading-relaxed mt-1">
                A chronological audit of technical engineering roles and professional milestones.
            </p>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            @auth
                <aside
                    class="col-span-12 lg:col-span-5 bg-surface rounded-2xl border border-on-background/5 shadow-sm p-6 lg:sticky lg:top-8 {{ $isGuest ? 'opacity-50 pointer-events-none' : '' }}"
                    @if ($isGuest) aria-disabled="true" @endif>

                    <div class="flex items-center gap-2.5 mb-6">
                        <span class="material-symbols-outlined text-xl text-primary">add_box</span>
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-on-surface-variant">Add Experience
                        </h3>
                    </div>

                    <form wire:submit.prevent="save" class="space-y-4">
                        <div class="space-y-1">
                            <label
                                class="block text-[11px] font-medium uppercase tracking-wider text-on-surface-variant">Company
                                Name</label>
                            <input type="text" wire:model.defer="company_name"
                                placeholder="e.g. PT Nihon Seiki Indonesia"
                                class="w-full bg-surface-container-low rounded-xl border border-on-background/10 px-3.5 py-2.5 text-sm outline-none transition-all focus:border-primary focus:bg-surface" />
                            @error('company_name')
                                <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1">
                            <label
                                class="block text-[11px] font-medium uppercase tracking-wider text-on-surface-variant">Position</label>
                            <input type="text" wire:model.defer="position" placeholder="e.g. Full Stack Developer"
                                class="w-full bg-surface-container-low rounded-xl border border-on-background/10 px-3.5 py-2.5 text-sm outline-none transition-all focus:border-primary focus:bg-surface" />
                            @error('position')
                                <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1">
                            <label
                                class="block text-[11px] font-medium uppercase tracking-wider text-on-surface-variant">Status</label>
                            <input type="text" wire:model.defer="status" placeholder="e.g. Internship / Full-time"
                                class="w-full bg-surface-container-low rounded-xl border border-on-background/10 px-3.5 py-2.5 text-sm outline-none transition-all focus:border-primary focus:bg-surface" />
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label
                                    class="block text-[11px] font-medium uppercase tracking-wider text-on-surface-variant">Start
                                    Date</label>
                                <input type="date" wire:model.defer="start_date"
                                    class="w-full bg-surface-container-low rounded-xl border border-on-background/10 px-3.5 py-2.5 text-sm outline-none transition-all focus:border-primary focus:bg-surface" />
                                @error('start_date')
                                    <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-1">
                                <label
                                    class="block text-[11px] font-medium uppercase tracking-wider text-on-surface-variant">End
                                    Date</label>
                                <input type="date" wire:model.defer="end_date"
                                    class="w-full bg-surface-container-low rounded-xl border border-on-background/10 px-3.5 py-2.5 text-sm outline-none transition-all focus:border-primary focus:bg-surface" />
                                @error('end_date')
                                    <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label
                                class="block text-[11px] font-medium uppercase tracking-wider text-on-surface-variant">Description
                                Points</label>
                            <div class="space-y-2">
                                @for ($index = 0; $index < 5; $index++)
                                    <input type="text" wire:model.defer="description.{{ $index }}"
                                        placeholder="Key achievement or responsibility {{ $index + 1 }}"
                                        class="w-full bg-surface-container-low rounded-xl border border-on-background/10 px-3.5 py-2 text-sm outline-none transition-all focus:border-primary focus:bg-surface" />
                                    @error('description.' . $index)
                                        <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p>
                                    @enderror
                                @endfor
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label
                                class="block text-[11px] font-medium uppercase tracking-wider text-on-surface-variant">Certificate
                                Asset</label>
                            <input type="file" wire:model="asset"
                                class="w-full bg-surface-container-low rounded-xl border border-on-background/10 px-3.5 py-2 text-sm outline-none text-on-surface-variant file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:bg-primary/10 file:text-primary file:text-xs file:font-semibold"
                                accept=".pdf,image/*" />
                            @error('asset')
                                <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-3 pt-4">
                            <button type="submit"
                                class="flex-1 bg-primary text-white rounded-xl py-3 text-xs font-semibold uppercase tracking-wider hover:bg-primary/90 transition-all shadow-sm">
                                Save Entry
                            </button>
                            <button type="button" wire:click="resetForm"
                                class="px-4 bg-surface rounded-xl border border-on-background/15 py-3 text-xs font-semibold uppercase tracking-wider text-on-surface-variant hover:bg-surface-container-low transition-all">
                                Reset
                            </button>
                        </div>
                    </form>
                </aside>
            @endauth
            <!-- SECTION: LIST EXPERIENCE (Otomatis melebar penuh jika form disembunyikan) -->
            <section class="col-span-12 {{ auth()->check() ? 'lg:col-span-7' : 'max-w-4xl mx-auto w-full' }} space-y-6">
                @forelse ($experiences as $experience)
                    @php
                        $descriptionItems = collect($experience->description ?? [])
                            ->filter(fn($item) => filled($item))
                            ->values();
                    @endphp

                    <article class="group experience-item transition-all duration-300">
                        <!-- Card Body Content -->
                        <div
                            class="bg-surface rounded-2xl border border-on-background/5 shadow-sm p-6 group-hover:shadow-md transition-all duration-300">

                            <!-- Headline Row: Company, Position & Floating Date -->
                            <div
                                class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2 mb-4 relative">

                                <!-- Left Side: Company & Position -->
                                <div class="space-y-0.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h4 class="text-lg font-semibold text-on-surface tracking-tight">
                                            {{ $experience->company_name }}
                                        </h4>
                                        @if ($experience->status)
                                            <span
                                                class="px-2 py-0.5 bg-primary/5 text-primary text-[9px] font-medium uppercase tracking-wide rounded-md">
                                                {{ $experience->status }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-sm font-medium text-primary">{{ $experience->position }}</p>
                                </div>

                                <!-- Right Side: Clean Minimalist Date Badge (Pojok Kanan Atas) -->
                                <div class="sm:text-right shrink-0 pt-0.5">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-surface-container text-on-surface-variant text-[11px] font-medium tracking-wide rounded-md border border-on-background/[0.03]">
                                        <span class="material-symbols-outlined text-xs opacity-60">calendar_today</span>
                                        {{ $experience->start_date?->format('M Y') }} —
                                        {{ $experience->end_date ? $experience->end_date->format('M Y') : 'Present' }}
                                    </span>
                                </div>

                            </div>

                            <!-- Bullet Points Box -->
                            @if ($descriptionItems->isNotEmpty())
                                <div class="space-y-2.5 my-4">
                                    <ul class="space-y-2">
                                        @foreach ($descriptionItems as $point)
                                            <li class="flex gap-3 items-start">
                                                <span
                                                    class="material-symbols-outlined text-sm text-primary/60 mt-0.5 shrink-0">radio_button_checked</span>
                                                <p class="text-sm text-on-surface-variant/90 leading-relaxed m-0">
                                                    {{ $point }}
                                                </p>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!-- Certificate Action Link -->
                            @if ($experience->certificate_path)
                                <div class="pt-2 border-t border-on-background/[0.04] mt-4">
                                    <a href="{{ asset('storage/' . $experience->certificate_path) }}" target="_blank"
                                        rel="noreferrer"
                                        class="inline-flex items-center gap-1.5 text-xs font-medium text-primary hover:underline">
                                        <span class="material-symbols-outlined text-sm">open_in_new</span>
                                        Verify Professional Certificate
                                    </a>
                                </div>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="py-12 bg-surface rounded-2xl border border-dashed border-on-background/10 text-center">
                        <span
                            class="material-symbols-outlined text-3xl text-on-surface-variant/20 mb-2 block">history_edu</span>
                        <p class="text-xs font-medium text-on-surface-variant/60">No experience records populated yet.
                        </p>
                    </div>
                @endforelse
            </section>
        </div>
    </main>
</div>
