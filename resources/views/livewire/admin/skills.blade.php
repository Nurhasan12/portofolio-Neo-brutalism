<div class="p-8">
    <section class="mb-stack-lg grid grid-cols-12 gap-gutter items-end">
        <div class="col-span-8">
            <h2 class="font-headline-xl text-headline-xl text-on-background uppercase mb-4">Power-Up<br />Inventory</h2>
            <div class="p-6 bg-primary-container border-4 border-on-background comic-shadow max-w-2xl relative">
                <div class="absolute -top-4 -right-4 bg-on-background text-surface px-4 py-1 font-label-bold">
                    SYSTEM STATUS: OPTIMAL
                </div>
                <p class="font-body-lg text-on-primary-fixed-variant leading-tight">
                    Manage, aggregate, and level-up your technical arsenal. Skills are grouped by category and can be
                    added or removed individually.
                </p>
            </div>
        </div>
        <div class="col-span-4">
            <div
                class="aspect-square border-8 border-on-background overflow-hidden comic-shadow rotate-3 hover:rotate-0 transition-transform duration-500">
                <img alt="Abstract Tech"
                    class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-700"
                    data-alt="An abstract, high-contrast digital composition featuring neon circuitry patterns and floating geometric shards."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBIs0afC4FHNkvQ9UF60I_EkQxY4uzXkjeRjb4EB6t_5IjGMO5QLZD-JM9DRlSdRze1umXP1VxenOQnlxyrX2_0FqZJJf-WaFOxJmK3QWvCgPaubodR7nouTdlgNKpzyOR7to12T1CrXzWWKHpIuyF2bq_LkI1vMXJUJtKjEBCqouySAs67RH_9abXmExHgBukfR3MeaTcRmVRNv986QBr50_aHZ6qFSYQzWwV4JhHErpLDgMWQJ0OxX2VR3B_JuE6EKkquofDiN1B" />
            </div>
        </div>
    </section>

    <section class="grid grid-cols-3 gap-gutter mb-stack-lg">
        <div class="bg-surface border-4 border-on-background p-6 comic-shadow">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <p class="font-label-bold text-on-surface-variant uppercase tracking-widest">Total Skills</p>
                    <h3 class="font-headline-md text-headline-md">{{ $skills->count() }}</h3>
                </div>
                <span class="material-symbols-outlined text-4xl" data-icon="bolt">bolt</span>
            </div>
            <div class="w-full h-8 bg-surface-container-highest border-4 border-on-background overflow-hidden">
                <div class="h-full bg-primary-container border-r-4 border-on-background" style="width: 100%;"></div>
            </div>
        </div>
        <div class="bg-surface border-4 border-on-background p-6 comic-shadow translate-y-4">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <p class="font-label-bold text-on-surface-variant uppercase tracking-widest">Categories</p>
                    <h3 class="font-headline-md text-headline-md">4 Types</h3>
                </div>
                <span class="material-symbols-outlined text-4xl" data-icon="layers">layers</span>
            </div>
            <div class="w-full h-8 bg-surface-container-highest border-4 border-on-background overflow-hidden">
                <div class="h-full bg-primary border-r-4 border-on-background" style="width: 75%;"></div>
            </div>
        </div>
        <div class="bg-on-background text-surface border-4 border-on-background p-6 comic-shadow">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <p class="font-label-bold text-surface-variant uppercase tracking-widest">Live Modes</p>
                    <h3 class="font-headline-md text-headline-md">CRUD</h3>
                </div>
                <span class="material-symbols-outlined text-4xl text-primary-fixed"
                    data-icon="trending_up">trending_up</span>
            </div>
            <div class="w-full h-8 bg-on-tertiary-container border-4 border-surface overflow-hidden">
                <div class="h-full bg-primary-fixed border-r-4 border-surface" style="width: 90%;"></div>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-12 gap-gutter mb-stack-lg items-start">
        <div class="col-span-5 bg-surface border-4 border-on-background comic-shadow p-8">
            <div class="flex items-center gap-4 mb-8">
                <div
                    class="w-12 h-12 bg-primary-container border-2 border-on-background flex items-center justify-center">
                    <span class="material-symbols-outlined" data-icon="token">token</span>
                </div>
                <h4 class="font-headline-md text-headline-md uppercase">Add Skill</h4>
            </div>

            <form wire:submit.prevent="save" class="space-y-4">
                <div>
                    <label class="block mb-2 text-xs font-black uppercase tracking-wider">Skill Name</label>
                    <input type="text" wire:model.defer="name" placeholder="e.g. React.js"
                        class="w-full bg-surface-container-lowest border-2 border-on-background px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary-container" />
                    @error('name')
                        <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 text-xs font-black uppercase tracking-wider">Category</label>
                    <select wire:model.defer="category"
                        class="w-full bg-surface-container-lowest border-2 border-on-background px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary-container">
                        @foreach ($categories as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 py-4 bg-primary-container border-4 border-on-background comic-shadow-sm font-label-bold uppercase transition-all hover:-translate-x-0.5 hover:-translate-y-0.5 hover:[box-shadow:6px_6px_0px_0px_#1c1b1b] active:translate-x-0 active:translate-y-0 active:[box-shadow:0px_0px_0px_0px_#1c1b1b]">
                        Add Skill
                    </button>
                    <button type="button" wire:click="resetForm"
                        class="px-4 py-4 bg-surface border-4 border-on-background comic-shadow-sm font-label-bold uppercase transition-all hover:-translate-x-0.5 hover:-translate-y-0.5 hover:[box-shadow:6px_6px_0px_0px_#1c1b1b] active:translate-x-0 active:translate-y-0 active:[box-shadow:0px_0px_0px_0px_#1c1b1b]">
                        Reset
                    </button>
                </div>
            </form>
        </div>

        <div class="col-span-7 bg-on-background text-surface border-4 border-on-background comic-shadow p-8 -mt-4">
            <div class="flex items-center gap-4 mb-8">
                <div
                    class="w-12 h-12 bg-surface text-on-background border-2 border-surface flex items-center justify-center">
                    <span class="material-symbols-outlined" data-icon="database">database</span>
                </div>
                <h4 class="font-headline-md text-headline-md uppercase text-surface">Skill Library</h4>
            </div>

            <div class="space-y-8">
                @foreach ($categories as $categoryKey => $categoryLabel)
                    @php
                        $categorySkills = $skills->where('category', $categoryKey);
                    @endphp

                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h5 class="font-label-bold uppercase tracking-widest text-surface">{{ $categoryLabel }}</h5>
                            <span class="text-xs font-black uppercase text-surface/70">{{ $categorySkills->count() }}
                                items</span>
                        </div>

                        <div class="flex flex-wrap gap-4">
                            @forelse ($categorySkills as $skill)
                                <div
                                    class="group flex items-center gap-3 px-4 py-2 border-2 border-surface {{ $categoryKey === 'soft_skill' ? 'bg-tertiary-container text-on-background' : ($categoryKey === 'hard_skill' ? 'bg-primary-container text-on-background' : ($categoryKey === 'framework' ? 'bg-secondary-container text-on-background' : 'bg-on-background text-surface')) }} transition-all cursor-default hover:-translate-y-0.5 hover:[box-shadow:4px_4px_0px_0px_#ffffff]">
                                    <span class="font-label-bold uppercase">{{ $skill->name }}</span>
                                    <button type="button" wire:click="deleteSkill({{ $skill->id }})"
                                        class="material-symbols-outlined text-sm hover:text-error transition-colors"
                                        data-icon="close">close</button>
                                </div>
                            @empty
                                <div
                                    class="px-4 py-2 border-2 border-dashed border-surface/60 text-surface/70 text-xs font-black uppercase tracking-widest">
                                    No skills yet
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-span-12 bg-surface-container-lowest border-4 border-on-background comic-shadow p-8 flex gap-8">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-2">
                    <span class="material-symbols-outlined text-primary" data-icon="auto_awesome">auto_awesome</span>
                    <p class="font-label-bold uppercase text-primary">Mission Control</p>
                </div>
                <h4 class="font-headline-lg text-headline-lg uppercase mb-4">Level Up</h4>
                <p class="font-body-md mb-8 max-w-md">Initialize new skill protocols or define categories directly from
                    the dashboard.</p>
            </div>
            <div
                class="w-1/3 bg-on-background flex items-center justify-center border-4 border-on-background overflow-hidden relative">
                <div class="absolute inset-0 halftone opacity-30"></div>
                <span class="material-symbols-outlined text-surface text-8xl z-10" data-icon="keyboard_double_arrow_up"
                    style="font-variation-settings: 'wght' 700;">keyboard_double_arrow_up</span>
            </div>
        </div>
    </div>
</div>
