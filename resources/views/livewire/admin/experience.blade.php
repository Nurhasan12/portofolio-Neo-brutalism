<div class="relative min-h-screen overflow-x-hidden bg-background text-on-surface">
    @php
        $isGuest = !auth()->check();
    @endphp
    <div class="fixed top-0 right-0 w-1/3 h-full halftone-pattern pointer-events-none -z-10"></div>
    <x-guest-banner />

    <!-- w-full max-w-full menjamin konten tetap melebar penuh ke kanan-kiri desktop -->
    <main class="w-full max-w-full px-6 py-6 space-y-6">
        <!-- HEADER SECTION (Proporsional) -->
        <section class="relative">
            <div
                class="inline-block bg-primary-container border-4 border-on-background px-4 py-2.5 mb-3 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                <h2 class="text-2xl font-black uppercase leading-none">Experience Log</h2>
            </div>
            <p
                class="text-sm max-w-2xl border-l-4 border-on-background pl-4 py-1 text-on-surface-variant leading-relaxed m-0">
                Chronological audit of professional deployments. Descriptions are stored as JSON arrays, and
                certificates are optional.
            </p>
        </section>

        <!-- TATA LETAK UTAMA (5:7 Ratio) -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- ASIDE: FORM ADD EXPERIENCE (Col 5) -->
            <aside
                class="col-span-12 lg:col-span-5 bg-surface border-4 border-on-background p-5 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] lg:sticky lg:top-6 {{ $isGuest ? 'opacity-70 pointer-events-none' : '' }}"
                @if ($isGuest) aria-disabled="true" @endif>
                <div class="flex items-center gap-3 mb-4">
                    <span class="material-symbols-outlined text-2xl">add_box</span>
                    <h3 class="text-lg font-black uppercase tracking-tight">Add Experience</h3>
                </div>

                <form wire:submit.prevent="save" class="space-y-4">
                    <div>
                        <label class="block mb-1.5 text-xs font-black uppercase tracking-wider">Company Name</label>
                        <input type="text" wire:model.defer="company_name" placeholder="e.g. CYBERDyne Systems"
                            class="w-full bg-surface border-4 border-on-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-primary-container" />
                        @error('company_name')
                            <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-1.5 text-xs font-black uppercase tracking-wider">Position</label>
                        <input type="text" wire:model.defer="position" placeholder="e.g. Lead Architect"
                            class="w-full bg-surface border-4 border-on-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-primary-container" />
                        @error('position')
                            <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-1.5 text-xs font-black uppercase tracking-wider">Status</label>
                        <input type="text" wire:model.defer="status" placeholder="e.g. Internship / Full-time"
                            class="w-full bg-surface border-4 border-on-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-primary-container" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-1.5 text-xs font-black uppercase tracking-wider">Start Date</label>
                            <input type="date" wire:model.defer="start_date"
                                class="w-full bg-surface border-4 border-on-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-primary-container" />
                            @error('start_date')
                                <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-1.5 text-xs font-black uppercase tracking-wider">End Date</label>
                            <input type="date" wire:model.defer="end_date"
                                class="w-full bg-surface border-4 border-on-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-primary-container" />
                            @error('end_date')
                                <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block mb-2 text-xs font-black uppercase tracking-wider">Description Points</label>
                        <div class="space-y-2">
                            @for ($index = 0; $index < 5; $index++)
                                <input type="text" wire:model.defer="description.{{ $index }}"
                                    placeholder="Description {{ $index + 1 }}"
                                    class="w-full bg-surface border-4 border-on-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-primary-container" />
                                @error('description.' . $index)
                                    <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                                @enderror
                            @endfor
                        </div>
                    </div>

                    <div>
                        <label class="block mb-1.5 text-xs font-black uppercase tracking-wider">Certificate
                            Upload</label>
                        <input type="file" wire:model="asset"
                            class="w-full bg-surface border-4 border-on-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-primary-container file:mr-3 file:py-1 file:px-3 file:border-2 file:border-on-background file:bg-primary-container file:text-xs file:font-black file:uppercase"
                            accept=".pdf,image/*" />
                        @error('asset')
                            <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="submit"
                            class="flex-1 bg-primary-container border-4 border-on-background py-3 text-sm font-black uppercase shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition-all">
                            Save Experience
                        </button>
                        <button type="button" wire:click="resetForm"
                            class="px-4 bg-surface border-4 border-on-background py-3 text-sm font-black uppercase shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition-all">
                            Reset
                        </button>
                    </div>
                </form>
            </aside>

            <!-- SECTION: LIST EXPERIENCE (Col 7) -->
            <section class="col-span-12 lg:col-span-7 space-y-5">
                @forelse ($experiences as $experience)
                    @php
                        $descriptionItems = collect($experience->description ?? [])
                            ->filter(fn($item) => filled($item))
                            ->values();
                    @endphp

                    <article class="space-y-2">
                        <div class="flex items-center gap-3">
                            <div class="h-px bg-on-background flex-1"></div>
                            <span
                                class="bg-on-background text-surface px-2.5 py-1 text-[10px] font-black uppercase tracking-wider">
                                {{ $experience->start_date?->format('M Y') }} -
                                {{ $experience->end_date ? $experience->end_date->format('M Y') : 'Present' }}
                            </span>
                        </div>

                        <div
                            class="bg-surface border-4 border-on-background p-5 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:-translate-y-0.5 transition-transform">
                            <div class="flex justify-between items-start gap-4 mb-3">
                                <div>
                                    <h4 class="text-lg md:text-xl font-black uppercase leading-tight m-0">
                                        {{ $experience->company_name }}
                                    </h4>
                                    <p class="text-sm text-primary font-bold m-0 mt-1">{{ $experience->position }}</p>
                                </div>

                                @if ($experience->status)
                                    <span
                                        class="px-2 py-1 border-2 border-on-background text-[10px] font-black uppercase tracking-wide shrink-0">
                                        {{ $experience->status }}
                                    </span>
                                @endif
                            </div>

                            @if ($descriptionItems->isNotEmpty())
                                <div class="bg-surface-container-low border-2 border-on-background p-3.5 mb-3">
                                    <h5 class="text-xs font-black uppercase mb-2 tracking-wider text-on-surface">
                                        Descriptions</h5>
                                    <ul class="space-y-1.5">
                                        @foreach ($descriptionItems as $point)
                                            <li class="flex gap-2 items-start">
                                                <span
                                                    class="material-symbols-outlined text-sm mt-0.5 shrink-0">deployed_code</span>
                                                <p class="italic text-sm text-on-surface-variant leading-relaxed m-0">
                                                    {{ $point }}
                                                </p>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if ($experience->certificate_path)
                                <a href="{{ asset('storage/' . $experience->certificate_path) }}" target="_blank"
                                    rel="noreferrer"
                                    class="inline-flex items-center gap-2 bg-black text-white px-3 py-1.5 text-xs font-black uppercase border-2 border-on-background transition-colors hover:bg-neutral-800">
                                    <span class="material-symbols-outlined text-sm">description</span>
                                    View Certificate
                                </a>
                            @endif
                        </div>
                    </article>
                @empty
                    <div
                        class="bg-surface border-4 border-on-background p-5 text-sm font-black uppercase tracking-wider text-center">
                        No experience entries yet.
                    </div>
                @endforelse
            </section>
        </section>
    </main>
</div>
