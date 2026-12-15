<div class="landing-page-root space-y-16 sm:space-y-24 lg:space-y-28">
    {{-- HERO: Citrus Light-Leak & Monogram Bento --}}
    @include('livewire.main.profil')

    {{-- 01 · FEATURED WORK (Projects & Sector Filter) --}}
    @island(name: 'projects', always: true)
        @include('livewire.main.projects', [
            'projects' => $this->projects,
            'totalProjects' => $this->projectCounts['all'],
            'websiteMobileProjects' => $this->projectCounts['web_mobile'],
            'aiProjects' => $this->projectCounts['ai'],
            'otherProjects' => $this->projectCounts['other'],
        ])
    @endisland

    {{-- 02 · ABOUT & CAPABILITIES (Origin + Snapshot + Skills) --}}
    @include('livewire.main.skill')

    {{-- 03 · JOURNEY & CREDENTIALS (Experience + Academic Record Split) --}}
    <section id="journey" class="scroll-mt-28">
        <div class="mb-8">
            <p data-gsap-fade wire:ignore class="font-[family-name:var(--font-mono)] text-[11px] font-semibold uppercase tracking-[0.2em] text-[#0278C2] dark:text-[#F0FEA6] mb-2">
                03 · JOURNEY &amp; CREDENTIALS
            </p>
            <h2 data-gsap-words wire:ignore class="font-[family-name:var(--font-display)] text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
                Experience &amp; Academic Record
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7">
                @include('livewire.main.experience')
            </div>
            <div class="lg:col-span-5 lg:sticky lg:top-28">
                @include('livewire.main.education')
            </div>
        </div>
    </section>

    {{-- 04 · VERIFIED CERTIFICATES --}}
    @island(name: 'certificates', always: true)
        @include('livewire.main.credentials', [
            'certificates' => $this->certificates,
        ])
    @endisland

    {{-- 05 · OPEN SOURCE ACTIVITY (GitHub Snake) --}}
    @include('livewire.main.testimonials')

    {{-- 06 · CONTACT: Full-Width Citrus Light-Leak Stage --}}
    @include('livewire.main.contacts')
</div>
