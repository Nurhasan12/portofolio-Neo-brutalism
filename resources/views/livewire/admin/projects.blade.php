<div>
    <div class="p-4 md:p-6 space-y-4">
        <!-- Hero Header Section - Compressed -->
        <section
            class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-l-4 md:border-l-8 border-primary pl-4 md:pl-6 py-3 bg-surface-container-lowest relative overflow-hidden">
            <div class="absolute inset-0 halftone pointer-events-none"></div>
            <div class="relative z-10">
                <h2 class="text-4xl font-black uppercase mb-3 leading-none">Mission Command</h2>
                <p class="font-body-lg text-xs md:text-sm mt-1 max-w-xl text-on-surface-variant">Manage high-stakes
                    projects, deploy new initiatives, and maintain ecosystem operational excellence.</p>
            </div>
            <button
                class="relative z-10 w-full sm:w-auto px-4 py-2.5 bg-primary-container border-2 md:border-4 border-on-background shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] flex items-center justify-center gap-2 active:translate-x-1 active:translate-y-1 active:shadow-none transition-all"
                onclick="document.getElementById('add-modal').classList.remove('hidden')">
                <span class="material-symbols-outlined font-bold text-sm" data-icon="add">add</span>
                <span class="font-label-bold text-xs md:text-sm uppercase tracking-wider">Add Mission</span>
            </button>
        </section>

        <!-- Projects Table / Neo-Brutalist Grid -->
        <div class="neo-card p-0 overflow-hidden border-2 md:border-4 border-on-background">
            <div class="bg-on-background p-3 text-surface flex items-center justify-between flex-wrap gap-2">
                <h3 class="text-sm md:text-base font-bold uppercase tracking-wider">Active Operations</h3>
                <div class="flex gap-1.5 text-[10px] md:text-xs">
                    <span class="bg-primary px-2 py-0.5 font-bold">LIVE: 12</span>
                    <span class="bg-secondary-fixed text-on-secondary-fixed px-2 py-0.5 font-bold">ARCHIVED: 45</span>
                </div>
            </div>
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse min-w-[600px] md:min-w-full">
                    <thead
                        class="border-b-2 md:border-b-4 border-on-background bg-surface-container-high text-xs md:text-sm">
                        <tr>
                            <th class="p-3 font-bold uppercase tracking-wider w-1/2">Mission Title</th>
                            <th class="p-3 font-bold uppercase tracking-wider">Deployment</th>
                            <th class="p-3 font-bold uppercase tracking-wider">Sector</th>
                            <th class="p-3 font-bold uppercase tracking-wider text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-on-background text-xs md:text-sm">
                        <!-- Row 1 -->
                        <tr class="hover:bg-primary-container/10 transition-colors group">
                            <td class="p-3">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 md:w-10 md:h-10 border-2 border-on-background overflow-hidden flex-shrink-0">
                                        <img class="w-full h-full object-cover" data-alt="Futuristic server room"
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAT8sx_S_n3zE5GeR0JE6s70WpK9Qw8M9nTUeXnMBJEvo7cRG24CpYcw6NvPF0_q5_17NwoKc1TK32jnKda1HOXJFo4lbROoncGONdvlBmy3frAPPmLJYyjzgekKVwu3radL6wvJoXbnqhufhsS8NHTDr2jXpSoHeVUtuD9GvFiEn_IUNK4U4wHvNz1xwC64do9nLn9bgkzyaEUda67_fRWm5U2zfXqHGUVRM6EvBnhUfYnG-Lr5wyGaLDLp4L8x2CtNtQq5gf8E42s" />
                                    </div>
                                    <span
                                        class="font-bold underline decoration-2 decoration-primary underline-offset-2 tracking-tight">Cyber-Grid
                                        Phoenix</span>
                                </div>
                            </td>
                            <td class="p-3 font-mono text-on-surface-variant font-bold text-[11px] md:text-xs">OCT 24,
                                2023</td>
                            <td class="p-3">
                                <span
                                    class="px-2 py-0.5 bg-on-background text-surface text-[9px] font-black uppercase">Cybersecurity</span>
                            </td>
                            <td class="p-3 text-right">
                                <div class="flex justify-end gap-1.5">
                                    <button
                                        class="p-1.5 border-2 border-on-background hover:bg-primary transition-all active:translate-y-0.5"><span
                                            class="material-symbols-outlined text-sm"
                                            data-icon="visibility">visibility</span></button>
                                    <button
                                        class="p-1.5 border-2 border-on-background hover:bg-secondary-fixed transition-all active:translate-y-0.5"><span
                                            class="material-symbols-outlined text-sm"
                                            data-icon="edit">edit</span></button>
                                    <button
                                        class="p-1.5 border-2 border-on-background hover:bg-error hover:text-on-error transition-all active:translate-y-0.5"><span
                                            class="material-symbols-outlined text-sm"
                                            data-icon="delete">delete</span></button>
                                </div>
                            </td>
                        </tr>
                        <!-- Row 2 -->
                        <tr class="hover:bg-primary-container/10 transition-colors group">
                            <td class="p-3">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 md:w-10 md:h-10 border-2 border-on-background overflow-hidden flex-shrink-0">
                                        <img class="w-full h-full object-cover" data-alt="Financial data viz"
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAQ1DAxRFLos0f6pgO_Ufwc4LIOeqEnaZpunWv5aIKJWC1wKwV_kds4k5auyZb0-bjX4A-wIIKFAycTpU20eWGR8EDctsdebpG4ryGrQPCdwuEPiGV2ejJwwUPB9XH6ryQywobZisA_Ny60NFEeT_jigeSjMipM_c-MaSJMr2WCTb-9Qb_vfEw7ha3RvjFfL_JUW4WNkFlfwye__IVUNkvfwqBy4YQpgTJ_AcrRjLC9NAn8vtR-rsDNgScWwSHXJH8LP-pNEceZrlNg" />
                                    </div>
                                    <span
                                        class="font-bold underline decoration-2 decoration-primary underline-offset-2 tracking-tight">Liquid
                                        Asset Oracle</span>
                                </div>
                            </td>
                            <td class="p-3 font-mono text-on-surface-variant font-bold text-[11px] md:text-xs">SEP 12,
                                2023</td>
                            <td class="p-3">
                                <span
                                    class="px-2 py-0.5 bg-on-background text-surface text-[9px] font-black uppercase">FinTech</span>
                            </td>
                            <td class="p-3 text-right">
                                <div class="flex justify-end gap-1.5">
                                    <button
                                        class="p-1.5 border-2 border-on-background hover:bg-primary transition-all active:translate-y-0.5"><span
                                            class="material-symbols-outlined text-sm"
                                            data-icon="visibility">visibility</span></button>
                                    <button
                                        class="p-1.5 border-2 border-on-background hover:bg-secondary-fixed transition-all active:translate-y-0.5"><span
                                            class="material-symbols-outlined text-sm"
                                            data-icon="edit">edit</span></button>
                                    <button
                                        class="p-1.5 border-2 border-on-background hover:bg-error hover:text-on-error transition-all active:translate-y-0.5"><span
                                            class="material-symbols-outlined text-sm"
                                            data-icon="delete">delete</span></button>
                                </div>
                            </td>
                        </tr>
                        <!-- Row 3 -->
                        <tr class="hover:bg-primary-container/10 transition-colors group">
                            <td class="p-3">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 md:w-10 md:h-10 border-2 border-on-background overflow-hidden flex-shrink-0">
                                        <img class="w-full h-full object-cover" data-alt="Industrial machinery"
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAfEzuKKtGSN7cjRvBrpB21sZj18l_LmFq3TwlVntDDNWwCfRbaF7Y-YlIe2vN7HKYgyfrUu5cMLnTMG8qntrskRAdHZ3mBXcFzFVM9BunVQ4l--fVdS76kI6x76w7m1KaUN74TVjOwKqZpY3ASvc0hL1cM-YERA63M5dpO46MFxaZ0BqPdgNJkfN1EkDf28EKIG4aw4dn3FKvkqEA7gRSO5J9hH8rcJn31E1gGXidSz-1Nai1X1HDuDumpBVbSe4Avl5x7pO2uioNY" />
                                    </div>
                                    <span
                                        class="font-bold underline decoration-2 decoration-primary underline-offset-2 tracking-tight">Titan
                                        Core Upgrade</span>
                                </div>
                            </td>
                            <td class="p-3 font-mono text-on-surface-variant font-bold text-[11px] md:text-xs">AUG 05,
                                2023</td>
                            <td class="p-3">
                                <span
                                    class="px-2 py-0.5 bg-on-background text-surface text-[9px] font-black uppercase">Infrastructure</span>
                            </td>
                            <td class="p-3 text-right">
                                <div class="flex justify-end gap-1.5">
                                    <button
                                        class="p-1.5 border-2 border-on-background hover:bg-primary transition-all active:translate-y-0.5"><span
                                            class="material-symbols-outlined text-sm"
                                            data-icon="visibility">visibility</span></button>
                                    <button
                                        class="p-1.5 border-2 border-on-background hover:bg-secondary-fixed transition-all active:translate-y-0.5"><span
                                            class="material-symbols-outlined text-sm"
                                            data-icon="edit">edit</span></button>
                                    <button
                                        class="p-1.5 border-2 border-on-background hover:bg-error hover:text-on-error transition-all active:translate-y-0.5"><span
                                            class="material-symbols-outlined text-sm"
                                            data-icon="delete">delete</span></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Dashboard Stats Overlay (Asymmetrical but Compacter) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="neo-card p-4 bg-primary-container flex flex-col justify-between border-2 border-on-background">
                <span class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Success Rate</span>
                <span class="text-3xl font-black text-primary my-1">98.4%</span>
                <div
                    class="border-t-2 border-on-background pt-2 mt-2 flex items-center justify-between text-xs font-bold">
                    <span>Global Benchmarks</span>
                    <span class="material-symbols-outlined text-sm" data-icon="trending_up">trending_up</span>
                </div>
            </div>
            <div
                class="neo-card p-4 md:col-span-2 relative overflow-hidden flex items-center justify-center border-2 border-on-background min-h-[80px]">
                <div class="absolute inset-0 halftone opacity-10"></div>
                <div class="text-center relative z-10">
                    <h4 class="text-xs md:text-sm font-bold uppercase italic">"Execution is the only currency that
                        matters."</h4>
                    <p class="text-[10px] font-bold mt-1 text-on-surface-variant">— CHRONICLE OPS MANUAL v.4</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Add New Mission - Highly Optimized for Layout and Screens -->
    <div class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4 md:p-8 bg-on-background/60 backdrop-blur-sm"
        id="add-modal">
        <div
            class="neo-card w-full max-w-2xl bg-surface relative overflow-hidden flex flex-col max-h-[85vh] border-4 border-on-background shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]">
            <div
                class="bg-primary-container border-b-2 md:border-b-4 border-on-background p-4 flex justify-between items-center">
                <h3 class="text-base md:text-lg font-black uppercase tracking-tight">Deploy New Mission</h3>
                <button class="hover:rotate-90 transition-transform"
                    onclick="document.getElementById('add-modal').classList.add('hidden')">
                    <span class="material-symbols-outlined text-2xl" data-icon="close">close</span>
                </button>
            </div>
            <form class="p-4 md:p-6 space-y-4 overflow-y-auto">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs font-bold uppercase">Project Title</label>
                        <input
                            class="w-full p-2.5 border-2 border-on-background focus:bg-primary-container/10 text-xs md:text-sm"
                            placeholder="e.g. Operation Darkstar" type="text" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold uppercase">Sector</label>
                        <select class="w-full p-2.5 border-2 border-on-background text-xs md:text-sm bg-surface">
                            <option>Cybersecurity</option>
                            <option>FinTech</option>
                            <option>Infrastructure</option>
                            <option>AI Research</option>
                        </select>
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-bold uppercase">Mission Brief</label>
                    <textarea class="w-full p-2.5 border-2 border-on-background text-xs md:text-sm"
                        placeholder="Define core objectives..." rows="2"></textarea>
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase block">Tech Stack Deployment</label>
                    <div class="flex flex-wrap gap-2">
                        <!-- Standardized smaller badges -->
                        <label
                            class="flex items-center gap-1.5 px-2.5 py-1 border-2 border-on-background cursor-pointer hover:bg-primary-container text-xs font-bold has-[:checked]:bg-primary-container">
                            <input checked class="hidden" type="checkbox" /><span>TypeScript</span>
                        </label>
                        <label
                            class="flex items-center gap-1.5 px-2.5 py-1 border-2 border-on-background cursor-pointer hover:bg-primary-container text-xs font-bold has-[:checked]:bg-primary-container">
                            <input checked class="hidden" type="checkbox" /><span>Next.js</span>
                        </label>
                        <label
                            class="flex items-center gap-1.5 px-2.5 py-1 border-2 border-on-background cursor-pointer hover:bg-primary-container text-xs font-bold has-[:checked]:bg-primary-container">
                            <input class="hidden" type="checkbox" /><span>PostgreSQL</span>
                        </label>
                        <label
                            class="flex items-center gap-1.5 px-2.5 py-1 border-2 border-on-background cursor-pointer hover:bg-primary-container text-xs font-bold has-[:checked]:bg-primary-container">
                            <input class="hidden" type="checkbox" /><span>Rust</span>
                        </label>
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-bold uppercase">Visual Asset</label>
                    <div
                        class="border-2 border-dashed border-on-background p-4 text-center hover:bg-surface-container-high cursor-pointer transition-colors">
                        <span class="material-symbols-outlined text-2xl mb-1"
                            data-icon="cloud_upload">cloud_upload</span>
                        <p class="text-xs font-bold">DRAG ASSET OR CLICK TO BROWSE</p>
                    </div>
                </div>
                <div class="pt-2 flex gap-3">
                    <button
                        class="flex-1 py-3 bg-primary-container border-2 border-on-background shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] text-xs md:text-sm font-bold uppercase active:translate-x-0.5 active:translate-y-0.5 active:shadow-none transition-all"
                        type="submit">Confirm Deployment</button>
                    <button
                        class="px-4 py-3 border-2 border-on-background text-xs md:text-sm font-bold uppercase hover:bg-error hover:text-on-error transition-all"
                        onclick="document.getElementById('add-modal').classList.add('hidden')"
                        type="button">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

@script
    <!-- Micro-interaction Scripts -->
    <script>
        // Simple Esc key to close modal
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.getElementById('add-modal').classList.add('hidden');
            }
        });

        // Add some "staircase" offset logic to the table rows on scroll
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateX(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('tbody tr').forEach((tr, i) => {
            tr.style.opacity = '0';
            tr.style.transform = `translateX(${i * 20}px)`;
            tr.style.transition = 'all 0.4s ease-out';
            observer.observe(tr);
        });
    </script>
@endscript
