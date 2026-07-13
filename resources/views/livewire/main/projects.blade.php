<!-- 2. PROJECTS (ISSUES) -->
<section class="reveal mb-5 md:mb-10 relative active w-full max-w-full mx-auto px-0"
    id="projects">
    <div class="absolute inset-0 halftone opacity-5 pointer-events-none"></div>

    <!-- Header Section -->
    <!-- Header Section: Dipadukan agar sejajar dan konsisten dengan section lainnya -->
    <div class="border-b-4 border-black mb-10 pb-3 relative z-10 w-full" data-reveal style="--reveal-delay: 0ms;">
        <!-- JUDUL: Mengikuti gaya font-headline, italic, tebal, dan ukuran besar yang konsisten -->
        <h2 class="font-headline-lg text-zinc-900 uppercase italic font-black text-2xl sm:text-4xl md:text-5xl tracking-tighter">
            LATEST <span class="bg-primary-container inline-block text-zinc-400 not-italic font-normal">PROJECT</span>
        </h2>

        <!-- SUB-HEADER: Tetap satu baris flex-row untuk menjaga keselarasan dari mobile sampai desktop -->
        <div class="flex justify-between items-center mt-2 gap-2 text-[9px] sm:text-[10px] font-black uppercase text-zinc-500">
            
            <!-- SISI KIRI: Mengikuti volume edisi, otomatis ringkas di HP -->
            <span class="tracking-[0.1em] sm:tracking-[0.2em] shrink-0">
                <span class="sm:hidden">CITY ED. • VOL. 88</span>
                <span class="hidden sm:inline">CITY EDITION • VOL. 88 • NO. 402</span>
            </span>

            <!-- SISI KANAN: Keterangan sorting/arsip dengan gaya minimalis modern -->
            <span class="tracking-wider shrink-0 text-right text-zinc-400">
                SORTED BY: RELEASE DATE;
            </span>

        </div>
    </div>

    <!-- Container List -->
    <div class="flex flex-col gap-6 md:gap-8 relative z-10 w-full">
        @foreach ($projects as $project)
            <div class="reveal group w-full" data-reveal style="--reveal-delay: {{ $loop->index * 80 }}ms;">
                <!-- Menggunakan w-full dan gap yang pas agar gambar di kiri dan konten mengambil sisa ruang sampai pojok kanan -->
                <div
                    class="flex flex-col md:flex-row items-start bg-transparent gap-6 md:gap-10 w-full transition-all duration-300">

                    <!-- Image Area: w-3/12 untuk desktop tetap proporsional -->
                    <div
                        class="w-full md:w-3/12 h-48 md:h-44 relative overflow-hidden bg-zinc-100 rounded-xl shadow-sm shrink-0">
                        <img alt="{{ $project->title }}"
                            class="w-full h-full object-cover group-hover:scale-103 transition-all duration-700"
                            src="{{ $project->asset ? asset('storage/' . $project->asset) : asset('storage/coomingsoon.png') }}" />

                        <!-- Issue Number Badge -->
                        <div
                            class="absolute top-3 left-3 bg-zinc-900/90 backdrop-blur px-2.5 py-0.5 rounded text-[9px] font-bold tracking-widest text-white z-20">
                            #{{ sprintf('%02d', $loop->iteration) }}
                        </div>
                    </div>

                    <!-- Content Area: Diubah menjadi w-full dan w-md:9/12 agar memanjang sampai pojok -->
                    <div class="w-full md:w-9/12 flex flex-col justify-start pt-1">
                        <h3
                            class="text-xl md:text-2xl font-black uppercase text-zinc-900 mb-2 tracking-tight leading-snug">
                            {{ $project->title }}
                        </h3>
                        <!-- text-justify untuk rata kanan-kiri, dan w-full agar memanjang penuh hingga hampir pojok -->
                        <p
                            class="mb-4 text-zinc-500 font-normal leading-relaxed text-xs md:text-sm text-justify w-full">
                            {{ $project->brief }}
                        </p>

                        <!-- Tech Stack Tags -->
                        <div class="flex flex-wrap gap-1.5 mb-4">
                            @foreach ($project->tech_stack as $tech)
                                <span
                                    class="px-2.5 py-0.5 text-[9px] md:text-[10px] font-medium uppercase bg-zinc-100 text-zinc-500 rounded tracking-wide">
                                    {{ $tech }}
                                </span>
                            @endforeach
                        </div>

                        <!-- Action Button -->
                        @if (!empty($project->documentation))
                            <a href="{{ $project->documentation }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 text-zinc-900 font-bold uppercase tracking-wider text-xs hover:text-zinc-500 transition-colors w-fit">
                                View Project <span class="text-sm font-normal">→</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination Links -->
    <div class="mt-8 flex justify-center w-full">
        {{ $projects->links('components.pagination') }}
    </div>

    <!-- Bottom CTA Archive -->

    <div class="flex justify-center mt-12 w-full">
        <a class="group relative inline-flex items-center gap-2 text-zinc-400 hover:text-zinc-900 font-black uppercase tracking-widest text-[10px] sm:text-xs transition-colors py-2"
            href="{{ route('admin.projects') }}">
            <span class="material-symbols-outlined text-sm font-normal">folder_open</span>
            VIEW ALL ARCHIVES
            <span class="text-xs transition-transform duration-300 group-hover:translate-x-1 font-normal">→</span>
            <span class="absolute bottom-0 left-0 w-0 h-[1px] bg-zinc-900 transition-all duration-300 group-hover:w-full"></span>
        </a>
    </div>
</section>
