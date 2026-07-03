<!-- 5. FOOTER SECTION -->
<!-- px disesuaikan agar rapat mengikuti ujung luar layar laptop -->
<footer class="w-full mt-1 font-epilogue uppercase border-t border-zinc-200 bg-white relative z-10 px-4 sm:px-8 md:px-12 lg:px-16">
    <div class="w-full py-8">

        <!-- Baris Utama: Super padat, inline di desktop, terpusat di mobile -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-6 border-b border-zinc-100 w-full">
            
            <!-- Blok Kiri: Identitas Ringkas -->
            <div class="flex items-baseline gap-3 justify-center lg:justify-start">
                <h2 class="text-xl md:text-2xl font-black tracking-tighter text-zinc-900 leading-none">
                    NURHASAN<span class="text-zinc-400 font-normal">.</span>
                </h2>
                <span class="text-[9px] font-black tracking-widest text-zinc-400 hidden sm:inline">/ WEB ARCHITECT</span>
            </div>

            <!-- Blok Tengah: Kontak Horizontal Padat (Otomatis wrap jika layar menyusut) -->
            <div class="flex flex-wrap justify-center gap-x-6 gap-y-2 text-[10px] font-black tracking-wider text-zinc-500">
                <a href="mailto:hello.nurhasansz@gmail.com" class="group inline-flex items-center gap-1.5 hover:text-zinc-900 transition-colors duration-200">
                    <span class="material-symbols-outlined text-sm text-zinc-400 font-normal group-hover:text-zinc-900">mail</span>
                    hello.nurhasansz@gmail.com
                </a>
                <a href="https://github.com/Nurhasan12" target="_blank" rel="noopener noreferrer" class="group inline-flex items-center gap-1.5 hover:text-zinc-900 transition-colors duration-200">
                    <span class="material-symbols-outlined text-sm text-zinc-400 font-normal group-hover:text-zinc-900">code</span>
                    github.com/Nurhasan12
                </a>
                <a href="https://linkedin.com/in/nurhasans/" target="_blank" rel="noopener noreferrer" class="group inline-flex items-center gap-1.5 hover:text-zinc-900 transition-colors duration-200">
                    <span class="material-symbols-outlined text-sm text-zinc-400 font-normal group-hover:text-zinc-900">share</span>
                    linkedin.com/in/nurhasans/
                </a>
            </div>

            <!-- Blok Kanan: Status Badge Ringkas -->
            <div class="flex justify-center lg:justify-end flex-shrink-0">
                <div class="flex items-center gap-2 bg-zinc-50 border border-zinc-200/60 px-3 py-1 rounded-full shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 footer-pulse"></span>
                    <span class="text-[8px] font-black text-zinc-800 tracking-widest">OPEN TO WORK</span>
                </div>
            </div>

        </div>

        <!-- Baris Bawah: Copyright & Navigasi Terkompresi -->
        <div class="flex flex-col-reverse lg:flex-row items-center justify-between gap-4 mt-5 w-full">
            <!-- Copyright -->
            <p class="text-[8px] font-medium text-zinc-400 tracking-wide text-center lg:text-left">
                © 2026 NURHASAN · MISSION EDITION NO. 402 · ALL RIGHTS RESERVED
            </p>
            
            <!-- Menu Tautan -->
            <div class="flex flex-wrap justify-center gap-x-5 gap-y-1 text-[9px] font-black text-zinc-400 tracking-widest">
                @foreach (['Home' => 'home', 'Projects' => 'experience', 'Story' => 'about', 'Contact' => 'contact'] as $label => $id)
                    <a href="#{{ $id }}" class="group relative hover:text-zinc-900 transition-colors duration-200 py-0.5">
                        {{ $label }}
                        <span class="absolute bottom-0 left-0 w-0 h-[1px] bg-zinc-900 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                @endforeach
            </div>
        </div>

    </div>
</footer>

<style>
    .footer-pulse { animation: fpulse 2s ease-in-out infinite; }
    @keyframes fpulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.3; transform: scale(0.8); } }
</style>