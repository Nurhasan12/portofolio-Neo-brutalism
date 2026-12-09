<div class="p-4 sm:p-6 space-y-6 max-w-7xl mx-auto">
    {{-- KPI Metrics Grid --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="liquid-glass-elevated rounded-[24px] p-5 flex flex-col justify-between gap-3">
            <div class="flex items-center justify-between">
                <span class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.16em] text-[#0278C2] dark:text-[#F0FEA6]">
                    Total Projects
                </span>
                <span class="material-symbols-outlined text-[20px] text-[#0278C2] dark:text-[#F0FEA6]">work</span>
            </div>
            <p class="font-[family-name:var(--font-display)] text-4xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
                {{ \App\Models\Project::count() }}
            </p>
            <div class="h-1 w-12 rounded-full bg-[#2B3378] dark:bg-[#0278C2]"></div>
        </div>

        <div class="liquid-glass-elevated rounded-[24px] p-5 flex flex-col justify-between gap-3">
            <div class="flex items-center justify-between">
                <span class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.16em] text-[#0278C2] dark:text-[#F0FEA6]">
                    Certificates
                </span>
                <span class="material-symbols-outlined text-[20px] text-[#0278C2] dark:text-[#F0FEA6]">verified</span>
            </div>
            <p class="font-[family-name:var(--font-display)] text-4xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
                {{ \App\Models\CertificatesModel::count() }}
            </p>
            <div class="h-1 w-16 rounded-full bg-[#0278C2]"></div>
        </div>

        <div class="liquid-glass-elevated rounded-[24px] p-5 flex flex-col justify-between gap-3">
            <div class="flex items-center justify-between">
                <span class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.16em] text-[#0278C2] dark:text-[#F0FEA6]">
                    Total Messages
                </span>
                <span class="material-symbols-outlined text-[20px] text-[#0278C2] dark:text-[#F0FEA6]">mail</span>
            </div>
            <p class="font-[family-name:var(--font-display)] text-4xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
                {{ $totalMessages }}
            </p>
            <div class="h-1 w-20 rounded-full bg-[#F0FEA6]"></div>
        </div>

        <div class="liquid-glass-elevated rounded-[24px] p-5 flex flex-col justify-between gap-3">
            <div class="flex items-center justify-between">
                <span class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.16em] text-[#0278C2] dark:text-[#F0FEA6]">
                    Unread Inbox
                </span>
                <span class="px-2.5 py-0.5 rounded-full bg-[#FFED03] text-[#14193E] text-[10px] font-bold">
                    PRIORITY
                </span>
            </div>
            <p class="font-[family-name:var(--font-display)] text-4xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
                {{ $unreadMessages }}
            </p>
            <div class="h-1 w-16 rounded-full bg-[#FFED03]"></div>
        </div>
    </section>

    {{-- Resume Management --}}
    <section class="grid grid-cols-1 md:grid-cols-2 gap-5">
        {{-- Resume Indonesia --}}
        <div class="liquid-glass rounded-[24px] p-6 space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-[#2B3378]/10 dark:bg-white/10 text-[#2B3378] dark:text-[#F0FEA6] inline-flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">description</span>
                    </span>
                    <div>
                        <h2 class="font-[family-name:var(--font-display)] text-base font-bold text-[#0F172A] dark:text-[#F8FAFC]">
                            Resume Indonesia
                        </h2>
                        <p class="text-[11px] text-[#64748B] dark:text-[#94A3B8]">PDF document (max 10MB)</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $resume?->resume_id_path
                    ? 'bg-[#F0FEA6] text-[#14193E]'
                    : 'bg-white/60 dark:bg-white/10 text-[#64748B] dark:text-[#94A3B8]' }}">
                    {{ $resume?->resume_id_path ? 'Uploaded' : 'Empty' }}
                </span>
            </div>

            <input type="file" wire:model="resume_id_file" accept=".pdf"
                class="citrus-input text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:bg-[#2B3378] file:text-white dark:file:bg-[#FFED03] dark:file:text-[#14193E] file:text-xs file:font-semibold cursor-pointer" />
            @error('resume_id_file')
                <p class="text-xs font-semibold text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror

            @if ($resume?->resume_id_path)
                <div class="flex flex-wrap gap-2">
                    <a href="{{ asset('storage/' . $resume->resume_id_path) }}" target="_blank" rel="noreferrer"
                        class="liquid-glass-pill px-3.5 py-1.5 rounded-full text-xs font-semibold text-[#0F172A] dark:text-[#F8FAFC]">
                        View PDF
                    </a>
                    <a href="{{ asset('storage/' . $resume->resume_id_path) }}" download
                        class="liquid-glass-pill px-3.5 py-1.5 rounded-full text-xs font-semibold text-[#0278C2] dark:text-[#F0FEA6]">
                        Download
                    </a>
                </div>
            @endif

            <div class="flex gap-2.5 pt-1">
                <button type="button" wire:click="saveResumeId"
                    class="citrus-btn-primary flex-1 py-2.5 rounded-full text-xs font-bold cursor-pointer">
                    {{ $resume?->resume_id_path ? 'Update Resume' : 'Upload Resume' }}
                </button>
                <button type="button" wire:click="deleteResumeId"
                    class="liquid-glass-pill px-4 py-2.5 rounded-full text-xs font-semibold text-red-600 dark:text-red-400 hover:bg-red-500 hover:text-white transition-colors cursor-pointer">
                    Delete
                </button>
            </div>
        </div>

        {{-- Resume English --}}
        <div class="liquid-glass rounded-[24px] p-6 space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-[#0278C2]/10 dark:bg-white/10 text-[#0278C2] dark:text-[#F0FEA6] inline-flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">language</span>
                    </span>
                    <div>
                        <h2 class="font-[family-name:var(--font-display)] text-base font-bold text-[#0F172A] dark:text-[#F8FAFC]">
                            Resume English
                        </h2>
                        <p class="text-[11px] text-[#64748B] dark:text-[#94A3B8]">PDF document (max 10MB)</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $resume?->resume_en_path
                    ? 'bg-[#F0FEA6] text-[#14193E]'
                    : 'bg-white/60 dark:bg-white/10 text-[#64748B] dark:text-[#94A3B8]' }}">
                    {{ $resume?->resume_en_path ? 'Uploaded' : 'Empty' }}
                </span>
            </div>

            <input type="file" wire:model="resume_en_file" accept=".pdf"
                class="citrus-input text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:bg-[#2B3378] file:text-white dark:file:bg-[#FFED03] dark:file:text-[#14193E] file:text-xs file:font-semibold cursor-pointer" />
            @error('resume_en_file')
                <p class="text-xs font-semibold text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror

            @if ($resume?->resume_en_path)
                <div class="flex flex-wrap gap-2">
                    <a href="{{ asset('storage/' . $resume->resume_en_path) }}" target="_blank" rel="noreferrer"
                        class="liquid-glass-pill px-3.5 py-1.5 rounded-full text-xs font-semibold text-[#0F172A] dark:text-[#F8FAFC]">
                        View PDF
                    </a>
                    <a href="{{ asset('storage/' . $resume->resume_en_path) }}" download
                        class="liquid-glass-pill px-3.5 py-1.5 rounded-full text-xs font-semibold text-[#0278C2] dark:text-[#F0FEA6]">
                        Download
                    </a>
                </div>
            @endif

            <div class="flex gap-2.5 pt-1">
                <button type="button" wire:click="saveResumeEn"
                    class="citrus-btn-primary flex-1 py-2.5 rounded-full text-xs font-bold cursor-pointer">
                    {{ $resume?->resume_en_path ? 'Update Resume' : 'Upload Resume' }}
                </button>
                <button type="button" wire:click="deleteResumeEn"
                    class="liquid-glass-pill px-4 py-2.5 rounded-full text-xs font-semibold text-red-600 dark:text-red-400 hover:bg-red-500 hover:text-white transition-colors cursor-pointer">
                    Delete
                </button>
            </div>
        </div>
    </section>

    {{-- Bottom Split: Latest Messages + Quick Actions --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <section class="lg:col-span-8 liquid-glass rounded-[26px] overflow-hidden">
            <div class="px-6 py-4 flex items-center justify-between border-b border-[#0F172A]/10 dark:border-white/10">
                <div>
                    <p class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.16em] text-[#0278C2] dark:text-[#F0FEA6]">
                        RECENT SIGNALS
                    </p>
                    <h2 class="font-[family-name:var(--font-display)] text-lg font-extrabold text-[#0F172A] dark:text-[#F8FAFC]">
                        Latest Messages
                    </h2>
                </div>
                <a href="{{ route('admin.messages') }}" wire:navigate
                    class="liquid-glass-pill px-4 py-2 rounded-full text-xs font-semibold text-[#0F172A] dark:text-[#F8FAFC] hover:-translate-y-0.5 transition-all">
                    Open Inbox →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#0F172A]/10 dark:border-white/10 text-[10px] font-[family-name:var(--font-mono)] uppercase tracking-wider text-[#64748B] dark:text-[#94A3B8]">
                            <th class="px-6 py-3">Sender</th>
                            <th class="px-6 py-3">Subject</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Received</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#0F172A]/10 dark:divide-white/10 text-xs sm:text-sm">
                        @forelse ($latestMessages as $message)
                            <tr class="hover:bg-white/40 dark:hover:bg-white/5 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-[#0F172A] dark:text-[#F8FAFC]">{{ $message->name }}</div>
                                    <div class="text-[11px] text-[#64748B] dark:text-[#94A3B8]">
                                        {{ $message->contactLabel() }}: {{ $message->email }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-medium text-[#334155] dark:text-[#CBD5E1]">
                                    {{ $message->subject ?: 'No subject' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $message->is_read
                                        ? 'bg-white/60 dark:bg-white/10 text-[#64748B] dark:text-[#94A3B8]'
                                        : 'bg-[#FFED03] text-[#14193E]' }}">
                                        {{ $message->is_read ? 'Read' : 'New' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-[family-name:var(--font-mono)] text-[11px] text-[#64748B] dark:text-[#94A3B8]">
                                    {{ $message->created_at->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-xs text-[#64748B] dark:text-[#94A3B8]">
                                    No messages yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="lg:col-span-4 space-y-5">
            <div class="liquid-glass rounded-[26px] p-6 space-y-4">
                <span class="px-3 py-1 rounded-full bg-[#F0FEA6] dark:bg-[#F0FEA6]/15 text-[#14193E] dark:text-[#F0FEA6] font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider inline-block">
                    Inbox Priority
                </span>
                <h3 class="font-[family-name:var(--font-display)] text-lg font-bold text-[#0F172A] dark:text-[#F8FAFC]">
                    Quick Action
                </h3>
                <p class="text-xs sm:text-sm text-[#334155] dark:text-[#CBD5E1] leading-relaxed">
                    Pesan baru dari landing page otomatis masuk ke inbox admin dan bisa langsung dibalas via email atau WhatsApp.
                </p>
                <a href="{{ route('admin.messages') }}" wire:navigate
                    class="citrus-btn-primary w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-full text-xs font-bold">
                    <span>View All Messages</span>
                    <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                </a>
            </div>

            <div class="citrus-gradient-stage rounded-[26px] p-6 relative overflow-hidden">
                <div class="liquid-glass-dock rounded-2xl p-5 space-y-3 text-white">
                    <h3 class="font-[family-name:var(--font-display)] text-base font-bold text-[#FFED03]">
                        Contact Flow
                    </h3>
                    <ol class="space-y-2 text-xs text-[#E2E8F0]">
                        <li>1. Visitor submits the contact form.</li>
                        <li>2. Message is saved to the inbox table.</li>
                        <li>3. Email notification is sent automatically.</li>
                        <li>4. Optional WhatsApp webhook can be enabled.</li>
                    </ol>
                </div>
            </div>
        </aside>
    </div>
</div>
