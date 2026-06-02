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
        <div class="flex flex-wrap gap-2 md:gap-4 items-center">
            <!-- BUTTON LINKEDIN -->
            <a href="{{ 'https://www.linkedin.com/in/nurhasans/' }}" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center gap-1.5 bg-white text-black border-2 md:border-4 border-black px-3 py-2 md:px-4 md:py-3.5 font-black uppercase text-[10px] md:text-sm shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] md:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition-all">
                <svg class="w-3 h-3 md:w-4 md:h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                </svg>
                LINKEDIN
            </a>

            <!-- BUTTON GITHUB -->
            <a href="{{ 'https://github.com/Nurhasan12' }}" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center gap-1.5 bg-white text-black border-2 md:border-4 border-black px-3 py-2 md:px-4 md:py-3.5 font-black uppercase text-[10px] md:text-sm shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] md:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition-all">
                <svg class="w-3 h-3 md:w-4 md:h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12" />
                </svg>
                GITHUB
            </a>

            <!-- BUTTON RESUME REQUEST -->
            <button type="button"
                wire:click="prepareResumeRequest('{{ !empty($resume?->resume_id_path) ? 'id' : 'en' }}')"
                {{ empty($resume?->resume_id_path) && empty($resume?->resume_en_path) ? 'disabled' : '' }}
                class="inline-flex items-center gap-1.5 bg-white text-black border-2 md:border-4 border-black px-3 py-2 md:px-4 md:py-3.5 font-black uppercase text-[10px] md:text-sm shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] md:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition-all {{ empty($resume?->resume_id_path) && empty($resume?->resume_en_path) ? 'opacity-40 pointer-events-none' : '' }}">
                <span class="material-symbols-outlined text-xs md:text-base">lock</span>
                RESUME{{ empty($resume?->resume_id_path) && empty($resume?->resume_en_path) ? ' N/A' : '' }}
            </button>

            <!-- BUTTON PORTFOLIO -->
            <a href="{{ route('admin.dashboard') }}"
                class="group inline-flex items-center gap-1.5 bg-black text-primary-container border-2 md:border-4 border-black px-3 py-2 md:px-4 md:py-3.5 font-black uppercase text-[10px] md:text-sm shadow-[3px_3px_0px_0px_rgba(204,255,0,1)] md:shadow-[6px_6px_0px_0px_rgba(204,255,0,1)] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition-all">
                <span class="material-symbols-outlined text-xs md:text-base">dashboard</span>
                EXPLORE PORTFOLIO
                <span
                    class="material-symbols-outlined text-xs group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
            </a>

        </div>

        @if ($resumeRequestOpen)
            <div class="resume-modal-backdrop fixed inset-0 z-[9999] flex items-center justify-center bg-black/70 p-4">
                <button type="button" class="absolute inset-0" wire:click="closeResumeRequest"
                    aria-label="Close resume request"></button>
                <div class="resume-modal-panel relative w-full max-w-xl border-4 border-black bg-white p-6 md:p-8">
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <div>
                            <p class="font-black uppercase tracking-[0.25em] text-[10px] text-zinc-500">Resume Request
                            </p>
                            <h4 class="font-headline-xl uppercase">Request Resume</h4>
                        </div>
                        <button type="button" class="border-2 border-black px-2 py-1 font-black uppercase text-xs"
                            wire:click="closeResumeRequest" aria-label="Close resume request">
                            Close
                        </button>
                    </div>

                    @if ($resumeRequestSuccess)
                        <div
                            class="mb-4 border-2 border-black bg-primary-container px-3 py-2 font-black uppercase text-xs">
                            {{ $resumeRequestSuccess }}
                        </div>
                    @endif

                    <form class="space-y-4 relative" wire:submit.prevent="submitResumeRequest">
                        <div>
                            <label class="block text-xs font-black uppercase mb-1.5">Name</label>
                            <input
                                class="w-full border-4 border-black p-3 focus:ring-0 focus:border-primary-container outline-none font-body-md text-xs sm:text-base font-bold bg-zinc-50"
                                wire:model.defer="resumeRequestName" placeholder="YOUR NAME" type="text" required />
                            @error('resumeRequestName')
                                <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase mb-1.5">Resume Language</label>
                            <select
                                class="w-full border-4 border-black p-3 focus:ring-0 focus:border-primary-container outline-none font-body-md text-xs sm:text-base font-bold bg-zinc-50"
                                wire:model="resumeRequestType" required>
                                <option value="id" {{ empty($resume?->resume_id_path) ? 'disabled' : '' }}>
                                    Indonesia{{ empty($resume?->resume_id_path) ? ' (N/A)' : '' }}
                                </option>
                                <option value="en" {{ empty($resume?->resume_en_path) ? 'disabled' : '' }}>
                                    English{{ empty($resume?->resume_en_path) ? ' (N/A)' : '' }}
                                </option>
                            </select>
                            @error('resumeRequestType')
                                <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase mb-1.5">Contact (Email / WA)</label>
                            <input
                                class="w-full border-4 border-black p-3 focus:ring-0 focus:border-primary-container outline-none font-body-md text-xs sm:text-base font-bold bg-zinc-50"
                                wire:model.defer="resumeRequestContact" placeholder="YOUR@EMAIL.COM / 08XXXXXXXXXX"
                                type="text" required />
                            @error('resumeRequestContact')
                                <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase mb-1.5">Purpose</label>
                            <textarea
                                class="w-full border-4 border-black p-3 focus:ring-0 focus:border-primary-container outline-none font-body-md text-xs sm:text-base font-bold bg-zinc-50"
                                wire:model.defer="resumeRequestPurpose" placeholder="STATE THE PURPOSE..." rows="3" required></textarea>
                            @error('resumeRequestPurpose')
                                <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit"
                            class="w-full bg-black text-primary-container font-black uppercase tracking-tight py-3 border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all text-base">
                            SEND REQUEST
                        </button>

                        <div class="absolute inset-0 hidden items-center justify-center bg-white/80" wire:loading.flex
                            wire:target="submitResumeRequest">
                            <div
                                class="border-4 border-black bg-primary-container px-4 py-2 font-black uppercase text-xs">
                                Sending...
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif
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
