<!-- 4. EDUCATION SECTION -->
<!-- Dikunci dengan max-w-5xl dan mx-auto agar tetap terpusat di tengah layar secara seimbang -->
<section class="reveal mb-5 md:mb-10 relative active w-full mx-auto px-4 sm:px-8" id="education">
    <div class="absolute inset-0 halftone opacity-[0.03] pointer-events-none"></div>

    <!-- Header Section: Mengikuti standarisasi header baru yang konsisten -->
    <div class="border-b-4 border-black mb-10 pb-3 relative z-10 w-full" data-reveal style="--reveal-delay: 0ms;">
        <h2 class="font-headline-lg text-zinc-900 uppercase italic font-black text-2xl sm:text-4xl md:text-5xl tracking-tighter">
            ACADEMIC <span class="text-zinc-400 not-italic font-normal">TIMELINE</span>
        </h2>
        <div class="flex justify-between items-center mt-2 gap-2 text-[9px] sm:text-[10px] font-black uppercase text-zinc-500">
            <span class="tracking-[0.1em] sm:tracking-[0.2em] shrink-0">
                <span class="sm:hidden">EDU ED. • VOL. 88</span>
                <span class="hidden sm:inline">EDUCATION EDITION • VOL. 88 • NO. 505</span>
            </span>
            <span class="tracking-wider shrink-0 text-right text-zinc-400">RECORDS: VERIFIED;</span>
        </div>
    </div>

    <!-- Kotak Utama Kontainer: Menggunakan bg-zinc-50/50 lembut tanpa border kasar -->
    <div class="w-full bg-zinc-50/50 p-6 sm:p-8 md:p-12 rounded-2xl border border-zinc-100/80 relative z-10 mx-auto"
        data-reveal style="--reveal-delay: 100ms;">

        <!-- GRID UTAMA: 2 Kolom Asimetris Seimbang (4 Kolom Foto, 8 Kolom Detail) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 md:gap-12 items-start">
            
            <!-- SISI KIRI: FOTO PROFIL MINIMALIS (4/12 Kolom) -->
            <div class="lg:col-span-4 flex flex-col items-center" data-reveal style="--reveal-delay: 180ms;">
                <div class="bg-white border border-zinc-200/80 p-2 rounded-2xl shadow-xl shadow-zinc-200/40 w-full max-w-[260px] lg:max-w-full">
                    <div class="aspect-square bg-zinc-100 overflow-hidden rounded-xl relative">
                        <div class="absolute inset-0 halftone opacity-[0.02]"></div>
                        <!-- Foto Profil Berwarna Asli Tanpa Efek Grayscale Komik -->
                        <img alt="Portrait of Nurhasan" class="w-full h-full object-cover transition-transform duration-500 hover:scale-102"
                            src="{{ asset('Nurhasan.jpg') }}" />
                    </div>
                </div>
                <h3 class="mt-4 text-xs font-black uppercase tracking-widest text-zinc-800 text-center flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-zinc-900 rounded-full"></span> NURHASAN
                </h3>
                <p class="text-[9px] font-bold tracking-widest text-zinc-400 mt-1 uppercase">WEB ARCHITECT</p>
            </div>

            <!-- SISI KANAN: DETAIL LINIMASA PENDIDIKAN (8/12 Kolom) -->
            <div class="lg:col-span-8 w-full" data-reveal style="--reveal-delay: 260ms;">
                <h3 class="text-xs font-bold uppercase tracking-widest text-zinc-400 mb-8 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-zinc-400 rounded-full"></span> QUALIFICATIONS & CREDENTIALS
                </h3>
                
                <div class="space-y-8 md:space-y-10 relative border-l border-zinc-200/80 pl-6 sm:pl-8 ml-2">

                    <!-- ITEM EDUKASI 1: Universitas Utama -->
                    <div class="relative" data-reveal style="--reveal-delay: 320ms;">
                        <!-- Penanda Titik Garis Waktu Minimalis -->
                        <div class="absolute -left-[29px] sm:active:-left-[37px] top-1 w-2.5 h-2.5 bg-zinc-900 rounded-full border-4 border-white box-content shadow-sm"></div>
                        
                        <div class="space-y-1">
                            <p class="text-[9px] font-bold uppercase tracking-wider text-zinc-400">INSTITUTION</p>
                            <h4 class="text-sm sm:text-base font-black uppercase text-zinc-900 tracking-tight leading-tight">
                                SULTAN AGUNG ISLAMIC UNIVERSITY (UNISSULA)
                            </h4>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-4 pt-4 border-t border-zinc-100">
                            <div>
                                <p class="text-[9px] font-bold uppercase tracking-wider text-zinc-400 mb-0.5">MAJOR / DEGREE</p>
                                <p class="text-xs font-bold uppercase text-zinc-700">BACHELOR OF INFORMATICS ENGINEERING</p>
                            </div>
                            <div>
                                <p class="text-[9px] font-bold uppercase tracking-wider text-zinc-400 mb-0.5">PERIOD & PERFORMANCE</p>
                                <p class="text-xs font-black uppercase text-zinc-900 tracking-wide">2022 - 2026 · GPA 3.80</p>
                            </div>
                        </div>
                    </div>

                    <!-- ITEM EDUKASI 2: Pertukaran Mahasiswa -->
                    <div class="relative" data-reveal style="--reveal-delay: 420ms;">
                        <!-- Penanda Titik Garis Waktu Minimalis -->
                        <div class="absolute -left-[29px] sm:active:-left-[37px] top-1 w-2.5 h-2.5 bg-zinc-400 rounded-full border-4 border-white box-content shadow-sm"></div>
                        
                        <div class="space-y-1">
                            <p class="text-[9px] font-bold uppercase tracking-wider text-zinc-400">EXCHANGE PROGRAM</p>
                            <h4 class="text-sm sm:text-base font-black uppercase text-zinc-900 tracking-tight leading-tight">
                                SAM RATULANGI UNIVERSITY, MANADO
                            </h4>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-4 pt-4 border-t border-zinc-100">
                            <div>
                                <p class="text-[9px] font-bold uppercase tracking-wider text-zinc-400 mb-0.5">PROGRAM SCHEME</p>
                                <p class="text-xs font-bold uppercase text-zinc-700">MERDEKA STUDENT EXCHANGE (PMM BATCH 4)</p>
                            </div>
                            <div>
                                <p class="text-[9px] font-bold uppercase tracking-wider text-zinc-400 mb-0.5">PERIOD</p>
                                <p class="text-xs font-black uppercase text-zinc-900 tracking-wide">FEB - JUNE 2024</p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- FOOTER / TECHNICAL WARNING BOX -->
                <div class="mt-10 p-4 rounded-xl border border-zinc-200 bg-white/60 shadow-sm" data-reveal
                    style="--reveal-delay: 520ms;">
                    <p class="text-[10px] sm:text-xs font-bold text-zinc-500 uppercase leading-relaxed tracking-wide text-justify">
                        <span class="text-zinc-900 font-black">CORE COMPETENCY NOTE:</span> THIS INDIVIDUAL FOCUSES ON FULLSTACK SOLUTIONS, ARMED WITH LARAVEL, PYTHON, AND APPLIED MACHINE LEARNING SYSTEM ANALYSIS — TURNING COMPLEX LOGICAL PROBLEMS INTO CLEAN, SCALABLE DEPLOYABLE ARCHITECTURE.
                    </p>
                </div>
            </div>
            
        </div>
    </div>
</section>