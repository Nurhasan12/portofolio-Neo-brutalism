<div class="p-4 sm:p-6 space-y-6 max-w-7xl mx-auto">
    {{-- Header --}}
    <header class="liquid-glass-elevated rounded-[28px] p-6 sm:p-7">
        <p class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.18em] text-[#0278C2] dark:text-[#F0FEA6] mb-1.5">
            DEPLOYMENT RECORDS
        </p>
        <h2 class="font-[family-name:var(--font-display)] text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
            Professional Experience
        </h2>
        <p class="text-xs sm:text-sm text-[#475569] dark:text-[#94A3B8] mt-1 max-w-2xl">
            Manage chronological engineering roles, responsibilities, and supporting certificates.
        </p>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left Form --}}
        <aside class="lg:col-span-5 liquid-glass-elevated rounded-[26px] p-6 lg:sticky lg:top-24">
            <div class="flex items-center gap-2.5 mb-5">
                <span class="w-8 h-8 rounded-xl bg-[#FFED03] text-[#14193E] inline-flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">add_box</span>
                </span>
                <h3 class="font-[family-name:var(--font-display)] text-base font-bold text-[#0F172A] dark:text-[#F8FAFC]">
                    Add Experience
                </h3>
            </div>

            <form wire:submit.prevent="save" class="space-y-4">
                <div>
                    <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                        Company Name
                    </label>
                    <input type="text" wire:model.defer="company_name" placeholder="e.g. PT Nihon Seiki Indonesia" class="citrus-input" />
                    @error('company_name') <p class="mt-1 text-xs font-semibold text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                        Position
                    </label>
                    <input type="text" wire:model.defer="position" placeholder="e.g. Full Stack Developer" class="citrus-input" />
                    @error('position') <p class="mt-1 text-xs font-semibold text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                        Status
                    </label>
                    <input type="text" wire:model.defer="status" placeholder="e.g. Active / Internship / Full-time" class="citrus-input" />
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                            Start Date
                        </label>
                        <input type="date" wire:model.defer="start_date" class="citrus-input" />
                        @error('start_date') <p class="mt-1 text-xs font-semibold text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                            End Date
                        </label>
                        <input type="date" wire:model.defer="end_date" class="citrus-input" />
                        @error('end_date') <p class="mt-1 text-xs font-semibold text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                        Description Points
                    </label>
                    <div class="space-y-2">
                        @for ($index = 0; $index < 5; $index++)
                            <input type="text" wire:model.defer="description.{{ $index }}"
                                placeholder="Key achievement or responsibility {{ $index + 1 }}"
                                class="citrus-input text-xs" />
                            @error('description.' . $index)
                                <p class="mt-1 text-xs font-semibold text-red-500">{{ $message }}</p>
                            @enderror
                        @endfor
                    </div>
                </div>

                <div>
                    <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                        Certificate Asset
                    </label>
                    <input type="file" wire:model="asset" accept=".pdf,image/*"
                        class="citrus-input text-xs file:mr-3 file:py-1 file:px-3 file:rounded-full file:border-0 file:bg-[#2B3378] file:text-white dark:file:bg-[#FFED03] dark:file:text-[#14193E] file:text-xs file:font-semibold" />
                    @error('asset') <p class="mt-1 text-xs font-semibold text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" class="citrus-btn-primary flex-1 py-3 rounded-full text-xs font-bold cursor-pointer">
                        Save Entry
                    </button>
                    <button type="button" wire:click="resetForm"
                        class="liquid-glass-pill px-5 py-3 rounded-full text-xs font-semibold cursor-pointer">
                        Reset
                    </button>
                </div>
            </form>
        </aside>

        {{-- Right List --}}
        <section class="lg:col-span-7 space-y-5">
            @forelse ($experiences as $experience)
                @php
                    $descriptionItems = collect($experience->description ?? [])
                        ->filter(fn($item) => filled($item))
                        ->values();
                    $isActive = Str::lower((string) $experience->status) === 'active';
                @endphp

                <article class="liquid-glass rounded-[26px] p-6 space-y-4 transition-all duration-300 hover:-translate-y-0.5">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="font-[family-name:var(--font-display)] text-lg font-bold text-[#0F172A] dark:text-[#F8FAFC]">
                                    {{ $experience->company_name }}
                                </h4>
                                @if ($experience->status)
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $isActive
                                        ? 'bg-[#FFED03] text-[#14193E]'
                                        : 'bg-[#F0FEA6] dark:bg-[#F0FEA6]/15 text-[#14193E] dark:text-[#F0FEA6]' }}">
                                        {{ $experience->status }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-sm font-semibold text-[#0278C2] dark:text-[#F0FEA6] mt-0.5">
                                {{ $experience->position }}
                            </p>
                        </div>

                        <span class="liquid-glass-pill inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-medium text-[#334155] dark:text-[#CBD5E1] shrink-0">
                            <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                            {{ $experience->start_date?->format('M Y') }} — {{ $experience->end_date ? $experience->end_date->format('M Y') : 'Present' }}
                        </span>
                    </div>

                    @if ($descriptionItems->isNotEmpty())
                        <ul class="space-y-2 text-xs sm:text-sm text-[#334155] dark:text-[#CBD5E1]">
                            @foreach ($descriptionItems as $point)
                                <li class="flex gap-2.5 items-start">
                                    <span class="text-[#0278C2] dark:text-[#F0FEA6] font-bold shrink-0">—</span>
                                    <span class="leading-relaxed">{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if ($experience->certificate_path)
                        <div class="pt-3 border-t border-[#0F172A]/10 dark:border-white/10">
                            <a href="{{ asset('storage/' . $experience->certificate_path) }}" target="_blank" rel="noreferrer"
                                class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0278C2] dark:text-[#F0FEA6] hover:underline">
                                <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                                <span>Verify Professional Certificate</span>
                            </a>
                        </div>
                    @endif
                </article>
            @empty
                <div class="liquid-glass rounded-[24px] py-12 text-center">
                    <span class="material-symbols-outlined text-3xl text-[#64748B] mb-2 block">history_edu</span>
                    <p class="text-xs font-medium text-[#64748B] dark:text-[#94A3B8]">No experience records populated yet.</p>
                </div>
            @endforelse
        </section>
    </div>
</div>
