@php
    $skillClassMap = [
        'Core / Backend Development' => 'bg-secondary-container text-on-background',
        'Frontend & UI Experience' => 'bg-primary-container text-on-background',
        'Tools & Infrastructure' => 'bg-on-background text-surface',
    ];

    $skillOrderMap = [
        'Core / Backend Development' => 0,
        'Frontend & UI Experience' => 1,
        'Tools & Infrastructure' => 2,
    ];

    $skillCollection = collect($skills ?? [])
        ->sortBy([fn($skill) => $skillOrderMap[$skill->category] ?? 99, fn($skill) => $skill->name])
        ->values();
    $skillRows = $skillCollection->chunk(max(1, (int) ceil(max(1, $skillCollection->count()) / 2)));
@endphp

<section class="reveal mb-10 md:mb-10 relative overflow-hidden" id="skills">
    <div class="absolute inset-0 halftone pointer-events-none opacity-10 md:opacity-20"></div>
    <div class="relative z-10">

        {{-- HEADER SECTION --}}
        <div class="flex items-center gap-3 md:gap-4 mb-6 md:mb-8" data-reveal style="--reveal-delay: 0ms;">
            <div class="h-2 md:h-4 bg-black flex-grow"></div>
            <h2
                class="font-headline-lg text-black uppercase italic text-xl sm:text-2xl md:text-5xl font-black tracking-tighter text-center leading-none">
                POWER-UP <span class="bg-primary-container px-2 md:px-4 text-black not-italic inline-block">STACK</span>
            </h2>
            <div class="h-2 md:h-4 bg-black flex-grow"></div>
        </div>

        {{-- MARQUEE WRAPPER --}}
        {{-- MARQUEE CONTAINER (DIPAKSA 2 BARIS DI SEMUA LAYAR) --}}
        <div class="px-0 overflow-hidden block">
            <div class="flex flex-col space-y-0">
                @foreach ($skillRows as $rowIndex => $row)
                    {{-- Kita paksa !block (important block) agar CSS luar tidak bisa menyembunyikannya --}}
                    <div class="skill-marquee {{ $rowIndex === 1 ? 'skill-marquee--offset' : '' }} w-full overflow-hidden !block"
                        data-reveal style="--reveal-delay: {{ $rowIndex * 120 }}ms;">

                        {{-- TRACK ANIMAASI --}}
                        <div
                            class="skill-marquee__track flex flex-row items-center gap-3 md:gap-6 py-4 md:py-6 px-2 whitespace-nowrap w-max">
                            @php
                                $rowSkills = $row->values();
                                $marqueeItems = array_merge(
                                    $rowSkills->map(fn($skill) => ['type' => 'skill', 'skill' => $skill])->all(),
                                    $rowSkills->map(fn($skill) => ['type' => 'skill', 'skill' => $skill])->all(),
                                );
                            @endphp

                            @forelse ($marqueeItems as $itemIndex => $item)
                                @php
                                    $skill = $item['skill'];
                                    $chipClass =
                                        $skillClassMap[$skill->category] ??
                                        'bg-surface-container-lowest text-on-background';
                                @endphp
                                <div
                                    class="skill-chip flex items-center gap-2 px-3 py-2 md:px-6 md:py-3 border-2 md:border-4 border-on-background cursor-default {{ $chipClass }} [box-shadow:3px_3px_0px_0px_#1c1b1b] md:[box-shadow:5px_5px_0px_0px_#1c1b1b] transition-all shrink-0">
                                    <span
                                        class="font-label-bold text-[11px] sm:text-xs md:text-base tracking-wide font-black">
                                        {{ $skill->name }}
                                    </span>
                                </div>
                            @empty
                                <div
                                    class="px-3 py-2 md:px-6 md:py-3 border-2 md:border-4 border-dashed border-on-background text-[11px] sm:text-xs md:text-base font-black uppercase tracking-wide opacity-60">
                                    No skills yet
                                </div>
                            @endforelse
                        </div>

                    </div>
                @endforeach
            </div>
        </div>

    </div>

    {{-- CTA: View Full Skills --}}
    <div class="mt-8 flex justify-center" data-reveal style="--reveal-delay: 160ms;">
        <a
            href="{{ route('admin.skills') }}"
            class="group inline-flex items-center gap-3 bg-primary-container text-black px-6 py-3.5 border-4 border-black font-black uppercase text-sm tracking-widest shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all"
        >
            <span class="material-symbols-outlined text-base">bolt</span>
            VIEW FULL SKILL ARSENAL
            <span class="material-symbols-outlined text-base group-hover:translate-x-1 transition-transform">arrow_forward</span>
        </a>
    </div>

</section>
