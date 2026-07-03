<!-- 4. CONTACT SECTION -->
<!-- Dikunci dengan max-w-5xl dan mx-auto agar tetap terpusat di tengah layar secara seimbang -->
<section id="contact" class="reveal mb-5 md:mb-10 relative active w-full max-w-full mx-auto px-0">
    <div class="absolute inset-0 halftone opacity-[0.03] pointer-events-none"></div>

    <!-- Header Section: Mengikuti standarisasi header baru yang konsisten -->
    <div class="border-b-4 border-black mb-10 pb-3 relative z-10 w-full" data-reveal style="--reveal-delay: 0ms;">
        <h2 class="font-headline-lg text-zinc-900 uppercase italic font-black text-2xl sm:text-4xl md:text-5xl tracking-tighter">
            THE <span class="text-zinc-400 not-italic font-normal">CONTACT</span>
        </h2>
        <div class="flex justify-between items-center mt-2 gap-2 text-[9px] sm:text-[10px] font-black uppercase text-zinc-500">
            <span class="tracking-[0.1em] sm:tracking-[0.2em] shrink-0">
                <span class="sm:hidden">CONTACT ED. • VOL. 88</span>
                <span class="hidden sm:inline">CONTACT EDITION • VOL. 88 • NO. 200</span>
            </span>
            <span class="tracking-wider shrink-0 text-right text-zinc-400">Send Signal;</span>
        </div>
    </div>

    <!-- Grid Utama: Menggunakan struktur seimbang dengan tinggi kartu otomatis rata (items-stretch) tanpa border kasar -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8 relative z-10 w-full items-stretch">

        <!-- SISI KIRI: INFORMASI KONTAK -->
        <div class="w-full bg-zinc-950 text-white p-6 sm:p-8 lg:p-12 rounded-2xl flex flex-col justify-between relative overflow-hidden"
            data-reveal style="--reveal-delay: 120ms;">
            <div class="absolute inset-0 halftone pointer-events-none opacity-[0.04]"></div>
            
            <div class="relative z-10">
                <h3 class="text-xs font-bold uppercase tracking-widest text-zinc-500 mb-6 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-zinc-500 rounded-full"></span> INITIATE TRANSMISSION
                </h3>
                <h2 class="font-headline-xl uppercase italic leading-none mb-4 text-3xl sm:text-4xl font-black tracking-tight text-white">
                    LET'S BUILD <br class="hidden sm:block" /> SOMETHING REAL.
                </h2>
                <p class="mb-8 text-zinc-400 font-normal leading-relaxed text-xs text-justify max-w-sm">
                    Got a mission for the Architect? Submit your dossier below. Every submission is saved to the admin
                    inbox and triggers an instant notification.
                </p>
            </div>
            
            <!-- Info List: Clean & Minimalis -->
            <div class="space-y-4 font-bold uppercase relative z-10 text-xs tracking-wider text-zinc-300 mt-auto pt-6 border-t border-zinc-800">
                <p class="flex items-center gap-3 text-zinc-400">
                    <span class="material-symbols-outlined text-zinc-500 text-sm sm:text-base font-normal">location_on</span>
                    SEMARANG SECTOR, ID
                </p>
                <a href="mailto:hello.nurhasansz@gmail.com"
                    class="flex items-center gap-3 hover:text-white transition-colors break-all">
                    <span class="material-symbols-outlined text-zinc-500 text-sm sm:text-base font-normal">mail</span>
                    hello.nurhasansz@gmail.com
                </a>
                <a href="https://linkedin.com/in/nurhasans/" target="_blank"
                    class="flex items-center gap-3 hover:text-white transition-colors break-all">
                    <span class="material-symbols-outlined text-zinc-500 text-sm sm:text-base font-normal">share</span>
                    linkedin.com/in/nurhasans/
                </a>
            </div>
        </div>

        <!-- SISI KANAN: FORM INPUT -->
        <div class="w-full bg-zinc-50/50 p-6 sm:p-8 lg:p-12 rounded-2xl border border-zinc-100/80 flex flex-col justify-between" 
            data-reveal style="--reveal-delay: 220ms;">
            
            <div>
                <h3 class="text-xs font-bold uppercase tracking-widest text-zinc-400 mb-6 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-zinc-400 rounded-full"></span> TRANSMISSION DOSSIER
                </h3>

                @if ($contactSuccess)
                    <div class="mb-6 border border-zinc-200 bg-zinc-100 px-4 py-2.5 rounded-xl font-bold uppercase text-xs text-zinc-800">
                        {{ $contactSuccess }}
                    </div>
                @endif

                <form class="space-y-4 relative" method="POST" action="{{ route('contact.store') }}" wire:submit.prevent="submitContact">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">OPERATIVE NAME</label>
                        <input
                            class="w-full border border-zinc-200 rounded-xl p-3 focus:border-zinc-900 outline-none font-medium text-sm bg-white shadow-sm transition-all"
                            name="name" wire:model.defer="name" value="{{ old('name') }}" placeholder="YOUR NAME" type="text" required />
                        @error('name') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">MISSION FREQUENCY (EMAIL / WA)</label>
                        <input
                            class="w-full border border-zinc-200 rounded-xl p-3 focus:border-zinc-900 outline-none font-medium text-sm bg-white shadow-sm transition-all"
                            name="contact" wire:model.defer="contact" value="{{ old('contact') }}" placeholder="YOUR@EMAIL.COM / 08XXXXXXXXXX" type="text" required />
                        @error('contact') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">SUBJECT BRIEF</label>
                        <input
                            class="w-full border border-zinc-200 rounded-xl p-3 focus:border-zinc-900 outline-none font-medium text-sm bg-white shadow-sm transition-all"
                            name="subject" wire:model.defer="subject" value="{{ old('subject') }}" placeholder="PROJECT INQUIRY" type="text" />
                        @error('subject') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">DOSSIER DETAILS</label>
                        <textarea
                            class="w-full border border-zinc-200 rounded-xl p-3 focus:border-zinc-900 outline-none font-medium text-sm bg-white shadow-sm transition-all"
                            name="message" wire:model.defer="message" placeholder="DESCRIBE THE PROJECT..." rows="4" required>{{ old('message') }}</textarea>
                        @error('message') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Button: Solid Minimalis Premium -->
                    <button type="submit"
                        class="w-full bg-zinc-950 hover:bg-black text-white font-bold uppercase tracking-wider py-3.5 rounded-xl shadow-sm transition-all text-xs sm:text-sm mt-2">
                        SEND SIGNAL
                    </button>

                    <!-- Loading State Cover -->
                    <div class="absolute inset-0 hidden items-center justify-center bg-white/80 rounded-2xl" wire:loading.flex wire:target="submitContact">
                        <div class="bg-zinc-900 text-white px-4 py-2 rounded-xl font-bold uppercase text-xs">
                            Sending...
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</section>