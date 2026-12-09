<div class="p-4 sm:p-6 space-y-6 max-w-7xl mx-auto" wire:poll.20s>
    {{-- Header + Metrics --}}
    <section class="liquid-glass-elevated rounded-[28px] p-6 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-5">
        <div>
            <p class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.18em] text-[#0278C2] dark:text-[#F0FEA6] mb-1.5">
                CONTACT SIGNALS
            </p>
            <h2 class="font-[family-name:var(--font-display)] text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
                Message Inbox
            </h2>
            <p class="text-xs sm:text-sm text-[#475569] dark:text-[#94A3B8] mt-1 max-w-2xl">
                Every submission from the portfolio contact form lands here. Review, mark as read, and reply via email or WhatsApp.
            </p>
        </div>

        <div class="grid grid-cols-2 gap-3 w-full lg:w-auto shrink-0">
            <div class="liquid-glass rounded-2xl px-5 py-3 text-center">
                <span class="block font-[family-name:var(--font-mono)] text-[10px] uppercase tracking-wider text-[#64748B] dark:text-[#94A3B8]">Total</span>
                <span class="font-[family-name:var(--font-display)] text-2xl font-extrabold">{{ $totalMessages }}</span>
            </div>
            <div class="rounded-2xl px-5 py-3 text-center bg-[#FFED03] text-[#14193E] shadow-sm">
                <span class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider opacity-80">Unread</span>
                <span class="font-[family-name:var(--font-display)] text-2xl font-extrabold">{{ $unreadMessages }}</span>
            </div>
        </div>
    </section>

    {{-- Inbox List --}}
    <div class="liquid-glass rounded-[28px] p-5 sm:p-6 space-y-5">
        <div class="flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
            <div>
                <h3 class="font-[family-name:var(--font-display)] text-lg font-bold text-[#0F172A] dark:text-[#F8FAFC]">
                    Incoming Signals
                </h3>
                <p class="text-xs text-[#64748B] dark:text-[#94A3B8]">Search by name, contact, subject, or message content.</p>
            </div>
            <input type="text" wire:model.live.debounce.300ms="search"
                class="citrus-input md:w-80" placeholder="Search messages..." />
        </div>

        <div class="space-y-4">
            @forelse ($messages as $message)
                <article class="liquid-glass rounded-[22px] p-5 transition-all {{ $message->is_read
                    ? 'opacity-85'
                    : 'ring-2 ring-[#FFED03]/70' }}">
                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                        <div class="space-y-2 min-w-0">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h4 class="font-[family-name:var(--font-display)] text-base sm:text-lg font-bold text-[#0F172A] dark:text-[#F8FAFC]">
                                    {{ $message->name }}
                                </h4>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $message->is_read
                                    ? 'bg-white/60 dark:bg-white/10 text-[#64748B] dark:text-[#94A3B8]'
                                    : 'bg-[#FFED03] text-[#14193E]' }}">
                                    {{ $message->is_read ? 'Read' : 'New' }}
                                </span>
                            </div>

                            <p class="font-[family-name:var(--font-mono)] text-xs font-semibold text-[#0278C2] dark:text-[#F0FEA6]">
                                {{ $message->contactLabel() }}: {{ $message->email }}
                            </p>

                            <p class="text-xs sm:text-sm font-bold text-[#0F172A] dark:text-[#F8FAFC]">
                                {{ $message->subject ?: 'No subject provided' }}
                            </p>

                            <p class="text-sm leading-relaxed text-[#334155] dark:text-[#CBD5E1] max-w-4xl whitespace-pre-line">
                                {{ $message->message }}
                            </p>
                        </div>

                        <div class="flex flex-col items-start md:items-end gap-2.5 shrink-0">
                            <span class="font-[family-name:var(--font-mono)] text-[11px] text-[#64748B] dark:text-[#94A3B8]">
                                {{ $message->created_at->format('d M Y, H:i') }}
                            </span>
                            <div class="flex flex-wrap gap-2 md:justify-end">
                                <a href="{{ $message->replyUrl() }}"
                                    @if ($message->isWhatsAppContact()) target="_blank" rel="noopener noreferrer" @endif
                                    class="liquid-glass-pill px-4 py-2 rounded-full text-xs font-semibold text-[#0F172A] dark:text-[#F8FAFC] hover:-translate-y-0.5 transition-all">
                                    {{ $message->replyLabel() }}
                                </a>
                                @if (! $message->is_read)
                                    <button type="button" wire:click="markAsRead({{ $message->id }})"
                                        class="citrus-btn-primary px-4 py-2 rounded-full text-xs font-bold cursor-pointer">
                                        Mark Read
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="liquid-glass rounded-[22px] p-10 text-center">
                    <p class="font-[family-name:var(--font-display)] text-lg font-bold text-[#0F172A] dark:text-[#F8FAFC]">
                        No messages yet
                    </p>
                    <p class="text-xs text-[#64748B] dark:text-[#94A3B8] mt-1">
                        New inquiries from your portfolio will appear here automatically.
                    </p>
                </div>
            @endforelse
        </div>

        <div>
            {{ $messages->links('components.pagination') }}
        </div>
    </div>
</div>
