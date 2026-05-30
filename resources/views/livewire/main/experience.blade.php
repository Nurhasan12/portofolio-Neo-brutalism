<section class="reveal mb-10 relative" id="experience">
    <div class="absolute inset-0 halftone opacity-5 pointer-events-none"></div>
    <div class="relative z-10 mb-12" data-reveal style="--reveal-delay: 0ms;">
        <div class="flex flex-row items-center justify-between border-b-8 border-black pb-6 gap-2">
            <div class="flex items-center gap-2">
                <div
                    class="bg-black text-primary-container p-2 transform -rotate-12 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] md:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] shrink-0">
                    <span class="material-symbols-outlined text-xs md:text-xl font-black">military_tech</span>
                </div>
                <h2
                    class="font-headline-lg text-black uppercase italic font-black text-base sm:text-5xl md:text-6xl tracking-tighter whitespace-nowrap">
                    EXPERIENCE <span class="bg-primary-container px-1 sm:px-4 text-black not-italic">RECORD</span>
                </h2>
            </div>

            <div
                class="bg-white border-2 sm:border-4 border-black px-2 py-1 sm:px-4 sm:py-2 text-[9px] sm:text-base font-black uppercase italic shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] sm:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] shrink-0 whitespace-nowrap">
                MISSION LOGS: VERIFIED
            </div>
        </div>
    </div>

    @if ($experiences->isEmpty())
        <div class="border-4 border-black bg-white p-5 font-black uppercase tracking-widest text-sm">
            No experience entries yet.
        </div>
    @else
        <div class="flex overflow-x-auto gap-4 md:gap-6 pb-6 snap-x hide-scrollbar scroll-smooth" data-reveal
            style="--reveal-delay: 120ms;">
            @foreach ($experiences as $experience)
                @php
                    $descriptionItems = collect($experience->description ?? [])
                        ->filter(fn($item) => filled($item))
                        ->values();
                    $dateRange = $experience->start_date ? $experience->start_date->format('M Y') : '';
                    $dateRange .= ' — ' . ($experience->end_date ? $experience->end_date->format('M Y') : 'Present');
                @endphp

                <div class="flex-none w-[270px] sm:w-[290px] md:w-[420px] snap-center" data-reveal
                    style="--reveal-delay: 180ms;">
                    <div
                        class="group bg-white border-4 md:border-5 border-black p-4 md:p-6 shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] hover:-translate-y-1 hover:-translate-x-1 hover:shadow-[12px_12px_0px_0px_rgba(0,0,0,1)] transition-all duration-300 relative overflow-hidden h-full flex flex-col">
                        <div class="absolute top-0 right-0 w-24 h-24 halftone opacity-10 pointer-events-none"></div>

                        <div class="flex flex-wrap justify-between items-start mb-4 gap-2">
                            <div
                                class="bg-black text-white px-3 py-1 text-[10px] font-black uppercase tracking-widest border-2 border-black">
                                {{ $dateRange }}
                            </div>

                            @if ($experience->status)
                                <div
                                    class="bg-red-600 text-white font-black px-3 py-1 text-xs border-2 border-black transform rotate-3 shadow-[3px_3px_0px_0px_rgba(0,0,0,1)]">
                                    {{ $experience->status }}
                                </div>
                            @endif
                        </div>

                        <div class="mb-4">
                            <h3 class="font-headline-xl uppercase text-xl md:text-2xl mb-1 leading-none">
                                {{ $experience->position }}
                                <br><span
                                    class="text-primary-container border border-black bg-black px-1">{{ $experience->company_name }}</span>
                            </h3>
                            <p
                                class="font-label-bold uppercase tracking-widest text-zinc-500 mt-2 text-[9px] flex items-center gap-2">
                                <span class="w-5 h-0.5 bg-primary-container"></span>
                                MISSION: EXPERIENCE LOG
                            </p>
                        </div>

                        @if ($descriptionItems->isNotEmpty())
                            <ul class="space-y-2 mb-4 flex-grow">
                                @foreach ($descriptionItems->take(5) as $description)
                                    <li class="flex gap-2 items-start">
                                        <span
                                            class="material-symbols-outlined text-black bg-primary-container p-0.5 text-sm border-2 border-black leading-none">deployed_code</span>
                                        <p class="font-bold text-[10px] md:text-xs leading-tight uppercase">
                                            {{ $description }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        @if (($experience->technologies ?? []) !== [] && filled($experience->technologies))
                            <div class="flex flex-wrap gap-1.5 mb-4">
                                @foreach (collect($experience->technologies)->filter()->take(6) as $technology)
                                    <span
                                        class="bg-black text-primary-container px-2 py-0.5 text-[9px] font-black uppercase border-2 border-black">{{ $technology }}</span>
                                @endforeach
                            </div>
                        @endif

                        <div
                            class="flex flex-col sm:flex-row justify-between items-center gap-3 border-t-2 border-black pt-3">
                            <div
                                class="bg-primary-container border-2 border-black p-2 shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] transform -rotate-2">
                                <div class="font-black text-xs md:text-sm uppercase tracking-tighter leading-none">
                                    {{ $experience->start_date ? $experience->start_date->format('Y') : '—' }} LOG</div>
                                <div class="font-bold text-[9px] text-zinc-600 uppercase">
                                    {{ $experience->company_name }}</div>
                            </div>

                            <div class="flex gap-2">
                                @if ($experience->certificate_path)
                                    <a href="{{ asset('storage/' . $experience->certificate_path) }}" target="_blank"
                                        rel="noreferrer"
                                        class="px-3 py-1.5 border-2 border-black bg-black text-white font-black text-[10px] uppercase shadow-[3px_3px_0px_0px_rgba(204,255,0,1)] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all flex items-center gap-1">
                                        <span class="material-symbols-outlined text-xs">description</span> CERTIFICATE
                                    </a>
                                @endif
                                <button type="button"
                                    class="px-3 py-1.5 border-2 border-black bg-white text-black font-black text-[10px] uppercase shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all flex items-center gap-1">
                                    <span class="material-symbols-outlined text-xs">visibility</span> INTEL
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- CTA: View Full Experience --}}
    <div class="mt-8 flex justify-center" data-reveal style="--reveal-delay: 200ms;">
        <a
            href="{{ route('admin.experience') }}"
            class="group inline-flex items-center gap-3 bg-white text-black px-6 py-3.5 border-4 border-black font-black uppercase text-sm tracking-widest shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all"
        >
            <span class="material-symbols-outlined text-base">military_tech</span>
            VIEW FULL EXPERIENCE LOG
            <span class="material-symbols-outlined text-base group-hover:translate-x-1 transition-transform">arrow_forward</span>
        </a>
    </div>

</section>
