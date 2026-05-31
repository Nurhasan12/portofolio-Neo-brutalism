<div>
    @php
        $isGuest = !auth()->check();
    @endphp
    <x-guest-banner />
    <div class="p-gutter space-y-stack-lg pb-margin-page">
        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
            <div
                class="bg-surface border-4 border-on-background p-stack-md comic-shadow flex flex-col gap-2 relative overflow-hidden group">
                <div
                    class="absolute -right-4 -top-4 w-16 h-16 bg-primary-container border-4 border-on-background rotate-12 group-hover:rotate-45 transition-transform">
                </div>
                <span class="font-label-bold text-label-bold uppercase text-on-surface-variant">Total Projects</span>
                <span class="font-headline-lg text-headline-lg font-black">{{ \App\Models\Project::count() }}</span>
                <div class="h-1 bg-on-background w-1/2 mt-2"></div>
            </div>
            <div
                class="bg-primary-container border-4 border-on-background p-stack-md comic-shadow flex flex-col gap-2 relative overflow-hidden group">
                <span class="font-label-bold text-label-bold uppercase text-on-primary-container">Certificates
                    Earned</span>
                <span
                    class="font-headline-lg text-headline-lg font-black">{{ \App\Models\CertificatesModel::count() }}</span>
                <div class="h-1 bg-on-background w-2/3 mt-2"></div>
            </div>
            <div
                class="bg-surface border-4 border-on-background p-stack-md comic-shadow flex flex-col gap-2 relative overflow-hidden group {{ $isGuest ? 'opacity-70' : '' }}">
                <span class="font-label-bold text-label-bold uppercase text-on-surface-variant">Total Messages</span>
                <span class="font-headline-lg text-headline-lg font-black">
                    {{ $isGuest ? '—' : $totalMessages }}
                </span>
                <div class="h-1 bg-on-background w-full mt-2"></div>
            </div>
            <div
                class="bg-surface border-4 border-on-background p-stack-md comic-shadow flex flex-col gap-2 relative overflow-hidden group {{ $isGuest ? 'opacity-70' : '' }}">
                <span class="font-label-bold text-label-bold uppercase text-on-surface-variant">Unread Messages</span>
                <span class="font-headline-lg text-headline-lg font-black text-primary">
                    {{ $isGuest ? '—' : $unreadMessages }}
                </span>
                <div class="h-1 bg-primary w-3/4 mt-2"></div>
            </div>
        </section>

        @auth
            <section class="grid grid-cols-1 md:grid-cols-2 gap-gutter mt-gutter">
                <div class="bg-surface border-4 border-on-background comic-shadow p-stack-md">
                    <div class="flex items-center justify-between gap-3 mb-3">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined">description</span>
                            <h3 class="font-headline-md text-body-lg font-black uppercase">Resume Indonesia</h3>
                        </div>
                        <span
                            class="text-[10px] font-black uppercase px-2 py-1 border-2 border-on-background {{ $resume?->resume_id_path ? 'bg-primary-container' : 'bg-secondary-container' }}">
                            {{ $resume?->resume_id_path ? 'Uploaded' : 'Empty' }}
                        </span>
                    </div>
                    <div class="space-y-3">
                        <input type="file" wire:model="resume_id_file" accept=".pdf"
                            class="w-full bg-surface border-2 border-on-background px-3 py-2 text-xs font-bold" />
                        @if ($resume?->resume_id_path)
                            <div class="flex flex-wrap gap-2 text-[10px] font-black uppercase">
                                <a href="{{ asset('storage/' . $resume->resume_id_path) }}" target="_blank" rel="noreferrer"
                                    class="px-2 py-1 border-2 border-on-background bg-secondary-container">
                                    View Resume
                                </a>
                                <a href="{{ asset('storage/' . $resume->resume_id_path) }}" download
                                    class="px-2 py-1 border-2 border-on-background bg-on-background text-surface">
                                    Download
                                </a>
                            </div>
                        @endif
                        <div class="flex gap-2">
                            <button type="button" wire:click="saveResumeId"
                                class="flex-1 py-2 bg-primary-container border-2 border-on-background font-black uppercase text-xs shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition-all">
                                {{ $resume?->resume_id_path ? 'Update Resume' : 'Upload Resume' }}
                            </button>
                            <button type="button" wire:click="deleteResumeId"
                                class="px-3 py-2 border-2 border-on-background font-black uppercase text-xs hover:bg-error hover:text-on-error transition-all">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>

                <div class="bg-surface border-4 border-on-background comic-shadow p-stack-md">
                    <div class="flex items-center justify-between gap-3 mb-3">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined">language</span>
                            <h3 class="font-headline-md text-body-lg font-black uppercase">Resume English</h3>
                        </div>
                        <span
                            class="text-[10px] font-black uppercase px-2 py-1 border-2 border-on-background {{ $resume?->resume_en_path ? 'bg-primary-container' : 'bg-secondary-container' }}">
                            {{ $resume?->resume_en_path ? 'Uploaded' : 'Empty' }}
                        </span>
                    </div>
                    <div class="space-y-3">
                        <input type="file" wire:model="resume_en_file" accept=".pdf"
                            class="w-full bg-surface border-2 border-on-background px-3 py-2 text-xs font-bold" />
                        @if ($resume?->resume_en_path)
                            <div class="flex flex-wrap gap-2 text-[10px] font-black uppercase">
                                <a href="{{ asset('storage/' . $resume->resume_en_path) }}" target="_blank"
                                    rel="noreferrer" class="px-2 py-1 border-2 border-on-background bg-secondary-container">
                                    View Resume
                                </a>
                                <a href="{{ asset('storage/' . $resume->resume_en_path) }}" download
                                    class="px-2 py-1 border-2 border-on-background bg-on-background text-surface">
                                    Download
                                </a>
                            </div>
                        @endif
                        <div class="flex gap-2">
                            <button type="button" wire:click="saveResumeEn"
                                class="flex-1 py-2 bg-primary-container border-2 border-on-background font-black uppercase text-xs shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition-all">
                                {{ $resume?->resume_en_path ? 'Update Resume' : 'Upload Resume' }}
                            </button>
                            <button type="button" wire:click="deleteResumeEn"
                                class="px-3 py-2 border-2 border-on-background font-black uppercase text-xs hover:bg-error hover:text-on-error transition-all">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        @else
            <section class="mt-gutter">
                <div class="relative overflow-hidden bg-surface border-4 border-on-background comic-shadow p-6 md:p-8">
                    <div class="absolute inset-0 halftone pointer-events-none opacity-30"></div>
                    <div
                        class="absolute -top-6 -right-6 w-20 h-20 bg-primary-container border-4 border-on-background rotate-12">
                    </div>
                    <div class="relative z-10 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                        <div class="md:col-span-7">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="material-symbols-outlined">lock</span>
                                <span class="text-[10px] font-black uppercase tracking-[0.3em]">Resume Vault</span>
                            </div>
                            <h3 class="font-headline-lg text-body-lg font-black uppercase">Access Locked</h3>
                            <p class="text-sm text-on-surface-variant mt-2 max-w-xl">
                                You are in Guest Mode. Since this is my personal portfolio, login access is disabled for
                                visitors. However, you can fully explore the live demo, features, and content across the
                                entire site.
                            </p>
                        </div>
                        <div class="md:col-span-5">
                            <div class="bg-primary-container border-4 border-on-background p-4">
                                <p class="text-xs font-black uppercase mb-2">Why locked?</p>
                                <div class="space-y-2 text-xs font-bold uppercase tracking-wider">
                                    <p>1. Resume files are restricted.</p>
                                    <p>2. Versioning needs admin control.</p>
                                    <p>3. Activity is logged per user.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endauth

        @auth
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
                <section class="lg:col-span-8 bg-surface border-4 border-on-background comic-shadow overflow-hidden">
                    <div class="p-stack-sm bg-on-background text-white flex justify-between items-center px-gutter">
                        <h2 class="font-headline-md text-headline-md uppercase tracking-tight italic">Latest Messages</h2>
                        <a href="{{ route('admin.messages') }}" wire:navigate
                            class="text-xs font-bold border-2 border-white px-3 py-1 hover:bg-white hover:text-black transition-colors uppercase">Open
                            Inbox</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-secondary-container border-b-4 border-on-background">
                                <tr>
                                    <th class="p-4 font-black uppercase text-xs">Sender</th>
                                    <th class="p-4 font-black uppercase text-xs">Subject</th>
                                    <th class="p-4 font-black uppercase text-xs">Status</th>
                                    <th class="p-4 font-black uppercase text-xs">When</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y-2 divide-on-background">
                                @forelse ($latestMessages as $message)
                                    <tr class="hover:bg-primary-container/10 transition-colors">
                                        <td class="p-4">
                                            <div class="font-black uppercase">{{ $message->name }}</div>
                                            <div class="text-[11px] text-on-surface-variant">
                                                {{ $message->contactLabel() }}:
                                                {{ $message->email }}</div>
                                        </td>
                                        <td class="p-4 font-bold uppercase">{{ $message->subject ?: 'No subject' }}</td>
                                        <td class="p-4">
                                            <span
                                                class="px-2 py-1 border-2 border-on-background text-[10px] font-black uppercase {{ $message->is_read ? 'bg-secondary-container' : 'bg-primary-container' }}">
                                                {{ $message->is_read ? 'Read' : 'New' }}
                                            </span>
                                        </td>
                                        <td class="p-4 text-xs font-mono">{{ $message->created_at->diffForHumans() }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4"
                                            class="p-6 text-center text-sm uppercase tracking-wider text-on-surface-variant">
                                            No
                                            messages yet</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <aside class="lg:col-span-4 flex flex-col gap-gutter">
                    <div
                        class="bg-surface border-4 border-on-background comic-shadow p-stack-md flex flex-col gap-4 relative">
                        <div
                            class="absolute -top-4 -left-4 bg-on-background text-white font-black text-[10px] px-3 py-1 uppercase italic border-2 border-on-background">
                            Inbox Priority</div>
                        <h3 class="font-headline-md text-body-lg font-black uppercase mt-2">Quick Action</h3>
                        <p class="text-sm text-on-surface-variant">Pesan baru otomatis masuk ke halaman inbox admin dan
                            bisa
                            dibalas langsung via email atau dibuka ke chat WhatsApp.</p>
                        <a href="{{ route('admin.messages') }}" wire:navigate
                            class="w-full py-3 bg-on-background text-white font-black uppercase tracking-widest btn-interact text-center">View
                            All Messages</a>
                    </div>
                    <div
                        class="bg-primary-container border-4 border-on-background comic-shadow p-stack-md flex flex-col gap-4">
                        <h3 class="font-headline-md text-body-lg font-black uppercase">Contact Flow</h3>
                        <div class="space-y-3 text-xs font-bold uppercase tracking-wider">
                            <p>1. Visitor submits the contact form.</p>
                            <p>2. Message is saved to the inbox table.</p>
                            <p>3. Email notification is sent automatically.</p>
                            <p>4. Optional WhatsApp webhook can be enabled in config.</p>
                        </div>
                    </div>
                </aside>
            </div>
        @else
            {{-- Guest: section hidden --}}
        @endauth
    </div>
</div>
