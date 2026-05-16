<x-layouts::app :title="__('Chronicle Admin | Management Hub')">

    <!-- Dashboard Content -->
    <div class="p-gutter space-y-stack-lg pb-margin-page">
        <!-- Stats Overview -->
        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
            <div
                class="bg-surface border-4 border-on-background p-stack-md comic-shadow flex flex-col gap-2 relative overflow-hidden group">
                <div
                    class="absolute -right-4 -top-4 w-16 h-16 bg-primary-container border-4 border-on-background rotate-12 group-hover:rotate-45 transition-transform">
                </div>
                <span class="font-label-bold text-label-bold uppercase text-on-surface-variant">Total Projects</span>
                <span class="font-headline-lg text-headline-lg font-black">42</span>
                <div class="h-1 bg-on-background w-1/2 mt-2"></div>
            </div>
            <div
                class="bg-primary-container border-4 border-on-background p-stack-md comic-shadow flex flex-col gap-2 relative overflow-hidden group">
                <span class="font-label-bold text-label-bold uppercase text-on-primary-container">Certificates
                    Earned</span>
                <span class="font-headline-lg text-headline-lg font-black">18</span>
                <div class="h-1 bg-on-background w-2/3 mt-2"></div>
            </div>
            <div
                class="bg-surface border-4 border-on-background p-stack-md comic-shadow flex flex-col gap-2 relative overflow-hidden group">
                <span class="font-label-bold text-label-bold uppercase text-on-surface-variant">Work Hours Logged</span>
                <span class="font-headline-lg text-headline-lg font-black">1,240</span>
                <div class="h-1 bg-on-background w-full mt-2"></div>
            </div>
            <div
                class="bg-surface border-4 border-on-background p-stack-md comic-shadow flex flex-col gap-2 relative overflow-hidden group">
                <span class="font-label-bold text-label-bold uppercase text-on-surface-variant">Success Rate</span>
                <span class="font-headline-lg text-headline-lg font-black text-primary">98%</span>
                <div class="h-1 bg-primary w-3/4 mt-2"></div>
            </div>
        </section>

        <!-- Main Layout Grid (Table + Side Panels) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
            <!-- Content Management Table -->
            <section class="lg:col-span-8 bg-surface border-4 border-on-background comic-shadow overflow-hidden">
                <div class="p-stack-sm bg-on-background text-white flex justify-between items-center px-gutter">
                    <h2 class="font-headline-md text-headline-md uppercase tracking-tight italic">Recent Mission Logs
                    </h2>
                    <button
                        class="text-xs font-bold border-2 border-white px-3 py-1 hover:bg-white hover:text-black transition-colors uppercase">View
                        Archive</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-secondary-container border-b-4 border-on-background">
                            <tr>
                                <th class="p-4 font-black uppercase text-xs">Mission ID</th>
                                <th class="p-4 font-black uppercase text-xs">Objective</th>
                                <th class="p-4 font-black uppercase text-xs">Sector</th>
                                <th class="p-4 font-black uppercase text-xs">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-on-background">
                            <tr class="hover:bg-primary-container/10 transition-colors">
                                <td class="p-4 font-bold font-mono">#CH-992</td>
                                <td class="p-4 font-bold uppercase">Redesigning the Hero Grid</td>
                                <td class="p-4">UI/UX Design</td>
                                <td class="p-4">
                                    <span
                                        class="px-2 py-1 bg-primary-container border-2 border-on-background text-[10px] font-black uppercase">Success</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-primary-container/10 transition-colors">
                                <td class="p-4 font-bold font-mono">#CH-981</td>
                                <td class="p-4 font-bold uppercase">Backend API Fortification</td>
                                <td class="p-4">Engineering</td>
                                <td class="p-4">
                                    <span
                                        class="px-2 py-1 bg-secondary-container border-2 border-on-background text-[10px] font-black uppercase">Active</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-primary-container/10 transition-colors">
                                <td class="p-4 font-bold font-mono">#CH-975</td>
                                <td class="p-4 font-bold uppercase">Vintage Comic Texture Pack</td>
                                <td class="p-4">Assets</td>
                                <td class="p-4">
                                    <span
                                        class="px-2 py-1 bg-primary-container border-2 border-on-background text-[10px] font-black uppercase">Success</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-primary-container/10 transition-colors">
                                <td class="p-4 font-bold font-mono">#CH-960</td>
                                <td class="p-4 font-bold uppercase">Legacy System Migration</td>
                                <td class="p-4">Infrastructure</td>
                                <td class="p-4">
                                    <span
                                        class="px-2 py-1 bg-surface-variant border-2 border-on-background text-[10px] font-black uppercase opacity-50">Archived</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-primary-container/10 transition-colors">
                                <td class="p-4 font-bold font-mono">#CH-952</td>
                                <td class="p-4 font-bold uppercase">Global Navigation Refresh</td>
                                <td class="p-4">UI/UX Design</td>
                                <td class="p-4">
                                    <span
                                        class="px-2 py-1 bg-primary-container border-2 border-on-background text-[10px] font-black uppercase">Success</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Quick Upload Widgets -->
            <aside class="lg:col-span-4 flex flex-col gap-gutter">
                <!-- Certificate Widget -->
                <div
                    class="bg-surface border-4 border-on-background comic-shadow p-stack-md flex flex-col gap-4 relative">
                    <div
                        class="absolute -top-4 -left-4 bg-on-background text-white font-black text-[10px] px-3 py-1 uppercase italic border-2 border-on-background">
                        Priority Upload</div>
                    <h3 class="font-headline-md text-body-lg font-black uppercase mt-2">Quick File Drop: Certificate
                    </h3>
                    <div
                        class="border-4 border-dashed border-on-background bg-secondary-container/30 p-8 flex flex-col items-center justify-center text-center group cursor-pointer hover:bg-primary-container/20 transition-all">
                        <span class="material-symbols-outlined text-4xl mb-2">upload_file</span>
                        <p class="font-bold text-sm uppercase">Drag Mission Proof Here</p>
                        <p class="text-[10px] opacity-60 mt-1 uppercase">PDF, PNG, JPG (MAX 10MB)</p>
                    </div>
                    <button
                        class="w-full py-3 bg-on-background text-white font-black uppercase tracking-widest btn-interact">Authenticate</button>
                </div>
                <!-- Fast Draft Widget -->
                <div class="bg-surface border-4 border-on-background comic-shadow p-stack-md flex flex-col gap-4">
                    <h3 class="font-headline-md text-body-lg font-black uppercase">Fast Draft: Work Exp</h3>
                    <div class="space-y-3">
                        <div class="flex flex-col gap-1">
                            <label class="text-[10px] font-black uppercase">Project Title</label>
                            <input
                                class="w-full border-2 border-on-background px-3 py-2 font-bold focus:border-primary outline-none"
                                placeholder="ENTER MISSION TITLE" type="text" />
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-[10px] font-black uppercase">Description</label>
                            <textarea
                                class="w-full border-2 border-on-background px-3 py-2 font-bold focus:border-primary outline-none h-24 resize-none"
                                placeholder="MISSION BRIEFING..."></textarea>
                        </div>
                    </div>
                    <button
                        class="w-full py-3 bg-primary-container text-on-primary-container border-4 border-on-background font-black uppercase tracking-widest btn-interact">Commit
                        to Logs</button>
                </div>
            </aside>
        </div>

        <!-- Asymmetric Grid Section -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
            <div class="relative min-h-[300px] border-8 border-on-background overflow-hidden group">
                <img alt="Abstract Comic Art"
                    class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDSIZgCXe2a_RVZvAF1EwbXdX4We9KG8m1v8Q7ziIfeu899_u3ZysfhpOKbQSmOTtpqKhqJ18qbcmdOW74tSZudS24xtQQqEa-ZDG_9Mx9UgiHoAYdTIjS1bgLX9Yr0tOAplFnmxUTMyUoBv8nfViOGTsvE-_CHJB1snPCg4_bj-lk147TpTJU5_tpoSVo-vFh0L217vNupc2nQ8MClTmHItFkqTNjYBjW2J22P5o3QHA2CqLJrladvCQN6ov7DzgYlttHoIQqgQkv4" />
                <div class="absolute inset-0 bg-gradient-to-t from-on-background to-transparent opacity-80"></div>
                <div class="absolute bottom-0 left-0 p-stack-md text-white">
                    <span
                        class="px-2 py-1 bg-primary-container text-on-background font-black text-xs uppercase mb-2 inline-block">Featured
                        Mission</span>
                    <h4 class="font-headline-md text-headline-md uppercase italic leading-none mb-2">Project: Neon
                        Shadows</h4>
                    <p class="font-body-md text-sm opacity-80 uppercase tracking-tighter">A deep dive into high-fidelity
                        prototype scaling across decentralized sectors.</p>
                </div>
            </div>
            <div
                class="bg-on-background p-stack-lg flex flex-col justify-center items-start gap-stack-md text-white relative">
                <div class="absolute top-0 right-0 w-32 h-32 opacity-20 pointer-events-none">
                    <svg class="w-full h-full fill-primary-container" viewbox="0 0 100 100">
                        <circle cx="50" cy="50" fill="none" r="40" stroke="currentColor"
                            stroke-dasharray="10 10" stroke-width="8"></circle>
                    </svg>
                </div>
                <span
                    class="font-headline-xl text-headline-xl leading-[0.8] opacity-10 absolute -left-4 top-4 select-none">DATA</span>
                <h2 class="font-headline-lg text-headline-lg uppercase italic z-10">System Integrity: 100%</h2>
                <p class="font-body-lg text-body-lg z-10 max-w-md">The Chronicle database is operating at peak
                    efficiency. All mission parameters are being monitored in real-time by the management hub.</p>
                <div class="flex gap-4 z-10">
                    <button
                        class="px-8 py-4 bg-primary-container text-on-primary-container border-4 border-white font-black uppercase btn-interact">System
                        Check</button>
                    <button
                        class="px-8 py-4 bg-transparent text-white border-4 border-white font-black uppercase btn-interact hover:bg-white hover:text-black">Audit
                        Logs</button>
                </div>
            </div>
        </section>
    </div>

    <!-- FAB for Mobile -->
    <button
        class="md:hidden fixed bottom-6 right-6 w-16 h-16 bg-primary-container border-4 border-on-background text-on-surface shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] active:shadow-none active:translate-x-1 active:translate-y-1 flex items-center justify-center z-50">
        <span class="material-symbols-outlined text-3xl">add</span>
    </button>

</x-layouts::app>
