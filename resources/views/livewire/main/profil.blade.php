<section id="home" class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-5">
    <div class="lg:col-span-8 flex flex-col justify-center" data-reveal style="--reveal-delay: 0ms;">
        <div
            class="inline-block bg-black text-primary-container px-2 py-1 text-xs md:px-4 md:py-2 font-headline-md uppercase mb-3 md:mb-4 w-fit border-2 border-black shadow-[4px_4px_0px_0px_rgba(204,255,0,1)]">
            EXTRA! EXTRA!
        </div>
        <h1
            class="font-headline-xl text-black uppercase mb-4 md:mb-6 leading-[0.85] break-words text-5xl md:text-7xl lg:text-8xl">
            THE <br /> NURHASAN <br /> <span class="bg-primary-container px-2">CHRONICLE</span>
        </h1>
        <p
            class="font-body-lg text-black max-w-2xl mb-6 md:mb-8 border-l-4 md:border-l-8 border-black pl-4 md:pl-6 text-sm md:text-base">
            LATEST ISSUE: LOCAL DEVELOPER TURNS LOGIC INTO LIVING INTERFACES.
            Nurhasan crafts fullstack solutions from database to pixel that are
            fast, functional, and impossible to ignore.
        </p>
        <!-- Action Buttons Group: Tampilan Tombol yang Dibuat Clean & Premium -->
        <div class="flex flex-wrap gap-3 md:gap-4 items-center">
            <!-- LINKEDIN BUTTON -->
            <a href="https://www.linkedin.com/in/nurhasans/" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center gap-2 bg-white text-zinc-800 border border-zinc-200 px-4 py-3 rounded-xl font-bold uppercase text-xs shadow-sm hover:text-zinc-900 hover:border-zinc-400 hover:shadow transition-all">
                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                </svg>
                LINKEDIN
            </a>

            <!-- GITHUB BUTTON -->
            <a href="https://github.com/Nurhasan12" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center gap-2 bg-white text-zinc-800 border border-zinc-200 px-4 py-3 rounded-xl font-bold uppercase text-xs shadow-sm hover:text-zinc-900 hover:border-zinc-400 hover:shadow transition-all">
                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12" />
                </svg>
                GITHUB
            </a>

            <!-- RESUME REQUEST BUTTON -->
            <!-- Mengubah button menjadi tag 'a' agar bisa langsung mengeksekusi download file -->
            @if (!empty($resume?->resume_id_path) || !empty($resume?->resume_en_path))
                <a href="{{ asset('storage/' . ($resume->resume_id_path ?? $resume->resume_en_path)) }}" 
                download="Resume_Nurhasan_{{ !empty($resume->resume_id_path) ? 'ID' : 'EN' }}"
                class="inline-flex items-center gap-2 bg-white text-zinc-800 border border-zinc-200 px-4 py-3 rounded-xl font-bold uppercase text-xs shadow-sm hover:text-zinc-900 hover:border-zinc-400 hover:shadow transition-all">
                    <!-- Ikon diganti dari 'lock' menjadi 'download' karena sifat aksinya sudah berubah -->
                    <span class="material-symbols-outlined text-sm">download</span>
                    RESUME
                </a>
            @else
                <!-- Tampilan tombol ketika file resume benar-benar kosong di database (N/A) -->
                <button type="button" disabled
                        class="inline-flex items-center gap-2 bg-white text-zinc-800 border border-zinc-200 px-4 py-3 rounded-xl font-bold uppercase text-xs opacity-40 pointer-events-none">
                    <span class="material-symbols-outlined text-sm">block</span>
                    RESUME N/A
                </button>
            @endif
        </div>
    </div>
    <div class="lg:col-span-4 relative" data-reveal style="--reveal-delay: 120ms;">
        <div
            class="border-4 md:border-8 border-black bg-surface-container shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] md:shadow-[12px_12px_0px_0px_rgba(0,0,0,1)] relative overflow-hidden h-[280px] sm:h-[350px] md:h-[450px] lg:h-[600px] comic-panel-clip">
            <div class="absolute inset-0 halftone"></div>
            <img class="w-full h-full object-cover grayscale contrast-125"
                data-alt="Dynamic comic book style illustration of a software architect Nurhasan wearing a tech-wear jacket against an explosive halftone background"
                src="{{ asset('Nurhasan.jpg') }}" />
            <div class="absolute bottom-0 left-0 right-0 bg-primary-container border-t-4 border-black p-4 text-center">
                <span class="font-headline-md italic uppercase">THE ARCHITECT</span>
            </div>
        </div>
        <!-- Speech Bubble -->
        <div class="absolute -top-10 -left-10 hidden xl:block">
            <div class="bg-white border-4 border-black p-6 rounded-3xl relative shadow-[6px_6px_0px_0px_rgba(0,0,0,1)]">
                <p class="font-epilogue font-bold text-black uppercase leading-tight">"CODE IS THE <br /> NEW
                    CANVAS!"</p>
                <div
                    class="speech-bubble-tail absolute -bottom-4 right-8 w-8 h-8 bg-white border-r-4 border-b-4 border-black rotate-45">
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    @keyframes resumeModalFadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes resumeModalPopIn {
        from {
            opacity: 0;
            transform: translateY(14px) scale(0.98);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .resume-modal-backdrop {
        animation: resumeModalFadeIn 180ms ease-out both;
    }

    .resume-modal-panel {
        animation: resumeModalPopIn 220ms ease-out both;
    }
</style>

<!-- ORIGIN STORY & CHARACTER SHEET -->
<section class="reveal mb-10 md:mb-10 relative active w-full max-w-full mx-auto px-0" id="about">
    <div class="absolute inset-0 halftone opacity-[0.03] pointer-events-none"></div>

    <!-- Header Section: Mengikuti standarisasi header Contact & Experience -->
    <div class="flex items-center gap-4 mb-4">
        <div class="h-1 bg-black flex-grow"></div>
        <h2 class="font-headline-lg text-black uppercase italic">ORIGIN STORY</h2>
        <div class="h-1 bg-black flex-grow"></div>
    </div>

    <!-- Grid Container: Menggunakan struktur seimbang dengan tinggi kartu otomatis rata (items-stretch) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 relative z-10 w-full items-stretch">
    
    <!-- SISI KIRI: Character Bio (1/3 Kolom) -->
    <div class="w-full bg-zinc-50/50 p-6 md:p-8 rounded-2xl border border-zinc-100/80 flex flex-col justify-between relative" data-reveal style="--reveal-delay: 80ms;">
        <div class="absolute top-6 right-6 text-zinc-400">
            <span class="material-symbols-outlined text-xl">verified_user</span>
        </div>
        
        <div>
            <h3 class="text-xs font-bold uppercase tracking-widest text-zinc-400 mb-6 flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-zinc-900 rounded-full"></span> CHARACTER BIO
            </h3>
            <ul class="space-y-4 text-xs font-bold uppercase text-zinc-700">
                <li class="flex justify-between border-b border-zinc-200/60 pb-2.5">
                    <span class="text-zinc-400 font-medium">ALIAS:</span> 
                    <span class="text-zinc-900 font-black">NURHASAN</span>
                </li>
                <li class="flex justify-between border-b border-zinc-200/60 pb-2.5">
                    <span class="text-zinc-400 font-medium">CLASS:</span> 
                    <span class="text-zinc-900 font-black">WEB ARCHITECT</span>
                </li>
                <li class="flex justify-between border-b border-zinc-200/60 pb-2.5">
                    <span class="text-zinc-400 font-medium">STRENGTH:</span> 
                    <span class="text-zinc-900 font-black">99/100</span>
                </li>
                <li class="flex justify-between border-b border-zinc-200/60 pb-2.5">
                    <span class="text-zinc-400 font-medium">PRECISION:</span> 
                    <span class="text-zinc-900 font-black">CRITICAL</span>
                </li>
                <li class="flex justify-between pb-1">
                    <span class="text-zinc-400 font-medium">BASE:</span> 
                    <span class="text-zinc-900 font-black">INDONESIA</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- SISI KANAN: The Journey (2/3 Kolom) -->
    <!-- Diberi modul bg-zinc-50/50 dan p-6 md:p-8 yang sama agar visualnya seimbang sempurna -->
    <div class="md:col-span-2 w-full bg-zinc-50/50 p-6 md:p-8 rounded-2xl border border-zinc-100/80 flex flex-col justify-between" data-reveal style="--reveal-delay: 160ms;">
        <div>
            <h3 class="text-xs font-bold uppercase tracking-widest text-zinc-400 mb-6 flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-zinc-400 rounded-full"></span> THE JOURNEY SO FAR
            </h3>
            <p class="text-zinc-600 font-normal leading-relaxed text-xs md:text-sm text-justify w-full mb-6">
                Born from a passion for building modern digital experiences, Nurhasan works as a web developer focused
                on creating clean, functional, and scalable web applications. Using PHP, Python, Laravel, CodeIgniter,
                JavaScript, MySQL, and modern development tools, he builds systems that balance performance, usability, 
                and maintainable architecture.
            </p>
        </div>
        
        <!-- Quote/Filosofi: Ditaruh di bagian bawah kartu untuk mengunci ruang kosong -->
        <p class="text-zinc-400 font-medium italic text-xs md:text-sm text-justify w-full border-l-2 border-zinc-300 pl-4 leading-relaxed mt-auto bg-white/40 p-3 rounded-xl border border-zinc-100">
            "Good web development is not just about visuals. It's about creating experiences that work seamlessly,
            scale efficiently, and solve real problems."
        </p>
    </div>

</div>
</section>
