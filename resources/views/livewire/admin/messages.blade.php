<div class="p-4 md:p-6 space-y-4" wire:poll.20s>
    <section
        class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 border-l-4 md:border-l-8 border-primary pl-4 md:pl-6 py-3 bg-surface-container-lowest relative overflow-hidden">
        <div class="absolute inset-0 halftone pointer-events-none opacity-15"></div>
        <div class="relative z-10">
            <h2 class="text-4xl font-black uppercase mb-3 leading-none">Message Inbox</h2>
            <p class="font-body-lg text-xs md:text-sm mt-1 max-w-2xl text-on-surface-variant">All messages from the
                contact page will appear here first. From this dashboard, you can check, mark as read, and reply via
                email or WhatsApp according to the contact type.</p>
        </div>
        <div class="relative z-10 grid grid-cols-2 gap-3 w-full lg:w-auto">
            <div class="px-4 py-3 neo-border bg-primary-container text-on-primary-container font-black">
                <span class="block text-[10px] uppercase tracking-wider opacity-80">Total</span>
                <span class="text-2xl">{{ $totalMessages }}</span>
            </div>
            <div class="px-4 py-3 neo-border bg-on-background text-white font-black">
                <span class="block text-[10px] uppercase tracking-wider opacity-80">Unread</span>
                <span class="text-2xl">{{ $unreadMessages }}</span>
            </div>
        </div>
    </section>

    <div class="neo-card p-4 md:p-5 border-2 md:border-4 border-on-background bg-surface-container-lowest">
        <div class="flex flex-col md:flex-row gap-3 md:items-center md:justify-between mb-4">
            <div>
                <h3 class="text-xl md:text-2xl font-black uppercase italic">Incoming Signals</h3>
                <p class="text-xs text-on-surface-variant uppercase tracking-wide">Search by name, contact, subject, or
                    message content.</p>
            </div>
            <input type="text" wire:model.live.debounce.300ms="search"
                class="w-full md:w-96 border-2 border-on-background px-4 py-3 font-bold uppercase text-xs md:text-sm bg-white outline-none focus:border-primary"
                placeholder="SEARCH MESSAGES" />
        </div>

        <div class="space-y-3">
            @forelse ($messages as $message)
                <article
                    class="border-2 md:border-4 border-on-background bg-surface p-4 md:p-5 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] {{ $message->is_read ? 'opacity-85' : 'bg-primary-container/20' }}">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="font-black text-lg uppercase tracking-tight">{{ $message->name }}</h4>
                                <span
                                    class="px-2 py-1 border-2 border-on-background text-[10px] font-black uppercase {{ $message->is_read ? 'bg-secondary-container' : 'bg-primary-container' }}">
                                    {{ $message->is_read ? 'Read' : 'New' }}
                                </span>
                            </div>
                            <p class="text-xs md:text-sm font-bold uppercase tracking-wide text-on-surface-variant">
                                {{ $message->contactLabel() }}: {{ $message->email }}
                            </p>
                            <p class="text-xs md:text-sm font-black uppercase">
                                {{ $message->subject ?: 'No subject provided' }}</p>
                            <p class="text-sm leading-relaxed text-on-surface-variant max-w-4xl whitespace-pre-line">
                                {{ $message->message }}
                            </p>
                        </div>
                        <div class="flex flex-col items-start md:items-end gap-2 shrink-0">
                            <span class="text-[10px] font-black uppercase tracking-wider text-on-surface-variant">
                                {{ $message->created_at->format('d M Y, H:i') }}
                            </span>
                            <div class="flex gap-2 flex-wrap md:justify-end">
                                <a href="{{ $message->replyUrl() }}"
                                    @if ($message->isWhatsAppContact()) target="_blank" rel="noopener" @endif
                                    class="px-3 py-2 border-2 border-on-background bg-white text-[10px] font-black uppercase hover:bg-primary-container transition-colors">
                                    {{ $message->replyLabel() }}
                                </a>
                                @if (!$message->is_read)
                                    <button type="button" wire:click="markAsRead({{ $message->id }})"
                                        class="px-3 py-2 border-2 border-on-background bg-primary-container text-[10px] font-black uppercase hover:translate-x-0.5 hover:translate-y-0.5 transition-transform">
                                        Mark Read
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="border-2 md:border-4 border-dashed border-on-background bg-white p-8 text-center">
                    <p class="text-xl font-black uppercase">No messages yet</p>
                    <p class="text-xs uppercase tracking-wider text-on-surface-variant mt-2">new messages will appear
                        here automatically.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-5">
            {{ $messages->links() }}
        </div>
    </div>
</div>
