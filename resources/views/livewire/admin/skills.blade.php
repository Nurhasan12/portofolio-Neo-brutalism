<div class="p-4 sm:p-6 space-y-6 max-w-7xl mx-auto">
    {{-- Header --}}
    <section class="liquid-glass-elevated rounded-[28px] p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.18em] text-[#0278C2] dark:text-[#F0FEA6] mb-1.5">
                TECHNICAL INVENTORY
            </p>
            <h2 class="font-[family-name:var(--font-display)] text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
                Skills Stack
            </h2>
            <p class="text-xs sm:text-sm text-[#475569] dark:text-[#94A3B8] mt-1">
                Manage and categorize technical skills displayed across your landing page.
            </p>
        </div>

        <span class="px-3.5 py-1.5 rounded-full bg-[#F0FEA6] dark:bg-[#F0FEA6]/15 text-[#14193E] dark:text-[#F0FEA6] font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider w-fit">
            ● System Optimal
        </span>
    </section>

    {{-- Stats Row --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="liquid-glass rounded-[22px] p-5 flex items-center justify-between">
            <div>
                <p class="font-[family-name:var(--font-mono)] text-[10px] uppercase tracking-wider text-[#64748B] dark:text-[#94A3B8]">
                    Total Skills
                </p>
                <p class="font-[family-name:var(--font-display)] text-2xl font-extrabold mt-1">{{ $skills->count() }}</p>
            </div>
            <span class="material-symbols-outlined text-2xl text-[#FFED03]">bolt</span>
        </div>

        <div class="liquid-glass rounded-[22px] p-5 flex items-center justify-between">
            <div>
                <p class="font-[family-name:var(--font-mono)] text-[10px] uppercase tracking-wider text-[#64748B] dark:text-[#94A3B8]">
                    Categories
                </p>
                <p class="font-[family-name:var(--font-display)] text-2xl font-extrabold mt-1">{{ count($categories) }}</p>
            </div>
            <span class="material-symbols-outlined text-2xl text-[#0278C2]">layers</span>
        </div>

        <div class="liquid-glass rounded-[22px] p-5 flex items-center justify-between">
            <div>
                <p class="font-[family-name:var(--font-mono)] text-[10px] uppercase tracking-wider text-[#64748B] dark:text-[#94A3B8]">
                    Mode
                </p>
                <p class="font-[family-name:var(--font-display)] text-2xl font-extrabold mt-1">Live Sync</p>
            </div>
            <span class="material-symbols-outlined text-2xl text-[#0278C2] dark:text-[#F0FEA6]">trending_up</span>
        </div>
    </section>

    {{-- Main Split: Add Skill + Skill Library --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-5 liquid-glass-elevated rounded-[26px] p-6">
            <div class="flex items-center justify-between gap-2.5 mb-5">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-[#FFED03] text-[#14193E] inline-flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">{{ $editingSkillId ? 'edit' : 'token' }}</span>
                    </span>
                    <h3 class="font-[family-name:var(--font-display)] text-base font-bold text-[#0F172A] dark:text-[#F8FAFC]">
                        {{ $editingSkillId ? 'Edit Skill' : 'Add Skill' }}
                    </h3>
                </div>

                @if ($editingSkillId)
                    <button type="button" wire:click="resetForm"
                        class="liquid-glass-pill px-3 py-1 rounded-full text-[11px] font-semibold text-[#334155] dark:text-[#CBD5E1] cursor-pointer">
                        Cancel
                    </button>
                @endif
            </div>

            <form wire:submit.prevent="save" class="space-y-4">
                <div>
                    <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                        Skill Name
                    </label>
                    <input type="text" wire:model.defer="name" placeholder="e.g. Laravel 13" class="citrus-input" />
                    @error('name') <p class="mt-1 text-xs font-semibold text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                        Category
                    </label>
                    <select wire:model.defer="category" class="citrus-input">
                        @foreach ($categories as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('category') <p class="mt-1 text-xs font-semibold text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1.5">
                        Skill Logo (Optional)
                    </label>

                    <div class="flex items-center gap-3.5">
                        <div class="w-14 h-14 rounded-[16px] bg-white/95 border border-white shadow-sm flex items-center justify-center p-2 shrink-0 overflow-hidden">
                            @if ($logo && method_exists($logo, 'isPreviewable') && $logo->isPreviewable())
                                <img src="{{ $logo->temporaryUrl() }}" alt="Preview skill logo" class="w-9 h-9 object-contain" />
                            @elseif ($existingLogo)
                                <img src="{{ asset('storage/' . $existingLogo) }}" alt="Current skill logo" class="w-9 h-9 object-contain" />
                            @else
                                <span class="w-9 h-9 rounded-[10px] bg-gradient-to-br from-[#2B3378] to-[#0278C2] text-white inline-flex items-center justify-center font-[family-name:var(--font-display)] text-xs font-extrabold">
                                    {{ \App\Models\Skill::monogramFor(filled($name) ? $name : 'SK') }}
                                </span>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0 space-y-1.5">
                            <input type="file" wire:model="logo" accept=".png,.jpg,.jpeg,.webp,.svg"
                                class="block w-full text-xs text-[#475569] dark:text-[#CBD5E1] file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#2B3378] file:text-white dark:file:bg-[#FFED03] dark:file:text-[#14193E] hover:file:opacity-90 cursor-pointer" />
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="text-[11px] text-[#64748B] dark:text-[#94A3B8]">
                                    PNG, JPG, WEBP, SVG (max 1MB)
                                </span>
                                @if ($logo || $existingLogo)
                                    <button type="button" wire:click="removeCurrentLogo"
                                        class="text-[11px] font-semibold text-red-500 hover:underline cursor-pointer">
                                        Remove logo
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div wire:loading wire:target="logo" class="mt-1.5 text-[11px] font-medium text-[#0278C2] dark:text-[#F0FEA6]">
                        Uploading logo preview...
                    </div>
                    @error('logo') <p class="mt-1 text-xs font-semibold text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3 pt-1">
                    <button type="submit" class="citrus-btn-primary flex-1 py-2.5 rounded-full text-xs font-bold cursor-pointer">
                        {{ $editingSkillId ? 'Update Skill' : 'Add Skill' }}
                    </button>
                    <button type="button" wire:click="resetForm"
                        class="liquid-glass-pill px-5 py-2.5 rounded-full text-xs font-semibold cursor-pointer">
                        Reset
                    </button>
                </div>
            </form>
        </div>

        <div class="lg:col-span-7 liquid-glass rounded-[26px] p-6 space-y-5">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-[#2B3378] text-white inline-flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">database</span>
                </span>
                <h3 class="font-[family-name:var(--font-display)] text-base font-bold text-[#0F172A] dark:text-[#F8FAFC]">
                    Skill Library
                </h3>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                @foreach ($categories as $categoryKey => $categoryLabel)
                    @php
                        $categorySkills = $skills->where('category', $categoryKey);
                    @endphp

                    <div class="rounded-2xl bg-white/50 dark:bg-white/5 border border-white/80 dark:border-white/10 p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2 pb-2 border-b border-[#0F172A]/10 dark:border-white/10">
                            <h4 class="text-xs font-bold text-[#0F172A] dark:text-[#F8FAFC] truncate">
                                {{ $categoryLabel }}
                            </h4>
                            <span class="px-2 py-0.5 rounded-full bg-[#F0FEA6] dark:bg-[#F0FEA6]/20 text-[#14193E] dark:text-[#F0FEA6] text-[10px] font-bold shrink-0">
                                {{ $categorySkills->count() }}
                            </span>
                        </div>

                        <div class="flex flex-wrap gap-1.5">
                            @forelse ($categorySkills as $skill)
                                <span class="inline-flex items-center gap-1.5 pl-1.5 pr-2.5 py-1 rounded-full bg-white/75 dark:bg-white/10 border border-white/85 dark:border-white/15 text-xs font-medium text-[#0F172A] dark:text-[#F8FAFC]">
                                    <span class="w-6 h-6 rounded-lg bg-white/95 border border-white shadow-xs inline-flex items-center justify-center p-1 shrink-0 overflow-hidden">
                                        @if ($skill->logo)
                                            <img src="{{ asset('storage/' . $skill->logo) }}" alt="{{ $skill->name }} logo" class="w-4 h-4 object-contain" />
                                        @else
                                            <span class="w-full h-full rounded-[5px] bg-[#2B3378] text-white inline-flex items-center justify-center font-[family-name:var(--font-mono)] text-[9px] font-bold">
                                                {{ $skill->monogram() }}
                                            </span>
                                        @endif
                                    </span>
                                    <span>{{ $skill->name }}</span>
                                    <button type="button" wire:click="editSkill({{ $skill->id }})"
                                        class="material-symbols-outlined text-[14px] text-[#64748B] hover:text-[#0278C2] dark:hover:text-[#F0FEA6] transition-colors cursor-pointer"
                                        aria-label="Edit {{ $skill->name }}">edit</button>
                                    <button type="button" wire:click="deleteSkill({{ $skill->id }})"
                                        class="material-symbols-outlined text-[14px] text-[#64748B] hover:text-red-500 transition-colors cursor-pointer"
                                        aria-label="Delete {{ $skill->name }}">close</button>
                                </span>
                            @empty
                                <p class="text-[11px] text-[#64748B] dark:text-[#94A3B8] py-1">Empty</p>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
