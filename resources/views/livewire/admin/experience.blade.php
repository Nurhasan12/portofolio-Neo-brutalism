<div class="relative min-h-screen overflow-x-hidden bg-background text-on-surface">
    <div class="fixed top-0 right-0 w-1/3 h-full halftone-pattern pointer-events-none -z-10"></div>

    <main class="max-w-7xl mx-auto px-4 py-5 space-y-8">
        <section class="relative">
            <div
                class="inline-block bg-primary-container border-4 border-on-background px-4 py-3 mb-3 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                <h2 class="text-3xl font-black uppercase leading-none">Experience Log</h2>
            </div>

            <p
                class="text-sm max-w-2xl border-l-4 border-on-background pl-4 py-1 text-on-surface-variant leading-relaxed">
                Chronological audit of professional deployments. Descriptions are stored as JSON arrays, and
                certificates are optional.
            </p>
        </section>

        <section class="grid grid-cols-12 gap-5 items-start">
            <aside
                class="col-span-12 lg:col-span-5 bg-surface border-4 border-on-background p-5 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] sticky top-20">
                <div class="flex items-center gap-3 mb-5">
                    <span class="material-symbols-outlined text-2xl">add_box</span>
                    <h3 class="text-xl font-black uppercase">Add Experience</h3>
                </div>

                <form wire:submit.prevent="save" class="space-y-4">
                    <div>
                        <label class="block mb-2 text-xs font-black uppercase tracking-wider">Company Name</label>
                        <input type="text" wire:model.defer="company_name" placeholder="e.g. CYBERDyne Systems"
                            class="w-full bg-surface border-4 border-on-background px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary-container" />
                        @error('company_name')
                            <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 text-xs font-black uppercase tracking-wider">Position</label>
                        <input type="text" wire:model.defer="position" placeholder="e.g. Lead Architect"
                            class="w-full bg-surface border-4 border-on-background px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary-container" />
                        @error('position')
                            <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 text-xs font-black uppercase tracking-wider">Status</label>
                        <input type="text" wire:model.defer="status" placeholder="e.g. Internship / Full-time"
                            class="w-full bg-surface border-4 border-on-background px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary-container" />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block mb-2 text-xs font-black uppercase tracking-wider">Start Date</label>
                            <input type="date" wire:model.defer="start_date"
                                class="w-full bg-surface border-4 border-on-background px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary-container" />
                            @error('start_date')
                                <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-2 text-xs font-black uppercase tracking-wider">End Date</label>
                            <input type="date" wire:model.defer="end_date"
                                class="w-full bg-surface border-4 border-on-background px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary-container" />
                            @error('end_date')
                                <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block mb-2 text-xs font-black uppercase tracking-wider">Description Points</label>
                        <div class="space-y-3">
                            @for ($index = 0; $index < 5; $index++)
                                <input type="text" wire:model.defer="description.{{ $index }}"
                                    placeholder="Description {{ $index + 1 }}"
                                    class="w-full bg-surface border-4 border-on-background px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary-container" />
                                @error('description.' . $index)
                                    <p class="-mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
                                @enderror
                            @endfor
                        </div>
                    </div>

                    <div>
                        <label class="block mb-2 text-xs font-black uppercase tracking-wider">Certificate Upload</label>
                        <input type="file" wire:model="asset"
                            class="w-full bg-surface border-4 border-on-background px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary-container"
                            accept=".pdf,image/*" />
                        <p class="mt-1 text-[10px] uppercase tracking-widest text-on-surface-variant">Optional. PDF or
                            image.</p>
                        @error('asset')
                            <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                            class="flex-1 bg-primary-container border-4 border-on-background py-4 text-sm font-black uppercase shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all">
                            Save Experience
                        </button>

                        <button type="button" wire:click="resetForm"
                            class="px-4 bg-surface border-4 border-on-background py-4 text-sm font-black uppercase shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all">
                            Reset
                        </button>
                    </div>
                </form>
            </aside>

            <section class="col-span-12 lg:col-span-7 space-y-6">
                @forelse ($experiences as $experience)
                    @php
                        $descriptionItems = collect($experience->description ?? [])
                            ->filter(fn($item) => filled($item))
                            ->values();
                    @endphp

                    <article class="space-y-3">
                        <div class="flex items-center gap-4">
                            <div class="h-px bg-on-background flex-1"></div>
                            <span
                                class="bg-on-background text-surface px-3 py-1 text-[10px] font-black uppercase tracking-wider">
                                {{ $experience->start_date?->format('M Y') }} -
                                {{ $experience->end_date ? $experience->end_date->format('M Y') : 'Present' }}
                            </span>
                        </div>

                        <div
                            class="bg-surface border-4 border-on-background p-5 shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] hover:-translate-y-1 transition-transform">
                            <div class="flex justify-between items-start gap-4 mb-4">
                                <div>
                                    <h4 class="text-xl font-black uppercase leading-tight">
                                        {{ $experience->company_name }}</h4>
                                    <p class="text-sm text-primary font-bold">{{ $experience->position }}</p>
                                </div>

                                @if ($experience->status)
                                    <span class="p-2 border-2 border-on-background text-[10px] font-black uppercase">
                                        {{ $experience->status }}
                                    </span>
                                @endif
                            </div>

                            @if ($descriptionItems->isNotEmpty())
                                <div class="bg-surface-container-low border-2 border-on-background p-4 mb-4">
                                    <h5 class="text-xs font-black uppercase mb-2 tracking-wider">Descriptions</h5>
                                    <ul class="space-y-2">
                                        @foreach ($descriptionItems as $point)
                                            <li class="flex gap-2 items-start">
                                                <span
                                                    class="material-symbols-outlined text-sm mt-0.5">deployed_code</span>
                                                <p class="italic text-sm text-on-surface-variant leading-relaxed">
                                                    {{ $point }}</p>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if ($experience->certificate_path)
                                <a href="{{ asset('storage/' . $experience->certificate_path) }}" target="_blank"
                                    rel="noreferrer"
                                    class="inline-flex items-center gap-2 bg-black text-white px-4 py-2 text-xs font-black uppercase border-2 border-on-background">
                                    <span class="material-symbols-outlined text-sm">description</span>
                                    View Certificate
                                </a>
                            @endif
                        </div>
                    </article>
                @empty
                    <div
                        class="bg-surface border-4 border-on-background p-5 text-sm font-black uppercase tracking-wider">
                        No experience entries yet.
                    </div>
                @endforelse
            </section>
        </section>
    </main>
</div>
