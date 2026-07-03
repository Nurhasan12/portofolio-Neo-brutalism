<!-- 2. EXPERIENCE (ISSUES / RECORDS) -->
<!-- Menggunakan max-w-full, w-full, dan px-0 agar benar-benar meledak lebar penuh mengikuti screen laptop -->
<section class="reveal mb-5 md:mb-10 relative active w-full max-w-full mx-auto px-0" id="experience">
    <!-- Dekorasi latar belakang halftone yang sangat halus -->
    <div class="absolute inset-0 halftone opacity-[0.03] pointer-events-none"></div>

    <!-- Header Section: Dipadukan agar sejajar dan konsisten dengan bagian Contact -->
    <div class="border-b-4 border-black mb-10 pb-3 relative z-10 w-full" data-reveal style="--reveal-delay: 0ms;">
        <!-- JUDUL: Mengikuti gaya font-headline, italic, dan ukuran besar yang tegas -->
        <h2 class="font-headline-lg text-zinc-900 uppercase italic font-black text-2xl sm:text-4xl md:text-5xl tracking-tighter">
            EXPERIENCE <span class="bg-primary-container text-zinc-400 not-italic font-normal">RECORD</span>
        </h2>

        <!-- SUB-HEADER: Sejajar sempurna antara sisi kiri dan sisi kanan dari mobile sampai desktop -->
        <div class="flex justify-between items-center mt-2 gap-2 text-[9px] sm:text-[10px] font-black uppercase text-zinc-500">
            
            <!-- SISI KIRI: Sinkron dengan volume edisi, otomatis ringkas di HP -->
            <span class="tracking-[0.1em] sm:tracking-[0.2em] shrink-0">
                <span class="sm:hidden">MISSION ED. • VOL. 88</span>
                <span class="hidden sm:inline">MISSION EDITION • VOL. 88 • NO. 402</span>
            </span>

            <!-- SISI KANAN: Status operasional militer/arsip modern -->
            <span class="tracking-wider shrink-0 text-right text-zinc-400">
                LOGS: VERIFIED;
            </span>

        </div>
    </div>

    @if ($experiences->isEmpty())
        <div
            class="p-8 text-zinc-400 font-bold uppercase tracking-widest text-xs bg-zinc-50/80 rounded-2xl border border-zinc-100 text-center w-full">
            No experience entries yet.
        </div>
    @else
        <!-- Space Timeline Container -->
        <div class="relative z-10 w-full">
            <!-- Vertical Spine: Garis timeline vertikal utama -->
            <div class="absolute left-4 md:left-12 top-4 bottom-4 w-[1px] bg-zinc-200 z-0"></div>

            <div class="relative z-10 w-full">
                @foreach ($experiences as $experience)
                    @php
                        $descriptionItems = collect($experience->description ?? [])
                            ->filter(fn($item) => filled($item))
                            ->values();
                        $dateRange = $experience->start_date ? $experience->start_date->format('M Y') : '';
                        $dateRange .=
                            ' — ' . ($experience->end_date ? $experience->end_date->format('M Y') : 'Present');
                    @endphp

                    <!-- Experience Item Wrapper -->
                    <div class="relative pl-10 md:pl-24 w-full group" data-reveal
                        style="--reveal-delay: {{ $loop->index * 80 }}ms;">

                        <!-- Timeline Marker -->
                        <div
                            class="absolute left-[12px] md:left-[44px] top-8 w-2 h-2 bg-zinc-300 group-hover:bg-zinc-900 rounded-full z-20 transition-all duration-300 group-hover:scale-125">
                        </div>

                        <!-- Main Card Content: w-full tanpa batas maksimal agar melebar ke pojok luar screen -->
                        <div
                            class="flex flex-col md:flex-row gap-5 md:gap-8 items-start bg-zinc-50/50 hover:bg-white p-5 md:p-8 rounded-2xl border border-transparent hover:border-zinc-100 hover:shadow-xl hover:shadow-zinc-200/30 w-full transition-all duration-500">

                            <!-- Icon Area -->
                            <div class="flex-none">
                                <div
                                    class="w-12 h-12 md:w-14 md:h-14 bg-white border border-zinc-100 shadow-sm rounded-xl flex items-center justify-center text-zinc-500 transition-all duration-500 group-hover:bg-zinc-950 group-hover:text-white group-hover:border-transparent">
                                    <span class="material-symbols-outlined text-xl md:text-2xl">
                                        @if (Str::contains(Str::lower($experience->position), ['fullstack', 'developer', 'engineer', 'ops']))
                                            terminal
                                        @elseif(Str::contains(Str::lower($experience->position), ['support', 'it']))
                                            settings_suggest
                                        @else
                                            grid_view
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <!-- Text Content Area: w-full untuk memaksimalkan perataan text-justify -->
                            <div class="flex-grow w-full">
                                <div class="flex flex-col md:flex-row md:items-start justify-between mb-3 gap-2 w-full">
                                    <div>
                                        <h3
                                            class="text-lg md:text-xl font-black uppercase text-zinc-900 tracking-tight leading-none mb-2">
                                            {{ $experience->position }}
                                        </h3>
                                        <div class="flex flex-wrap items-center gap-2.5">
                                            <span class="text-blue-600 font-bold uppercase tracking-wider text-[10px]">
                                                {{ $experience->company_name }}
                                            </span>
                                            <span
                                                class="text-zinc-300 font-normal text-[10px] sm:inline hidden">•</span>
                                            <span
                                                class="text-zinc-400 font-semibold uppercase tracking-wide text-[9px] md:text-[10px]">
                                                {{ $dateRange }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Status Badge -->
                                    @if ($experience->status)
                                        <div
                                            class="text-[8px] md:text-[9px] font-bold uppercase tracking-widest px-2.5 py-0.5 rounded-full {{ Str::lower($experience->status) == 'active' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-400 border border-zinc-200/60' }} w-fit md:mt-0 mt-1">
                                            {{ $experience->status }}
                                        </div>
                                    @endif
                                </div>

                                <!-- Description List -->
                                @if ($descriptionItems->isNotEmpty())
                                    <ul class="space-y-2 mb-4 w-full pt-2">
                                        @foreach ($descriptionItems->take(5) as $description)
                                            <li
                                                class="flex gap-2.5 items-start text-zinc-500 font-normal leading-relaxed text-xs text-justify w-full">
                                                <span class="text-zinc-300 pt-0.5 font-bold shrink-0">—</span>
                                                <span class="w-full text-zinc-600">{{ $description }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                <!-- Technologies Used Tags -->
                                @if (($experience->technologies ?? []) !== [] && filled($experience->technologies))
                                    <div class="flex flex-wrap gap-1.5 mb-5">
                                        @foreach (collect($experience->technologies)->filter()->take(6) as $technology)
                                            <span
                                                class="px-2.5 py-0.5 text-[9px] font-medium uppercase bg-white border border-zinc-100 text-zinc-500 rounded-md shadow-sm">
                                                {{ $technology }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <!-- Action Buttons Links -->
                                <div class="flex gap-5 items-center border-t border-zinc-100 pt-4 w-full">
                                    @if ($experience->certificate_path)
                                        <a href="{{ asset('storage/' . $experience->certificate_path) }}"
                                            target="_blank" rel="noreferrer"
                                            class="inline-flex items-center gap-1.5 text-zinc-900 font-bold uppercase tracking-wider text-[10px] hover:text-zinc-500 transition-colors">
                                            <span
                                                class="material-symbols-outlined text-xs font-normal">description</span>
                                            Certificate <span class="font-normal text-xs text-zinc-300">→</span>
                                        </a>
                                    @endif

                                    <a href="#"
                                        class="inline-flex items-center gap-1.5 text-zinc-400 font-bold uppercase tracking-wider text-[10px] hover:text-zinc-900 transition-colors">
                                        <span class="material-symbols-outlined text-xs font-normal">visibility</span>
                                        Intel Details
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Garis Pemisah Modern Semakin Terlihat Jelas & Membentang Penuh -->
                        @if (!$loop->last)
                            <div class="my-6 ml-0 border-b border-zinc-200 w-full"></div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Bottom CTA Full Experience Archive -->
    <!-- Bottom CTA Full Experience Archive -->
    <div class="flex justify-center mt-12 w-full">
        <a class="group relative inline-flex items-center gap-2 text-zinc-400 hover:text-zinc-900 font-black uppercase tracking-widest text-[10px] sm:text-xs transition-colors py-2"
            href="{{ route('admin.experience') }}">
            <span class="material-symbols-outlined text-sm font-normal">folder_open</span>
            VIEW ALL EXPERIENCE LOGS
            <span class="text-xs transition-transform duration-300 group-hover:translate-x-1 font-normal">→</span>
            <span class="absolute bottom-0 left-0 w-0 h-[1px] bg-zinc-900 transition-all duration-300 group-hover:w-full"></span>
        </a>
    </div>
</section>
