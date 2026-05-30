<!-- Mengubah max-w-5xl menjadi max-w-full w-full agar tidak ada ruang kosong di kanan-kiri -->
<div class="w-full max-w-full mx-auto">
    @php
        $isGuest = !auth()->check();
    @endphp
    <x-guest-banner />
    <div class="p-4 md:p-6 w-full max-w-full mx-auto space-y-4">
        <!-- HERO SECTION (Layout Awal, Lebar Penuh) -->
        <section class="grid grid-cols-12 gap-4 items-center">
            <div class="col-span-12">
                <h2 class="font-headline-md text-xl md:text-2xl text-on-background uppercase mb-1 leading-none">
                    Power-Up Inventory
                </h2>
                <div class="p-3 bg-primary-container border-2 border-on-background comic-shadow relative">
                    <div
                        class="absolute -top-2.5 right-3 bg-on-background text-surface px-2 py-0.5 text-[9px] font-label-bold">
                        SYSTEM STATUS: OPTIMAL
                    </div>
                    <p class="text-xs md:text-sm text-on-primary-fixed-variant leading-tight m-0">
                        Manage, aggregate, and level-up your technical arsenal. Skills are grouped by category and can
                        be added or removed individually.
                    </p>
                </div>
            </div>
        </section>

        <!-- STATS CARDS (Merenggang Mengikuti Lebar Layar) -->
        <section class="grid grid-cols-3 gap-4">
            <!-- Card 1 -->
            <div class="bg-surface border-2 border-on-background p-3 flex items-center justify-between comic-shadow">
                <div>
                    <p class="text-[10px] font-label-bold text-on-surface-variant uppercase tracking-wider">Total Skills
                    </p>
                    <h3 class="text-lg font-bold mt-0.5">{{ $skills->count() }}</h3>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-xl" data-icon="bolt">bolt</span>
                    <div
                        class="w-16 h-2 bg-surface-container-highest border border-on-background overflow-hidden hidden sm:block">
                        <div class="h-full bg-primary-container" style="width: 100%;"></div>
                    </div>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="bg-surface border-2 border-on-background p-3 flex items-center justify-between comic-shadow">
                <div>
                    <p class="text-[10px] font-label-bold text-on-surface-variant uppercase tracking-wider">Categories
                    </p>
                    <h3 class="text-lg font-bold mt-0.5">4 Types</h3>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-xl" data-icon="layers">layers</span>
                    <div
                        class="w-16 h-2 bg-surface-container-highest border border-on-background overflow-hidden hidden sm:block">
                        <div class="h-full bg-primary" style="width: 75%;"></div>
                    </div>
                </div>
            </div>
            <!-- Card 3 -->
            <div
                class="bg-on-background text-surface border-2 border-on-background p-3 flex items-center justify-between comic-shadow">
                <div>
                    <p class="text-[10px] font-label-bold text-surface-variant uppercase tracking-wider">Live Modes</p>
                    <h3 class="text-lg font-bold mt-0.5">CRUD</h3>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-xl text-primary-fixed"
                        data-icon="trending_up">trending_up</span>
                    <div
                        class="w-16 h-2 bg-on-tertiary-container border border-surface overflow-hidden hidden sm:block">
                        <div class="h-full bg-primary-fixed" style="width: 90%;"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- MAIN SECTION (Layout 5:7 Memanfaatkan Ruang Secara Maksimal) -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
            <!-- Form Add Skill (Col 5) -->
            <div class="md:col-span-5 bg-surface border-2 border-on-background comic-shadow p-4 {{ $isGuest ? 'opacity-70 pointer-events-none' : '' }}"
                @if ($isGuest) aria-disabled="true" @endif>
                <div class="flex items-center gap-2 mb-4">
                    <div
                        class="w-8 h-8 bg-primary-container border-2 border-on-background flex items-center justify-center">
                        <span class="material-symbols-outlined text-sm" data-icon="token">token</span>
                    </div>
                    <h4 class="text-sm font-bold uppercase tracking-tight">Add Skill</h4>
                </div>

                <form wire:submit.prevent="save" class="space-y-3">
                    <div>
                        <label class="block mb-1 text-[10px] font-black uppercase tracking-wider">Skill Name</label>
                        <input type="text" wire:model.defer="name" placeholder="e.g. React.js"
                            class="w-full bg-surface-container-lowest border-2 border-on-background px-2.5 py-1.5 text-xs outline-none focus:ring-1 focus:ring-on-background" />
                        @error('name')
                            <p class="mt-0.5 text-[10px] font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-[10px] font-black uppercase tracking-wider">Category</label>
                        <select wire:model.defer="category"
                            class="w-full bg-surface-container-lowest border-2 border-on-background px-2.5 py-1.5 text-xs outline-none focus:ring-1 focus:ring-on-background">
                            @foreach ($categories as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <p class="mt-0.5 text-[10px] font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-2 pt-1">
                        <button type="submit"
                            class="flex-1 py-2 bg-primary-container border-2 border-on-background comic-shadow-sm text-xs font-bold uppercase transition-all hover:-translate-x-0.5 hover:-translate-y-0.5 hover:[box-shadow:3px_3px_0px_0px_#1c1b1b] active:translate-x-0 active:translate-y-0">
                            Add Skill
                        </button>
                        <button type="button" wire:click="resetForm"
                            class="px-3 py-2 bg-surface border-2 border-on-background comic-shadow-sm text-xs font-bold uppercase transition-all hover:-translate-x-0.5 hover:-translate-y-0.5 hover:[box-shadow:3px_3px_0px_0px_#1c1b1b] active:translate-x-0 active:translate-y-0">
                            Reset
                        </button>
                    </div>
                </form>
            </div>

            <!-- Skill Library (Col 7 - Menghilangkan Ruang Kosong dengan Sub-Grid Responsif) -->
            <div class="md:col-span-7 bg-on-background text-surface border-2 border-on-background comic-shadow p-4">
                <div class="flex items-center gap-2 mb-4">
                    <div
                        class="w-8 h-8 bg-surface text-on-background border-2 border-surface flex items-center justify-center">
                        <span class="material-symbols-outlined text-sm" data-icon="database">database</span>
                    </div>
                    <h4 class="text-sm font-bold uppercase tracking-tight text-surface">Skill Library</h4>
                </div>

                <!-- Di monitor ultra-wide (xl), sub-grid ini otomatis membagi kategori menjadi 2 kolom agar seimbang dengan melebarnya layar -->
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-3">
                    @foreach ($categories as $categoryKey => $categoryLabel)
                        @php
                            $categorySkills = $skills->where('category', $categoryKey);
                        @endphp

                        <div class="bg-surface/5 p-2 border border-surface/10 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-surface/10">
                                    <h5
                                        class="text-[10px] font-bold uppercase tracking-wider text-surface-variant truncate mr-1">
                                        {{ $categoryLabel }}</h5>
                                    <span
                                        class="text-[9px] font-black bg-surface text-on-background px-1 py-0.5 rounded-sm shrink-0">{{ $categorySkills->count() }}</span>
                                </div>

                                <div class="flex flex-wrap gap-1">
                                    @forelse ($categorySkills as $skill)
                                        <div
                                            class="group flex items-center gap-1 px-1.5 py-0.5 border border-surface text-[10px] {{ $categoryKey === 'soft_skill' ? 'bg-tertiary-container text-on-background' : ($categoryKey === 'hard_skill' ? 'bg-primary-container text-on-background' : ($categoryKey === 'framework' ? 'bg-secondary-container text-on-background' : 'bg-on-background text-surface')) }} transition-all">
                                            <span class="font-medium uppercase">{{ $skill->name }}</span>
                                            @if ($isGuest)
                                                <button type="button"
                                                    class="material-symbols-outlined text-[9px] opacity-50 cursor-not-allowed"
                                                    disabled aria-disabled="true" data-icon="close">close</button>
                                            @else
                                                <button type="button" wire:click="deleteSkill({{ $skill->id }})"
                                                    class="material-symbols-outlined text-[9px] opacity-70 hover:opacity-100 hover:text-error"
                                                    data-icon="close">close</button>
                                            @endif
                                        </div>
                                    @empty
                                        <div
                                            class="w-full py-1 text-surface/30 text-[9px] font-bold uppercase tracking-widest text-center border border-dashed border-surface/10">
                                            Empty
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- MISSION CONTROL (Full Width Footer) -->
        <div
            class="bg-surface-container-lowest border-2 border-on-background comic-shadow p-4 flex gap-4 items-center justify-between">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-1">
                    <span class="material-symbols-outlined text-primary text-sm"
                        data-icon="auto_awesome">auto_awesome</span>
                    <p class="text-[10px] font-label-bold uppercase text-primary m-0">Mission Control</p>
                </div>
                <h4 class="text-base font-bold uppercase mb-1 m-0">Level Up</h4>
                <p class="text-xs text-on-surface-variant leading-tight m-0 max-w-2xl">Initialize new skill protocols or
                    define categories directly from the dashboard.</p>
            </div>
            <div
                class="w-20 h-12 bg-on-background flex items-center justify-center border-2 border-on-background overflow-hidden relative shrink-0">
                <div class="absolute inset-0 halftone opacity-20"></div>
                <span class="material-symbols-outlined text-surface text-2xl z-10 animate-pulse"
                    data-icon="keyboard_double_arrow_up"
                    style="font-variation-settings: 'wght' 700;">keyboard_double_arrow_up</span>
            </div>
        </div>
    </div>
</div>
