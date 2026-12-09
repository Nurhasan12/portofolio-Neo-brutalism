<section id="contact" class="scroll-mt-28">
    <div class="mb-8">
        <p data-gsap-fade wire:ignore
            class="font-[family-name:var(--font-mono)] text-[11px] font-semibold uppercase tracking-[0.2em] text-[#0278C2] dark:text-[#F0FEA6] mb-2">
            06 · CONTACT
        </p>
        <h2 data-gsap-words wire:ignore
            class="font-[family-name:var(--font-display)] text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
            Start a Conversation
        </h2>
    </div>

    {{-- Full-Width Citrus Light-Leak Stage --}}
    <div class="citrus-gradient-stage rounded-[28px] sm:rounded-[36px] p-4 sm:p-8 lg:p-10 relative overflow-hidden">
        <div aria-hidden="true"
            class="pointer-events-none absolute -top-20 right-[18%] w-72 sm:w-96 h-72 sm:h-96 rounded-full bg-[#0278C2]/55 blur-[70px]">
        </div>
        <div aria-hidden="true"
            class="pointer-events-none absolute -bottom-24 right-[4%] w-72 sm:w-96 h-64 sm:h-80 rounded-full bg-[#FFED03]/70 blur-[75px]">
        </div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-stretch">

            {{-- Left Column: Headline + Dark Indigo Liquid Glass Info Dock --}}
            <div class="lg:col-span-5 flex flex-col justify-between gap-6 sm:gap-8 py-1 sm:py-2">
                <div class="space-y-3 sm:space-y-4">
                    <span data-gsap-fade wire:ignore
                        class="inline-flex items-center px-4 py-1.5 rounded-full bg-white/20 border border-white/40 backdrop-blur-md font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-[0.16em] text-white">
                        INITIATE TRANSMISSION
                    </span>

                    <h3 data-gsap-words wire:ignore
                        class="font-[family-name:var(--font-display)] text-[28px] sm:text-4xl font-extrabold tracking-tight leading-[1.1] text-white">
                        Let's build<br />
                        something<br />
                        unforgettable.
                    </h3>

                    <p data-gsap-fade wire:ignore class="text-sm text-white/90 leading-relaxed max-w-md">
                        Got a web platform, dashboard, or AI integration in mind? Send a message directly and it lands
                        straight in my inbox.
                    </p>
                </div>

                {{-- Dark Indigo Liquid Glass Dock (High contrast over bright Citrus yellow edge) --}}
                <div data-motion-card="enter-only" data-motion-index="0"
                    class="liquid-glass-dock rounded-[20px] sm:rounded-[22px] p-4 sm:p-5 space-y-2.5 text-xs sm:text-sm">
                    <p class="flex items-center gap-2.5 font-semibold text-white">
                        <span class="material-symbols-outlined text-[18px] text-white/75">location_on</span>
                        <span>Jakarta, Indonesia</span>
                    </p>
                    <a href="mailto:hello.nurhasansz@gmail.com"
                        class="flex items-center gap-2.5 font-bold text-[#FFED03] hover:underline break-all">
                        <span class="material-symbols-outlined text-[18px]">mail</span>
                        <span>hello.nurhasansz@gmail.com</span>
                    </a>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 pt-1 text-xs font-medium text-[#E2E8F0]">
                        <a href="https://github.com/Nurhasan12" target="_blank" rel="noopener noreferrer"
                            class="hover:text-[#FFED03] transition-colors">
                            github.com/Nurhasan12
                        </a>
                        <span class="opacity-45">·</span>
                        <a href="https://linkedin.com/in/nurhasans/" target="_blank" rel="noopener noreferrer"
                            class="hover:text-[#FFED03] transition-colors">
                            linkedin.com/in/nurhasans/
                        </a>
                    </div>
                </div>
            </div>

            {{-- Right Column: Floating Liquid Glass Contact Form --}}
            <div data-motion-card="enter-only" data-motion-index="1"
                class="lg:col-span-7 liquid-glass-elevated rounded-[24px] sm:rounded-[28px] p-4 sm:p-8 relative">
                <p
                    class="font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-[0.18em] text-[#0278C2] dark:text-[#F0FEA6] mb-4 sm:mb-5">
                    SEND A MESSAGE
                </p>

                @if ($contactSuccess)
                    <div
                        class="mb-5 rounded-2xl bg-[#F0FEA6] dark:bg-[#F0FEA6]/20 border border-white/70 dark:border-[#F0FEA6]/35 px-4 py-3 text-xs font-semibold text-[#14193E] dark:text-[#F0FEA6]">
                        {{ $contactSuccess }}
                    </div>
                @endif

                <form class="space-y-4 relative" method="POST" action="{{ route('contact.store') }}"
                    wire:submit.prevent="submitContact">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contact-name"
                                class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#1E293B] dark:text-[#CBD5E1] mb-1.5">
                                Name
                            </label>
                            <input id="contact-name" name="name" type="text" wire:model.defer="name"
                                value="{{ old('name') }}" placeholder="Your name" required
                                class="w-full rounded-2xl bg-white/80 dark:bg-[#0F1733]/80 border border-white dark:border-white/20 px-4 py-3 sm:py-2.5 text-base sm:text-sm text-[#0F172A] dark:text-[#F8FAFC] placeholder:text-[#64748B] dark:placeholder:text-[#94A3B8] focus:outline-none focus:ring-2 focus:ring-[#0278C2] transition" />
                            @error('name')
                                <p class="text-red-600 dark:text-red-400 text-xs font-semibold mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact-freq"
                                class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#1E293B] dark:text-[#CBD5E1] mb-1.5">
                                Email or WhatsApp
                            </label>
                            <input id="contact-freq" name="contact" type="text" wire:model.defer="contact"
                                value="{{ old('contact') }}" placeholder="you@email.com / 08..." required
                                class="w-full rounded-2xl bg-white/80 dark:bg-[#0F1733]/80 border border-white dark:border-white/20 px-4 py-3 sm:py-2.5 text-base sm:text-sm text-[#0F172A] dark:text-[#F8FAFC] placeholder:text-[#64748B] dark:placeholder:text-[#94A3B8] focus:outline-none focus:ring-2 focus:ring-[#0278C2] transition" />
                            @error('contact')
                                <p class="text-red-600 dark:text-red-400 text-xs font-semibold mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="contact-subject"
                            class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#1E293B] dark:text-[#CBD5E1] mb-1.5">
                            Subject
                        </label>
                        <input id="contact-subject" name="subject" type="text" wire:model.defer="subject"
                            value="{{ old('subject') }}" placeholder="Project inquiry / collaboration"
                            class="w-full rounded-2xl bg-white/80 dark:bg-[#0F1733]/80 border border-white dark:border-white/20 px-4 py-3 sm:py-2.5 text-base sm:text-sm text-[#0F172A] dark:text-[#F8FAFC] placeholder:text-[#64748B] dark:placeholder:text-[#94A3B8] focus:outline-none focus:ring-2 focus:ring-[#0278C2] transition" />
                        @error('subject')
                            <p class="text-red-600 dark:text-red-400 text-xs font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact-message"
                            class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#1E293B] dark:text-[#CBD5E1] mb-1.5">
                            Message
                        </label>
                        <textarea id="contact-message" name="message" rows="4" wire:model.defer="message"
                            placeholder="Tell me about your project, timeline, and goals..." required
                            class="w-full rounded-2xl bg-white/80 dark:bg-[#0F172A]/80 border border-white dark:border-white/20 px-4 py-3 sm:py-2.5 text-base sm:text-sm text-[#0F172A] dark:text-[#F8FAFC] placeholder:text-[#64748B] dark:placeholder:text-[#94A3B8] focus:outline-none focus:ring-2 focus:ring-[#0278C2] transition">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-red-600 dark:text-red-400 text-xs font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="citrus-btn-primary w-full inline-flex items-center justify-center gap-2 py-3.5 sm:py-3 rounded-full text-sm font-bold cursor-pointer">
                        <span>Send Signal</span>
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </button>

                    {{-- Livewire Loading Overlay --}}
                    <div class="absolute inset-0 hidden items-center justify-center rounded-2xl bg-white/60 dark:bg-[#070B18]/65 backdrop-blur-sm"
                        wire:loading.flex wire:target="submitContact">
                        <span
                            class="liquid-glass-pill px-5 py-2.5 rounded-full text-xs font-bold text-[#0F172A] dark:text-[#F8FAFC]">
                            Sending signal...
                        </span>
                    </div>
                </form>
            </div>

        </div>
    </div>
</section>
