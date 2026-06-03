<section class="reveal mb-10 relative" id="projects">
    <div class="absolute inset-0 halftone opacity-10 pointer-events-none"></div>

    <!-- Header Section (Lebih Rapat) -->
    <div class="border-b-4 border-black mb-6 md:mb-10 pb-3 relative z-10" data-reveal style="--reveal-delay: 0ms;">
        <!-- JUDUL -->
        <h2
            class="font-headline-lg text-black uppercase italic font-black text-2xl sm:text-4xl md:text-5xl tracking-tighter">
            LATEST <span class="bg-primary-container px-2 sm:px-3 text-black not-italic">PROJECTS</span>
        </h2>

        <!-- SUB-HEADER: Tetap flex-row dari mobile sampai desktop -->
        <div
            class="flex justify-between items-center mt-2 gap-2 text-[9px] sm:text-[10px] font-black uppercase text-zinc-600">

            <!-- SISI KIRI: Di HP dipersingkat, di desktop full -->
            <span class="tracking-[0.1em] sm:tracking-[0.2em] shrink-0">
                <span class="sm:hidden">CITY ED. • VOL. 88</span>
                <span class="hidden sm:inline">CITY EDITION • VOL. 88 • NO. 402</span>
            </span>

            <!-- SISI KANAN: Di HP panah pendek, di desktop panah panjang -->
            <span class="tracking-wider shrink-0 text-right">
                <span class="sm:hidden">SCROLL →</span>
                <span class="hidden sm:inline">SCROLL FOR INTEL ———&gt;</span>
            </span>

        </div>
    </div>

    <!-- Container Grid/Scroll -->
    <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 md:gap-5 pb-6 hide-scrollbar scroll-smooth">

        <!-- Project 01:  -->
        @foreach ($projects as $project)
            <div class="flex-none w-[260px] sm:w-[280px] md:w-[360px] snap-start" data-reveal
                style="--reveal-delay: {{ $loop->index * 80 }}ms;">
                <div class="border-4 border-black bg-white shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] flex flex-col h-full">
                    <!-- Top Badge Bar -->
                    <div class="relative bg-white border-b-4 border-black p-3 overflow-hidden">
                        <div class="absolute inset-0 halftone opacity-20"></div>
                        <div class="relative flex justify-between items-center z-10">
                            <div
                                class="bg-red-600 text-white font-black px-2.5 py-0.5 text-xs transform -rotate-6 border-2 border-black">
                                {{ $project->sector }}
                            </div>
                            <div
                                class="bg-primary-container border-2 border-black px-2 py-0.5 font-black text-xs italic shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                {{ $project->status }}
                            </div>
                        </div>
                    </div>
                    <!-- Image Area -->
                    <div class="h-36 md:h-44 border-b-4 border-black relative">
                        <img src="{{ $project->asset ? asset('storage/' . $project->asset) : 'https://lh3.googleusercontent.com/aida-public/AB6AXuANFbz66hdekBMn7NaK_Kpio5wnYY4LJmYn66OzOVBuNHhKnc4YE8BTKwtkXyBI43crI7W-fO3zxEH1Jr3fVncf5_5f6mwE_06X4vrl7iXHXhJ3rGFZU5kQhlGrAUxp4IDklB_sMKjp79lht5fjsWPIE-CF6jkv6fw4_ViGU4xOcndAdFlTziz7nU6D8wa2QlDQzXlhS-lEOyHkMBHSAfSEzGa58nNeh1TmFndmAYiMW92WWLU81tsVSENz0ZS73SRd-d1e7K0taLIm' }}"
                            alt="{{ $project->title ?? 'Project Image' }}" class="w-full h-full object-cover">
                    </div>
                    <!-- Content Area -->
                    <div class="p-4 md:p-5 flex-grow flex flex-col">
                        <h3 class="text-lg sm:text-xl font-black uppercase mb-2 leading-none text-black">
                            {{ $project->title }}</h3>
                        <p class="text-xs text-zinc-800 font-bold leading-tight flex-grow mb-4">
                            {{ $project->brief }}
                        </p>
                        <!-- Tech Stack -->
                        <div class="mb-5">
                            <p class="text-[9px] font-black uppercase mb-1.5 tracking-widest text-zinc-400">TECH STACK
                            </p>
                            <div class="flex flex-wrap gap-1">
                                @foreach ($project->tech_stack as $tech)
                                    <span
                                        class="px-2 py-0.5 bg-on-background text-surface text-[9px] font-bold uppercase">{{ $tech }}</span>
                                @endforeach
                            </div>
                        </div>
                        <!-- Action Button (hanya tampil jika ada documentation) -->
                        @if (!empty($project->documentation))
                            <a href="{{ $project->documentation }}" target="_blank" rel="noopener noreferrer"
                                class="w-full bg-black text-primary-container text-xs font-black uppercase py-3 border-2 border-black shadow-[3px_3px_0px_0px_rgba(204,255,0,1)] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-none transition-all text-center block">
                                VIEW DOCUMENTATION
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach

    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-8 relative z-10">
        <div class="bg-white border-4 border-black p-4 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] relative overflow-hidden">
            <div class="absolute inset-0 halftone opacity-10 pointer-events-none"></div>
            <div class="relative flex flex-col">
                <span class="text-[10px] font-black uppercase tracking-tighter text-zinc-500">TOTAL MISSIONS</span>
                <span class="text-3xl font-black italic text-black">{{ $totalProjects }}</span>
                <div class="h-1 w-8 bg-primary-container mt-1"></div>
            </div>
        </div>
        <div class="bg-white border-4 border-black p-4 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] relative overflow-hidden">
            <div class="absolute inset-0 halftone opacity-10 pointer-events-none"></div>
            <div class="relative flex flex-col">
                <span class="text-[10px] font-black uppercase tracking-tighter text-zinc-500">WEB/MOBILE
                    OPERATIONS</span>
                <span class="text-3xl font-black italic text-black">{{ $websiteMobileProjects }}</span>
                <div class="h-1 w-8 bg-primary-container mt-1"></div>
            </div>
        </div>
        <div class="bg-white border-4 border-black p-4 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] relative overflow-hidden">
            <div class="absolute inset-0 halftone opacity-10 pointer-events-none"></div>
            <div class="relative flex flex-col">
                <span class="text-[10px] font-black uppercase tracking-tighter text-zinc-500">AI</span>
                <span class="text-3xl font-black italic text-black">{{ $aiProjects }}</span>
                <div class="h-1 w-8 bg-primary-container mt-1"></div>
            </div>
        </div>
        <div class="bg-white border-4 border-black p-4 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] relative overflow-hidden">
            <div class="absolute inset-0 halftone opacity-10 pointer-events-none"></div>
            <div class="relative flex flex-col">
                <span class="text-[10px] font-black uppercase tracking-tighter text-zinc-500">OTHERS</span>
                <span class="text-3xl font-black italic text-black">{{ $otherProjects }}</span>
                <div class="h-1 w-8 bg-primary-container mt-1"></div>
            </div>
        </div>
    </div>

    {{-- CTA: View All Projects --}}
    <div class="mt-8 flex justify-center" data-reveal style="--reveal-delay: 160ms;">
        <a href="{{ route('admin.projects') }}"
            class="group inline-flex items-center gap-3 bg-black text-primary-container px-6 py-3.5 border-4 border-black font-black uppercase text-sm tracking-widest shadow-[6px_6px_0px_0px_rgba(204,255,0,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all">
            <span class="material-symbols-outlined text-base">folder_open</span>
            VIEW ALL PROJECTS
            <span
                class="material-symbols-outlined text-base group-hover:translate-x-1 transition-transform">arrow_forward</span>
        </a>
    </div>

</section>
