<section id="home" class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-16">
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
        <div class="flex flex-wrap gap-3 md:gap-4 items-center">
            <!-- BUTTON RESUME INDONESIA -->
            <a href="{{ !empty($resume?->resume_id_path) ? asset('storage/' . $resume->resume_id_path) : '#' }}"
                target="_blank" rel="noreferrer"
                class="inline-flex items-center gap-2 bg-white text-black border-2 md:border-4 border-black px-4 py-2.5 md:py-3.5 font-black uppercase text-xs md:text-sm shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] md:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition-all {{ empty($resume?->resume_id_path) ? 'opacity-40 pointer-events-none' : '' }}">
                <span class="material-symbols-outlined text-sm md:text-base">download</span>
                RESUME (ID){{ empty($resume?->resume_id_path) ? ' N/A' : '' }}
            </a>

            <!-- BUTTON RESUME ENGLISH -->
            <a href="{{ !empty($resume?->resume_en_path) ? asset('storage/' . $resume->resume_en_path) : '#' }}"
                target="_blank" rel="noreferrer"
                class="inline-flex items-center gap-2 bg-white text-black border-2 md:border-4 border-black px-4 py-2.5 md:py-3.5 font-black uppercase text-xs md:text-sm shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] md:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition-all {{ empty($resume?->resume_en_path) ? 'opacity-40 pointer-events-none' : '' }}">
                <span class="material-symbols-outlined text-sm md:text-base">download</span>
                RESUME (EN){{ empty($resume?->resume_en_path) ? ' N/A' : '' }}
            </a>

            <!-- BUTTON PORTFOLIO -->
            <a href="{{ route('admin.dashboard') }}"
                class="group inline-flex items-center gap-2 bg-black text-primary-container border-2 md:border-4 border-black px-4 py-2.5 md:py-3.5 font-black uppercase text-xs md:text-sm shadow-[4px_4px_0px_0px_rgba(204,255,0,1)] md:shadow-[6px_6px_0px_0px_rgba(204,255,0,1)] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition-all">
                <span class="material-symbols-outlined text-sm md:text-base">dashboard</span>
                EXPLORE PORTFOLIO
                <span
                    class="material-symbols-outlined text-sm group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
            </a>
        </div>
    </div>
    <div class="lg:col-span-4 relative" data-reveal style="--reveal-delay: 120ms;">
        <div
            class="border-4 md:border-8 border-black bg-surface-container shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] md:shadow-[12px_12px_0px_0px_rgba(0,0,0,1)] relative overflow-hidden h-[280px] sm:h-[350px] md:h-[450px] lg:h-[600px] comic-panel-clip">
            <div class="absolute inset-0 halftone"></div>
            <img class="w-full h-full object-cover grayscale contrast-125"
                data-alt="Dynamic comic book style illustration of a software architect Nurhasan wearing a tech-wear jacket against an explosive halftone background"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBlSQGtzGStP2t-jo4mqwDv3YlnaQU3cBoMcaDY5FopcUFjTTd71vfMuyVfngRKKtu56o2daejrW4c0FeFI36JxlVEVra1DWulN3_FGRdeCkI3dMAYnMTE5CGMxX5oEpDNsJKrw7TPGfrcKA29pW1updbi998S9lkj7DqC1rUnIX_U4BzEpqzpCaxmElEpTXg4TqH8aPZryrTXBvasEMflTRzC9zT7WGHobtZYL34QstOcouDWI9KSvl0dDTyOqrrsreulbIHG1I_wb" />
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
<!-- ORIGIN STORY & CHARACTER SHEET -->
<section class="mb-10">
    <div class="flex items-center gap-4 mb-4">
        <div class="h-1 bg-black flex-grow"></div>
        <h2 class="font-headline-lg text-black uppercase italic">ORIGIN STORY</h2>
        <div class="h-1 bg-black flex-grow"></div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white border-4 border-black p-8 shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] relative" data-reveal
            style="--reveal-delay: 0ms;">
            <div class="absolute top-4 right-4 text-primary text-4xl">
                <span class="material-symbols-outlined" data-weight="fill">verified_user</span>
            </div>
            <h3 class="font-headline-md mb-6 uppercase underline decoration-primary-container decoration-8">
                CHARACTER BIO</h3>
            <ul class="space-y-4 font-body-md font-bold uppercase">
                <li class="flex justify-between border-b-2 border-black/10 pb-2"><span>ALIAS:</span> <span
                        class="text-primary">NURHASAN</span></li>
                <li class="flex justify-between border-b-2 border-black/10 pb-2"><span>CLASS:</span> <span
                        class="text-primary">WEB ARCHITECT</span></li>
                <li class="flex justify-between border-b-2 border-black/10 pb-2"><span>STRENGTH:</span> <span
                        class="text-primary">99/100</span></li>
                <li class="flex justify-between border-b-2 border-black/10 pb-2"><span>PRECISION:</span> <span
                        class="text-primary">CRITICAL</span></li>
                <li class="flex justify-between border-b-2 border-black/10 pb-2"><span>BASE:</span> <span
                        class="text-primary">INDONESIA</span></li>
            </ul>
        </div>
        <div class="md:col-span-2 bg-white border-4 border-black p-8 shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] relative overflow-hidden"
            data-reveal style="--reveal-delay: 120ms;">
            <div class="absolute top-0 right-0 w-32 h-32 opacity-10">
                <div class="halftone w-full h-full"></div>
            </div>
            <h3 class="font-headline-md mb-6 uppercase">THE JOURNEY SO FAR</h3>
            <p class="font-body-lg text-black mb-6 leading-relaxed">
                Born from a passion for building modern digital experiences, Nurhasan works as a web developer focused
                on creating clean, functional, and scalable web applications. Using PHP, Python, Laravel, CodeIgniter,
                JavaScript, MySQL, and
                modern development tools, he builds systems that balance performance, usability, and maintainable
                architecture.
            </p>
            <p class="font-body-lg text-black italic">
                Good web development is not just about visuals. It's about creating experiences that work seamlessly,
                scale efficiently, and solve real problems
            </p>
        </div>
    </div>
</section>
