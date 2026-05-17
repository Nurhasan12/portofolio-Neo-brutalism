<section class="reveal mb-20 md:mb-32 relative overflow-hidden" id="skills">
    <div class="absolute inset-0 halftone pointer-events-none opacity-10 md:opacity-20"></div>
    <div class="relative z-10">
        <div class="flex items-center gap-3 md:gap-4 mb-10 md:mb-20">
            <div class="h-2 md:h-4 bg-black flex-grow"></div>
            <h2
                class="font-headline-lg text-black uppercase italic text-2xl md:text-5xl font-black tracking-tighter text-center leading-none">
                POWER-UP <span
                    class="bg-primary-container px-2 md:px-4 text-black not-italic inline-block">ARSENAL</span>
            </h2>
            <div class="h-2 md:h-4 bg-black flex-grow"></div>
        </div>
        <!-- Container Utama: Menghilangkan overflow bocor di mobile dengan px-4 -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-8 mb-stack-lg items-start pt-2 md:pt-4 px-4 md:px-2">

            <!-- Category: Frontend -->
            <!-- Trik Mobile: Di mobile rotasi 0, border-4 agar tidak terlalu tebal. Di desktop baru menggila (-rotate-2, border-8) -->
            <div
                class="w-full bg-surface border-4 md:border-8 border-on-background [box-shadow:6px_6px_0px_0px_#1c1b1b] md:[box-shadow:12px_12px_0px_0px_#1c1b1b] p-4 md:p-8 md:-rotate-2 hover:rotate-0 hover:[box-shadow:6px_6px_0px_0px_#1c1b1b] transition-all duration-300 ease-out z-30">
                <div class="flex items-center gap-3 md:gap-4 mb-4 md:mb-8">
                    <div
                        class="w-11 h-11 md:w-14 md:h-14 bg-primary-container border-2 md:border-4 border-on-background flex items-center justify-center -rotate-3 md:-rotate-6 [box-shadow:3px_3px_0px_0px_#1c1b1b] shrink-0">
                        <span class="material-symbols-outlined font-black text-lg md:text-xl"
                            data-icon="token">token</span>
                    </div>
                    <h4
                        class="font-headline-lg text-base md:text-2xl font-black uppercase tracking-tighter leading-tight">
                        Frontend Core
                    </h4>
                </div>

                <!-- Flex container dengan gap yang dikunci agar tidak berantakan di mobile -->
                <div class="flex flex-wrap gap-2 md:gap-3">
                    <div
                        class="group flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 border-2 border-on-background bg-surface-container-lowest hover:bg-primary-container transition-all cursor-default -rotate-1 md:-rotate-2 hover:rotate-0 [box-shadow:3px_3px_0px_0px_#1c1b1b]">
                        <span class="font-label-bold text-xs md:text-sm tracking-wide">REACT.JS</span>
                        <button
                            class="material-symbols-outlined text-[10px] md:text-xs font-bold hover:text-error transition-colors"
                            data-icon="close">close</button>
                    </div>
                    <div
                        class="group flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 border-2 border-on-background bg-primary-container transition-all cursor-default rotate-1 md:rotate-3 hover:rotate-0 [box-shadow:3px_3px_0px_0px_#1c1b1b]">
                        <span class="font-label-bold text-xs md:text-sm tracking-wide">TYPESCRIPT</span>
                        <button
                            class="material-symbols-outlined text-[10px] md:text-xs font-bold hover:text-error transition-colors"
                            data-icon="close">close</button>
                    </div>
                    <div
                        class="group flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 border-2 border-on-background bg-surface-container-lowest hover:bg-primary-container transition-all cursor-default -rotate-1 md:rotate-1 hover:rotate-0 [box-shadow:3px_3px_0px_0px_#1c1b1b]">
                        <span class="font-label-bold text-xs md:text-sm tracking-wide">TAILWIND CSS</span>
                        <button
                            class="material-symbols-outlined text-[10px] md:text-xs font-bold hover:text-error transition-colors"
                            data-icon="close">close</button>
                    </div>
                    <div
                        class="group flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 border-2 border-on-background bg-surface-container-lowest hover:bg-primary-container transition-all cursor-default rotate-1 md:-rotate-3 hover:rotate-0 [box-shadow:3px_3px_0px_0px_#1c1b1b]">
                        <span class="font-label-bold text-xs md:text-sm tracking-wide">NEXT.JS</span>
                        <button
                            class="material-symbols-outlined text-[10px] md:text-xs font-bold hover:text-error transition-colors"
                            data-icon="close">close</button>
                    </div>
                    <div
                        class="group flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 border-2 border-on-background bg-secondary-container transition-all cursor-default -rotate-1 md:rotate-2 hover:rotate-0 [box-shadow:3px_3px_0px_0px_#1c1b1b]">
                        <span class="font-label-bold text-xs md:text-sm tracking-wide">WEBGL</span>
                        <button
                            class="material-symbols-outlined text-[10px] md:text-xs font-bold hover:text-error transition-colors"
                            data-icon="close">close</button>
                    </div>

                    <button
                        class="flex items-center gap-1.5 px-3 py-1.5 md:px-4 md:py-2 border-2 border-dashed border-on-background bg-surface hover:border-solid hover:bg-tertiary-container transition-all font-label-bold text-xs md:text-sm [box-shadow:2px_2px_0px_0px_#1c1b1b] rotate-0 md:-rotate-1 active:translate-y-0.5">
                        <span class="material-symbols-outlined text-xs md:text-sm font-bold"
                            data-icon="add_circle">add_circle</span> NEW
                    </button>
                </div>
            </div>

            <!-- Category: Backend -->
            <!-- Trik Mobile: Di mobile margin-top normal, rotasi tipis. Di desktop digeser ekstrem naik (md:-mt-6) -->
            <div
                class="w-full bg-on-background text-surface border-4 border-on-background [box-shadow:6px_6px_0px_0px_#ffffff,_6px_6px_0px_3px_#1c1b1b] md:[box-shadow:10px_10px_0px_0px_#ffffff,_10px_10px_0px_4px_#1c1b1b] p-4 md:p-8 md:-mt-6 rotate-0 md:rotate-1 hover:rotate-0 transition-all duration-300 ease-out z-20">
                <div class="flex items-center gap-3 md:gap-4 mb-4 md:mb-8">
                    <div
                        class="w-11 h-11 bg-surface text-on-background border-2 border-surface flex items-center justify-center rotate-3 md:rotate-6 [box-shadow:2px_2px_0px_0px_#ffffff] shrink-0">
                        <span class="material-symbols-outlined font-bold text-lg md:text-xl"
                            data-icon="database">database</span>
                    </div>
                    <h4
                        class="font-headline-md text-base md:text-xl font-black uppercase text-surface tracking-tight leading-tight">
                        Backend Dev</h4>
                </div>

                <div class="flex flex-wrap gap-2 md:gap-3">
                    <div
                        class="group flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 border-2 border-surface bg-on-background hover:bg-primary transition-all cursor-default rotate-1 md:-rotate-1 hover:rotate-0 [box-shadow:3px_3px_0px_0px_#ffffff]">
                        <span class="font-label-bold text-xs md:text-sm">NODE.JS</span>
                        <button
                            class="material-symbols-outlined text-[10px] md:text-xs hover:text-error transition-colors"
                            data-icon="close">close</button>
                    </div>
                    <div
                        class="group flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 border-2 border-surface bg-on-background hover:bg-primary transition-all cursor-default -rotate-1 md:rotate-2 hover:rotate-0 [box-shadow:3px_3px_0px_0px_#ffffff]">
                        <span class="font-label-bold text-xs md:text-sm">PYTHON</span>
                        <button
                            class="material-symbols-outlined text-[10px] md:text-xs hover:text-error transition-colors"
                            data-icon="close">close</button>
                    </div>
                    <div
                        class="group flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 border-2 border-surface bg-on-background hover:bg-primary transition-all cursor-default rotate-1 md:-rotate-2 hover:rotate-0 [box-shadow:3px_3px_0px_0px_#ffffff]">
                        <span class="font-label-bold text-xs md:text-sm">DOCKER</span>
                        <button
                            class="material-symbols-outlined text-[10px] md:text-xs hover:text-error transition-colors"
                            data-icon="close">close</button>
                    </div>

                    <button
                        class="flex items-center gap-1.5 px-3 py-1.5 md:px-4 md:py-2 border-2 border-dashed border-surface bg-on-background hover:border-solid hover:bg-surface hover:text-on-background transition-all font-label-bold text-xs md:text-sm [box-shadow:2px_2px_0px_0px_#ffffff] rotate-0 md:rotate-2 active:translate-y-0.5">
                        <span class="material-symbols-outlined text-xs md:text-sm"
                            data-icon="add_circle">add_circle</span> NEW
                    </button>
                </div>
            </div>

            <!-- Category: Design Ops -->
            <div
                class="w-full bg-primary border-4 border-on-background [box-shadow:6px_6px_0px_0px_#1c1b1b] md:[box-shadow:14px_14px_0px_0px_#1c1b1b] p-4 md:p-8 md:mt-4 rotate-0 md:-rotate-1 hover:rotate-0 hover:[box-shadow:8px_8px_0px_0px_#1c1b1b] transition-all duration-300 ease-out z-10">
                <h4
                    class="font-headline-md text-base md:text-xl font-black uppercase text-surface mb-4 md:mb-6 tracking-tight leading-tight">
                    Design Ops</h4>

                <div class="space-y-2.5 md:space-y-4">
                    <!-- List Item diatur stabil dengan rotasi mikro konstan -->
                    <div
                        class="flex justify-between items-center gap-3 border-b-2 md:border-b-4 border-on-background pb-2 text-surface bg-on-background/10 px-3 py-2 rounded-sm">
                        <span class="font-label-bold text-xs md:text-sm tracking-wide">FIGMA Mastery</span>
                        <span
                            class="font-label-bold bg-surface text-on-background px-2 py-0.5 border-2 border-on-background text-[10px] md:text-xs">95%</span>
                    </div>
                    <div
                        class="flex justify-between items-center gap-3 border-b-2 md:border-b-4 border-on-background pb-2 text-surface px-3 py-2">
                        <span class="font-label-bold text-xs md:text-sm tracking-wide opacity-90">ADOBE SUITE</span>
                        <span
                            class="font-label-bold bg-surface text-on-background px-2 py-0.5 border-2 border-on-background text-[10px] md:text-xs opacity-90">80%</span>
                    </div>
                    <div
                        class="flex justify-between items-center gap-3 border-b-2 md:border-b-4 border-on-background pb-2 text-surface bg-on-background/5 px-3 py-2 rounded-sm">
                        <span class="font-label-bold text-xs md:text-sm tracking-wide">3D (BLENDER)</span>
                        <span
                            class="font-label-bold bg-surface text-on-background px-2 py-0.5 border-2 border-on-background text-[10px] md:text-xs">65%</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
