<footer class="w-full mt-10 font-epilogue uppercase">

    {{-- <div class="h-1 bg-primary-container w-full"></div> --}}
    <div class="h-3 bg-black w-full"></div>

    <div class="bg-white dark:bg-zinc-900 px-6 md:px-16 py-8">

        {{-- Single row: semua dalam satu baris --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">

            {{-- Kiri: nama --}}
            <h2
                class="text-3xl md:text-5xl font-black italic leading-none text-black dark:text-white tracking-tight flex-shrink-0">
                NURHASAN
            </h2>

            {{-- Tengah: kontak --}}
            <div class="flex flex-wrap gap-x-6 gap-y-2 text-[10px] font-black tracking-widest">
                <a href="mailto:nurhasan@email.com"
                    class="flex items-center gap-1.5 text-black dark:text-white hover:text-primary-container transition-colors duration-200 group">
                    <span class="material-symbols-outlined text-xs bg-black text-primary-container p-0.5">mail</span>
                    nurhasan@email.com
                </a>
                <a href="https://github.com/nurhasan" target="_blank"
                    class="flex items-center gap-1.5 text-black dark:text-white hover:text-primary-container transition-colors duration-200">
                    <span class="material-symbols-outlined text-xs bg-black text-primary-container p-0.5">code</span>
                    github.com/nurhasan
                </a>
                <a href="https://linkedin.com/in/nurhasan" target="_blank"
                    class="flex items-center gap-1.5 text-black dark:text-white hover:text-primary-container transition-colors duration-200">
                    <span class="material-symbols-outlined text-xs bg-black text-primary-container p-0.5">work</span>
                    linkedin/nurhasan
                </a>
            </div>

            {{-- Kanan: status + copyright --}}
            <div class="flex items-center gap-4 flex-shrink-0">
                <div class="flex items-center gap-1.5 border-2 border-black dark:border-white px-3 py-1">
                    <span class="w-2 h-2 rounded-full bg-green-500 footer-pulse flex-shrink-0"></span>
                    <span class="text-[9px] font-black text-black dark:text-white tracking-widest">OPEN TO WORK</span>
                </div>
                <div
                    class="border border-red-600 text-red-600 text-[7px] font-black px-1.5 py-0.5 rotate-[-2deg] opacity-60">
                    CLASSIFIED</div>
            </div>

        </div>

        {{-- Garis tipis + copyright --}}
        <div class="flex items-center justify-between mt-6 pt-4 border-t-2 border-black dark:border-white">
            <p class="text-[8px] font-black text-zinc-400 tracking-widest">© 2026 NURHASAN · EDITION NO.1 · ALL RIGHTS
                RESERVED</p>
            <div class="flex gap-4 text-[9px] font-black text-zinc-400">
                @foreach (['Index', 'Experience', 'Projects', 'Skills', 'Education', 'Contact'] as $nav)
                    <a href="#{{ strtolower($nav) }}"
                        class="hover:text-black dark:hover:text-white transition-colors duration-150">{{ $nav }}</a>
                @endforeach
            </div>
        </div>

    </div>

    <div class="h-3 bg-black w-full"></div>
    {{-- <div class="h-1 bg-primary-container w-full"></div> --}}

</footer>

<style>
    .footer-pulse {
        animation: fpulse 2s ease-in-out infinite;
    }

    @keyframes fpulse {

        0%,
        100% {
            opacity: 1;
            transform: scale(1);
        }

        50% {
            opacity: 0.4;
            transform: scale(0.7);
        }
    }
</style>
