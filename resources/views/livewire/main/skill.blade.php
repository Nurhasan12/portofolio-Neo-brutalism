@php
    $skillRows = [
        [
            ['label' => 'LARAVEL', 'class' => 'bg-primary-container -rotate-1 hover:rotate-0'],
            ['label' => 'PHP', 'class' => 'bg-primary-container rotate-1 hover:rotate-0'],
            ['label' => 'CODEIGNITER', 'class' => 'bg-primary-container -rotate-2 hover:rotate-0'],
            ['label' => 'PYTHON', 'class' => 'bg-secondary-container rotate-2 hover:rotate-0'],
            ['label' => 'JAVASCRIPT', 'class' => 'bg-secondary-container -rotate-1 hover:rotate-0'],
            [
                'label' => 'MYSQL',
                'class' =>
                    'bg-on-background text-surface rotate-1 hover:rotate-0 [box-shadow:3px_3px_0px_0px_#ffffff,_3px_3px_0px_4px_#1c1b1b] md:[box-shadow:5px_5px_0px_0px_#ffffff,_5px_5px_0px_5px_#1c1b1b]',
            ],
            [
                'label' => 'POSTGRESQL',
                'class' =>
                    'bg-on-background text-surface -rotate-2 hover:rotate-0 [box-shadow:3px_3px_0px_0px_#ffffff,_3px_3px_0px_4px_#1c1b1b] md:[box-shadow:5px_5px_0px_0px_#ffffff,_5px_5px_0px_5px_#1c1b1b]',
            ],
        ],
        [
            [
                'label' => 'TAILWIND CSS',
                'class' => 'bg-surface-container-lowest hover:bg-primary-container rotate-1 hover:rotate-0',
            ],
            [
                'label' => 'BOOTSTRAP',
                'class' => 'bg-surface-container-lowest hover:bg-primary-container -rotate-1 hover:rotate-0',
            ],
            [
                'label' => 'HTML / CSS',
                'class' => 'bg-surface-container-lowest hover:bg-primary-container rotate-2 hover:rotate-0',
            ],
            [
                'label' => 'FLASK',
                'class' => 'bg-surface-container-lowest hover:bg-primary-container -rotate-2 hover:rotate-0',
            ],
            ['label' => 'GIT', 'class' => 'bg-surface rotate-1 hover:rotate-0'],
            ['label' => 'GITHUB', 'class' => 'bg-surface -rotate-1 hover:rotate-0'],
            ['label' => 'DOCKER', 'class' => 'bg-surface rotate-2 hover:rotate-0'],
            ['label' => 'FIGMA', 'class' => 'bg-tertiary-container -rotate-1 hover:rotate-0'],
            ['label' => 'REST API', 'class' => 'bg-secondary-container -rotate-2 hover:rotate-0'],
            ['label' => 'LIVEWIRE', 'class' => 'bg-secondary-container rotate-1 hover:rotate-0'],
            ['label' => 'CAPCUT', 'class' => 'bg-tertiary-container rotate-1 hover:rotate-0'],
        ],
    ];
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
            <div class="flex flex-col space-y-0"> {{-- Kunci flex-col dari mobile! --}}
                @foreach ($skillRows as $rowIndex => $row)
                    {{-- Kita paksa !block (important block) agar CSS luar tidak bisa menyembunyikannya --}}
                    <div class="skill-marquee {{ $rowIndex === 1 ? 'skill-marquee--offset' : '' }} w-full overflow-hidden !block"
                        data-reveal style="--reveal-delay: {{ $rowIndex * 120 }}ms;">

                        {{-- TRACK ANIMAASI --}}
                        <div
                            class="skill-marquee__track flex flex-row items-center gap-3 md:gap-6 py-4 md:py-6 px-2 whitespace-nowrap w-max">
                            @foreach (array_merge($row, $row) as $skill)
                                <div
                                    class="skill-chip flex items-center gap-2 px-3 py-2 md:px-6 md:py-3 border-2 md:border-4 border-on-background cursor-default {{ $skill['class'] }} [box-shadow:3px_3px_0px_0px_#1c1b1b] md:[box-shadow:5px_5px_0px_0px_#1c1b1b] transition-all shrink-0">
                                    <span
                                        class="font-label-bold text-[11px] sm:text-xs md:text-base tracking-wide font-black">
                                        {{ $skill['label'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>
