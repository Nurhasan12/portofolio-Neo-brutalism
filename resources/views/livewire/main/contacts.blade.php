<section id="contact" class="mb-10">

    <!-- Header Section (Lebih Rapat) -->
    <div class="border-b-4 border-black mb-10 pb-3 relative z-10">
        <h2 class="font-headline-lg text-black uppercase italic font-black text-4xl md:text-5xl tracking-tighter">
            THE <span class="bg-primary-container px-3 text-black not-italic">CONTACT</span>
        </h2>
        <div class="flex justify-between items-center mt-1.5">
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-600">CONTACT EDITION • VOL. 88 • NO.
                200</span>
            <span class="text-[10px] font-black uppercase tracking-wider text-zinc-600">Send SignaL;</span>
        </div>
    </div>

    <div
        class="grid grid-cols-1 lg:grid-cols-2 gap-0 border-8 border-black shadow-[16px_16px_0px_0px_rgba(0,0,0,1)] overflow-hidden">
        <div class="bg-black text-white p-12 flex flex-col justify-between relative">
            <div class="absolute inset-0 halftone pointer-events-none opacity-20"></div>
            <div>
                <h2 class="font-headline-xl uppercase italic leading-none mb-6">INITIATE <br /> TRANSMISSION
                </h2>
                <p class="font-body-lg mb-8 max-w-sm">Got a mission for the Architect? Submit your dossier
                    below. Every submission is saved to the admin inbox and triggers a notification.
                </p>
            </div>
            <div class="space-y-4 font-label-bold uppercase">
                <p class="flex items-center gap-4"><span
                        class="material-symbols-outlined text-primary-container">location_on</span> JAKARTA
                    SECTOR, INDONESIA</p>
                <a href="mailto:hello.nurhasansz@gmail.com"
                    class="flex items-center gap-4 hover:text-primary-container transition-colors"><span
                        class="material-symbols-outlined text-primary-container">mail</span>
                    hello.nurhasansz@gmail.com</a>
                <a href="https://linkedin.com/in/nurhasans/" target="_blank"
                    class="flex items-center gap-4 hover:text-primary-container transition-colors"><span
                        class="material-symbols-outlined text-primary-container">share</span>
                    @linkedin.com/in/nurhasans/</a>
            </div>
        </div>
        <div class="bg-white p-12">
            @if ($contactSuccess)
                <div class="mb-6 border-4 border-black bg-primary-container px-4 py-3 font-black uppercase text-sm">
                    {{ $contactSuccess }}
                </div>
            @endif

            <form class="space-y-6" method="POST" action="{{ route('contact.store') }}"
                wire:submit.prevent="submitContact">
                @csrf
                <div>
                    <label class="block font-label-bold uppercase mb-2">OPERATIVE NAME</label>
                    <input
                        class="w-full border-4 border-black p-4 focus:ring-0 focus:border-primary-container outline-none font-body-md"
                        name="name" wire:model.defer="name" value="{{ old('name') }}" placeholder="YOUR NAME"
                        type="text" required />
                    @error('name')
                        <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block font-label-bold uppercase mb-2">MISSION FREQUENCY (EMAIL / WA)</label>
                    <input
                        class="w-full border-4 border-black p-4 focus:ring-0 focus:border-primary-container outline-none font-body-md"
                        name="contact" wire:model.defer="contact" value="{{ old('contact') }}"
                        placeholder="YOUR@EMAIL.COM / 08XXXXXXXXXX" type="text" required />
                    @error('contact')
                        <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block font-label-bold uppercase mb-2">SUBJECT BRIEF</label>
                    <input
                        class="w-full border-4 border-black p-4 focus:ring-0 focus:border-primary-container outline-none font-body-md"
                        name="subject" wire:model.defer="subject" value="{{ old('subject') }}"
                        placeholder="PROJECT INQUIRY" type="text" />
                    @error('subject')
                        <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block font-label-bold uppercase mb-2">DOSSIER DETAILS</label>
                    <textarea class="w-full border-4 border-black p-4 focus:ring-0 focus:border-primary-container outline-none font-body-md"
                        name="message" wire:model.defer="message" placeholder="DESCRIBE THE PROJECT..." rows="4" required>{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit"
                    class="w-full bg-primary-container text-black font-epilogue font-black uppercase tracking-tighter py-4 border-4 border-black shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all text-xl">
                    SEND SIGNAL
                </button>
            </form>
        </div>
    </div>
</section>
