<section id="contact" class="mb-12 md:mb-20">

    <!-- Header Section: Menggunakan flex-row aman yang sudah kita perbaiki sebelumnya -->
    <div class="border-b-4 border-black mb-6 md:mb-10 pb-3 relative z-10" data-reveal style="--reveal-delay: 0ms;">
        <h2
            class="font-headline-lg text-black uppercase italic font-black text-2xl sm:text-4xl md:text-5xl tracking-tighter">
            THE <span class="bg-primary-container px-2 sm:px-3 text-black not-italic">CONTACT</span>
        </h2>
        <div
            class="flex justify-between items-center mt-2 gap-2 text-[9px] sm:text-[10px] font-black uppercase text-zinc-600">
            <span class="tracking-[0.1em] sm:tracking-[0.2em] shrink-0">
                <span class="sm:hidden">CONTACT ED. • VOL. 88</span>
                <span class="hidden sm:inline">CONTACT EDITION • VOL. 88 • NO. 200</span>
            </span>
            <span class="tracking-wider shrink-0 text-right">Send Signal;</span>
        </div>
    </div>

    <!-- Grid Utama: Border dan Shadow disesuaikan di mobile agar tidak kaku -->
    <div
        class="grid grid-cols-1 lg:grid-cols-2 gap-0 border-4 md:border-8 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] md:shadow-[16px_16px_0px_0px_rgba(0,0,0,1)] overflow-hidden">

        <!-- SISI KIRI: INFORMASI KONTAK -->
        <div class="bg-black text-white p-5 sm:p-8 lg:p-12 flex flex-col justify-between relative border-b-4 lg:border-b-0 lg:border-r-4 border-black"
            data-reveal style="--reveal-delay: 120ms;">
            <div class="absolute inset-0 halftone pointer-events-none opacity-20"></div>
            <div class="relative z-10">
                <h2
                    class="font-headline-xl uppercase italic leading-none mb-4 text-3xl sm:text-5xl font-black tracking-tight">
                    INITIATE <br class="hidden sm:block" /> TRANSMISSION
                </h2>
                <p class="font-body-lg mb-6 max-w-sm text-xs sm:text-base text-zinc-300">
                    Got a mission for the Architect? Submit your dossier below. Every submission is saved to the admin
                    inbox and triggers a notification.
                </p>
            </div>
            <div
                class="space-y-3 sm:space-y-4 font-label-bold uppercase relative z-10 text-[11px] sm:text-base tracking-wide">
                <p class="flex items-center gap-3"><span
                        class="material-symbols-outlined text-primary-container text-sm sm:text-xl">location_on</span>
                    SEMARANG SECTOR, ID</p>
                <a href="mailto:hello.nurhasansz@gmail.com"
                    class="flex items-center gap-3 hover:text-primary-container transition-colors break-all">
                    <span
                        class="material-symbols-outlined text-primary-container text-sm sm:text-xl">mail</span>hello.nurhasansz@gmail.com
                </a>
                <a href="https://linkedin.com/in/nurhasans/" target="_blank"
                    class="flex items-center gap-3 hover:text-primary-container transition-colors break-all">
                    <span
                        class="material-symbols-outlined text-primary-container text-sm sm:text-xl">share</span>linkedin.com/in/nurhasans/
                </a>
            </div>
        </div>

        <!-- SISI KANAN: FORM INPUT (Satu wrapper bersih, padding responsif) -->
        <div class="bg-white p-5 sm:p-8 lg:p-12" data-reveal style="--reveal-delay: 220ms;">
            @if ($contactSuccess)
                <div
                    class="mb-6 border-4 border-black bg-primary-container px-4 py-3 font-black uppercase text-xs sm:text-sm">
                    {{ $contactSuccess }}
                </div>
            @endif

            <form class="space-y-4 sm:space-y-6 relative" method="POST" action="{{ route('contact.store') }}"
                wire:submit.prevent="submitContact">
                @csrf
                <div>
                    <label class="block text-xs sm:text-sm font-black uppercase mb-1.5">OPERATIVE NAME</label>
                    <input
                        class="w-full border-4 border-black p-3 focus:ring-0 focus:border-primary-container outline-none font-body-md text-xs sm:text-base font-bold bg-zinc-50"
                        name="name" wire:model.defer="name" value="{{ old('name') }}" placeholder="YOUR NAME"
                        type="text" required />
                    @error('name')
                        <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs sm:text-sm font-black uppercase mb-1.5">MISSION FREQUENCY (EMAIL /
                        WA)</label>
                    <input
                        class="w-full border-4 border-black p-3 focus:ring-0 focus:border-primary-container outline-none font-body-md text-xs sm:text-base font-bold bg-zinc-50"
                        name="contact" wire:model.defer="contact" value="{{ old('contact') }}"
                        placeholder="YOUR@EMAIL.COM / 08XXXXXXXXXX" type="text" required />
                    @error('contact')
                        <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs sm:text-sm font-black uppercase mb-1.5">SUBJECT BRIEF</label>
                    <input
                        class="w-full border-4 border-black p-3 focus:ring-0 focus:border-primary-container outline-none font-body-md text-xs sm:text-base font-bold bg-zinc-50"
                        name="subject" wire:model.defer="subject" value="{{ old('subject') }}"
                        placeholder="PROJECT INQUIRY" type="text" />
                    @error('subject')
                        <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs sm:text-sm font-black uppercase mb-1.5">DOSSIER DETAILS</label>
                    <textarea
                        class="w-full border-4 border-black p-3 focus:ring-0 focus:border-primary-container outline-none font-body-md text-xs sm:text-base font-bold bg-zinc-50"
                        name="message" wire:model.defer="message" placeholder="DESCRIBE THE PROJECT..." rows="4" required>{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full bg-primary-container text-black font-black uppercase tracking-tight py-3 border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all text-base sm:text-xl">
                    SEND SIGNAL
                </button>

                <div class="absolute inset-0 hidden items-center justify-center bg-white/80" wire:loading.flex
                    wire:target="submitContact">
                    <div class="border-4 border-black bg-primary-container px-4 py-2 font-black uppercase text-xs">
                        Sending...
                    </div>
                </div>
            </form>
        </div>

    </div>
</section>
