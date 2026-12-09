<div class="p-4 sm:p-6 space-y-6 max-w-7xl mx-auto">
    {{-- Top Section: Summary + Upload/AI Extract Card --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        {{-- Left Summary Card --}}
        <div class="lg:col-span-7 liquid-glass-elevated rounded-[28px] p-6 sm:p-8 flex flex-col justify-between gap-6">
            <div>
                <p class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.18em] text-[#0278C2] dark:text-[#F0FEA6] mb-2">
                    CREDENTIALS VAULT
                </p>
                <h2 class="font-[family-name:var(--font-display)] text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC] mb-2">
                    Certificates Management
                </h2>
                <p class="text-xs sm:text-sm text-[#475569] dark:text-[#94A3B8] leading-relaxed max-w-xl">
                    Upload PDF certificates for AI metadata extraction via Groq, review parsed details, or add credentials manually.
                </p>
            </div>

            <div class="flex flex-wrap gap-2.5">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#F0FEA6] text-[#14193E] text-xs font-bold">
                    <span class="material-symbols-outlined text-[16px]">verified</span>
                    {{ $valid }} Valid
                </span>
                <span class="liquid-glass-pill inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-semibold text-amber-600 dark:text-amber-300">
                    <span class="material-symbols-outlined text-[16px]">schedule</span>
                    {{ $expiringSoon }} Expiring Soon
                </span>
                <span class="liquid-glass-pill inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-semibold text-red-600 dark:text-red-400">
                    <span class="material-symbols-outlined text-[16px]">dangerous</span>
                    {{ $expired }} Expired
                </span>
                <span class="liquid-glass-pill inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-semibold text-[#0F172A] dark:text-[#F8FAFC]">
                    <span class="material-symbols-outlined text-[16px]">inventory_2</span>
                    {{ $total }} Total
                </span>
            </div>
        </div>

        {{-- Right: Upload / Review / Confirm Card --}}
        <div class="lg:col-span-5">
            @if ($step === 'idle')
                <div class="liquid-glass-elevated rounded-[28px] p-5 sm:p-6 h-full flex flex-col gap-4">
                    <div class="liquid-glass-pill p-1 rounded-full flex gap-1">
                        <button type="button" wire:click="setEntryMode('auto')"
                            class="flex-1 py-2 rounded-full text-xs font-bold transition-all cursor-pointer {{ $entryMode === 'auto'
                                ? 'bg-[#FFED03] text-[#14193E] shadow-sm'
                                : 'text-[#475569] dark:text-[#CBD5E1]' }}">
                            Upload &amp; AI Extract
                        </button>
                        <button type="button" wire:click="setEntryMode('manual')"
                            class="flex-1 py-2 rounded-full text-xs font-bold transition-all cursor-pointer {{ $entryMode === 'manual'
                                ? 'bg-[#FFED03] text-[#14193E] shadow-sm'
                                : 'text-[#475569] dark:text-[#CBD5E1]' }}">
                            Manual Entry
                        </button>
                    </div>

                    @if ($entryMode === 'manual')
                        <div class="space-y-3 flex-1">
                            <div>
                                <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1">
                                    Upload Certificate
                                </label>
                                <input type="file" wire:model="file" accept=".pdf,image/*" class="citrus-input text-xs" />
                                @error('file') <p class="text-red-500 text-[11px] font-semibold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1">
                                    Certificate Name *
                                </label>
                                <input type="text" wire:model="name" class="citrus-input text-xs" />
                                @error('name') <p class="text-red-500 text-[11px] font-semibold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1">
                                        Holder Name
                                    </label>
                                    <input type="text" wire:model="holder_name" class="citrus-input text-xs" />
                                </div>
                                <div>
                                    <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1">
                                        Organizer
                                    </label>
                                    <input type="text" wire:model="organizer_name" class="citrus-input text-xs" />
                                </div>
                            </div>

                            <div>
                                <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1">
                                    Credential ID
                                </label>
                                <input type="text" wire:model="credential_id" class="citrus-input text-xs" />
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1">
                                        Issued
                                    </label>
                                    <input type="date" wire:model="issued_at" class="citrus-input text-xs" />
                                </div>
                                <div>
                                    <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#475569] dark:text-[#94A3B8] mb-1">
                                        Expired
                                    </label>
                                    <input type="date" wire:model="expired_at" class="citrus-input text-xs" />
                                </div>
                            </div>

                            @if ($error)
                                <div class="rounded-2xl bg-red-500/10 border border-red-500/30 p-3 text-red-600 dark:text-red-400 text-xs font-medium">
                                    ⚠ {{ $error }}
                                </div>
                            @endif
                        </div>

                        <div class="flex gap-2">
                            <button type="button" wire:click="saveManual"
                                class="citrus-btn-primary flex-1 py-2.5 rounded-full text-xs font-bold cursor-pointer">
                                Save Manual Entry
                            </button>
                            <button type="button" wire:click="resetForm"
                                class="liquid-glass-pill px-4 py-2.5 rounded-full text-xs font-semibold cursor-pointer">
                                Cancel
                            </button>
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center text-center flex-1 rounded-2xl border-2 border-dashed border-[#0278C2]/40 dark:border-white/25 p-6 cursor-pointer hover:bg-white/40 dark:hover:bg-white/5 transition-all"
                            id="drop-zone" wire:click="$dispatch('open-picker')">
                            @if ($loading)
                                <span class="material-symbols-outlined text-4xl mb-2 animate-spin text-[#0278C2] dark:text-[#FFED03]">autorenew</span>
                                <p class="font-[family-name:var(--font-display)] text-base font-bold">Analyzing...</p>
                                <p class="text-xs text-[#64748B] dark:text-[#94A3B8] mt-1">AI is reading the certificate</p>
                            @elseif ($file)
                                <span class="material-symbols-outlined text-4xl mb-2 text-[#0278C2] dark:text-[#F0FEA6]">task</span>
                                <p class="font-semibold text-sm break-all">{{ $file->getClientOriginalName() }}</p>
                                <p class="font-[family-name:var(--font-mono)] text-[11px] text-[#64748B] dark:text-[#94A3B8] mt-1">
                                    {{ number_format($file->getSize() / 1024, 1) }} KB
                                </p>
                                <button type="button" wire:click.stop="extract"
                                    class="citrus-btn-primary mt-4 px-6 py-2 rounded-full text-xs font-bold cursor-pointer">
                                    Ekstrak →
                                </button>
                                <button type="button" wire:click.stop="$set('file', null)"
                                    class="mt-2 text-xs text-[#64748B] hover:underline cursor-pointer">
                                    Change file
                                </button>
                            @else
                                <span class="material-symbols-outlined text-4xl mb-2 text-[#0278C2] dark:text-[#F0FEA6]">cloud_upload</span>
                                <p class="font-[family-name:var(--font-display)] text-base font-bold">Secure Upload</p>
                                <p class="text-xs text-[#475569] dark:text-[#94A3B8] mt-1">Drag and drop PDF or click to browse</p>
                                <p class="font-[family-name:var(--font-mono)] text-[10px] text-[#64748B] dark:text-[#94A3B8] mt-3">
                                    MAX FILE SIZE: 25MB
                                </p>
                            @endif

                            @if ($error)
                                <div class="mt-4 w-full rounded-2xl bg-red-500/10 border border-red-500/30 p-3 text-red-600 dark:text-red-400 text-xs text-left">
                                    ⚠ {{ $error }}
                                </div>
                            @endif
                        </div>

                        <input type="file" id="file-input" class="hidden" wire:model="file" accept=".pdf,image/*" />
                    @endif
                </div>
            @elseif ($step === 'review')
                <div class="liquid-glass-elevated rounded-[28px] p-5 sm:p-6 h-full flex flex-col">
                    <p class="font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-[0.16em] text-[#0278C2] dark:text-[#F0FEA6] mb-4">
                        ✦ Review &amp; Edit Extracted Data
                    </p>

                    <div class="space-y-3 flex-1">
                        <div>
                            <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase text-[#475569] dark:text-[#94A3B8] mb-1">
                                Certificate Name *
                            </label>
                            <input type="text" wire:model="name" class="citrus-input text-xs" required />
                            @error('name') <p class="text-red-500 text-[11px] font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase text-[#475569] dark:text-[#94A3B8] mb-1">
                                Holder Name
                            </label>
                            <input type="text" wire:model="holder_name" class="citrus-input text-xs" />
                        </div>
                        <div>
                            <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase text-[#475569] dark:text-[#94A3B8] mb-1">
                                Organizer
                            </label>
                            <input type="text" wire:model="organizer_name" class="citrus-input text-xs" />
                        </div>
                        <div>
                            <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase text-[#475569] dark:text-[#94A3B8] mb-1">
                                Credential ID
                            </label>
                            <input type="text" wire:model="credential_id" class="citrus-input text-xs" />
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase text-[#475569] dark:text-[#94A3B8] mb-1">
                                    Issued
                                </label>
                                <input type="date" wire:model="issued_at" class="citrus-input text-xs" />
                            </div>
                            <div>
                                <label class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase text-[#475569] dark:text-[#94A3B8] mb-1">
                                    Expired
                                </label>
                                <input type="date" wire:model="expired_at" class="citrus-input text-xs" />
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-2 mt-4">
                        <button type="button" wire:click="confirm"
                            class="citrus-btn-primary flex-1 py-2.5 rounded-full text-xs font-bold cursor-pointer">
                            Confirm →
                        </button>
                        <button type="button" wire:click="resetForm"
                            class="liquid-glass-pill px-4 py-2.5 rounded-full text-xs font-semibold cursor-pointer">
                            ✕
                        </button>
                    </div>
                </div>
            @elseif ($step === 'confirm')
                <div class="liquid-glass-elevated rounded-[28px] p-5 sm:p-6 h-full flex flex-col">
                    <p class="font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-[0.16em] text-[#0278C2] dark:text-[#F0FEA6] mb-4">
                        ✦ Confirm — Ready to Save?
                    </p>

                    <div class="rounded-2xl border border-white/70 dark:border-white/15 divide-y divide-[#0F172A]/10 dark:divide-white/10 flex-1 text-xs">
                        @foreach ([
                            'Name' => $name,
                            'Holder' => $holder_name,
                            'Organizer' => $organizer_name,
                            'Credential' => $credential_id,
                            'Issued' => $issued_at,
                            'Expired' => $expired_at,
                        ] as $label => $value)
                            <div class="flex gap-3 p-2.5">
                                <span class="w-20 shrink-0 font-[family-name:var(--font-mono)] uppercase text-[10px] text-[#64748B] dark:text-[#94A3B8]">
                                    {{ $label }}
                                </span>
                                <span class="font-medium text-[#0F172A] dark:text-[#F8FAFC]">{{ $value ?: '—' }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex gap-2 mt-4">
                        <button type="button" wire:click="save"
                            class="citrus-btn-primary flex-1 py-2.5 rounded-full text-xs font-bold cursor-pointer">
                            ✓ Save Certificate
                        </button>
                        <button type="button" wire:click="$set('step', 'review')"
                            class="liquid-glass-pill px-4 py-2.5 rounded-full text-xs font-semibold cursor-pointer">
                            ← Back
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Certificate Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @foreach ($certificates as $cert)
            <article class="liquid-glass rounded-[24px] p-4 flex flex-col justify-between gap-3 group transition-all duration-300 hover:-translate-y-1">
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        @if ($cert->isExpired())
                            <span class="px-2.5 py-0.5 rounded-full bg-red-500 text-white text-[10px] font-bold uppercase">Expired</span>
                        @elseif ($cert->isExpiringSoon())
                            <span class="px-2.5 py-0.5 rounded-full bg-[#FFED03] text-[#14193E] text-[10px] font-bold uppercase">Soon</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full bg-[#F0FEA6] text-[#14193E] text-[10px] font-bold uppercase">Valid</span>
                        @endif

                        <div class="flex items-center gap-1">
                            <button type="button" wire:click="togglePin({{ $cert->id }})"
                                class="w-8 h-8 rounded-full inline-flex items-center justify-center transition-all cursor-pointer {{ $cert->is_pinned
                                    ? 'bg-[#FFED03] text-[#14193E]'
                                    : 'text-[#64748B] dark:text-[#94A3B8] hover:bg-white/60 dark:hover:bg-white/10' }}"
                                title="{{ $cert->is_pinned ? 'Unpin' : 'Pin' }}">
                                <span class="material-symbols-outlined text-[16px]">push_pin</span>
                            </button>

                            <button type="button"
                                onclick="return portfolioConfirmLivewireAction(event, { title: 'Delete Certificate', text: 'Hapus sertifikat ini dari arsip?', confirmText: 'Yes, delete it' }, 'deleteCertificate', {{ $cert->id }})"
                                class="w-8 h-8 rounded-full inline-flex items-center justify-center text-[#64748B] hover:text-red-600 dark:hover:text-red-400 transition-all cursor-pointer"
                                title="Delete certificate">
                                <span class="material-symbols-outlined text-[16px]">delete</span>
                            </button>
                        </div>
                    </div>

                    <h3 class="font-[family-name:var(--font-display)] text-sm font-bold text-[#0F172A] dark:text-[#F8FAFC] leading-snug line-clamp-2">
                        {{ $cert->name }}
                    </h3>

                    <div class="space-y-1 text-[11px] text-[#475569] dark:text-[#CBD5E1]">
                        @if ($cert->organizer_name)
                            <p class="flex items-center gap-1.5 truncate">
                                <span class="material-symbols-outlined text-[14px] text-[#0278C2] dark:text-[#F0FEA6]">business</span>
                                <span class="truncate">{{ $cert->organizer_name }}</span>
                            </p>
                        @endif
                        @if ($cert->holder_name)
                            <p class="flex items-center gap-1.5 truncate">
                                <span class="material-symbols-outlined text-[14px] text-[#0278C2] dark:text-[#F0FEA6]">person</span>
                                <span class="truncate">{{ $cert->holder_name }}</span>
                            </p>
                        @endif
                        @if ($cert->issued_at)
                            <p class="flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[14px] text-[#0278C2] dark:text-[#F0FEA6]">calendar_today</span>
                                <span>{{ $cert->issued_at->format('M Y') }}</span>
                            </p>
                        @endif
                        @if ($cert->credential_id)
                            <p class="flex items-center gap-1.5 font-[family-name:var(--font-mono)] text-[10px] truncate">
                                <span class="material-symbols-outlined text-[14px] text-[#0278C2] dark:text-[#F0FEA6]">tag</span>
                                <span class="truncate">{{ $cert->credential_id }}</span>
                            </p>
                        @endif
                    </div>
                </div>

                <div class="pt-3 border-t border-[#0F172A]/10 dark:border-white/10">
                    @if ($cert->file_path)
                        <div class="flex items-center gap-2">
                            <a href="{{ Storage::url($cert->file_path) }}" target="_blank" rel="noreferrer"
                                class="liquid-glass-pill flex-1 py-1.5 rounded-full text-center text-xs font-semibold text-[#0F172A] dark:text-[#F8FAFC] hover:-translate-y-0.5 transition-all">
                                View
                            </a>
                            <a href="{{ Storage::url($cert->file_path) }}" download
                                class="liquid-glass-pill w-8 h-8 rounded-full inline-flex items-center justify-center text-[#0278C2] dark:text-[#F0FEA6]">
                                <span class="material-symbols-outlined text-[16px]">download</span>
                            </a>
                        </div>
                    @else
                        <p class="text-[10px] font-[family-name:var(--font-mono)] text-center uppercase text-[#94A3B8] py-1">
                            No File
                        </p>
                    @endif
                </div>
            </article>
        @endforeach
    </div>

    <div class="flex justify-center">
        {{ $certificates->links('components.pagination') }}
    </div>

    @script
        <script>
            $wire.on('open-picker', () => {
                document.getElementById('file-input')?.click();
            });

            const dropZone = document.getElementById('drop-zone');
            if (dropZone) {
                ['dragenter', 'dragover'].forEach(ev => {
                    dropZone.addEventListener(ev, e => {
                        e.preventDefault();
                        dropZone.classList.add('opacity-75');
                    });
                });

                ['dragleave', 'drop'].forEach(ev => {
                    dropZone.addEventListener(ev, e => {
                        e.preventDefault();
                        dropZone.classList.remove('opacity-75');
                    });
                });

                dropZone.addEventListener('drop', e => {
                    const file = e.dataTransfer.files[0];
                    if (!file) return;
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    const input = document.getElementById('file-input');
                    if (input) {
                        input.files = dt.files;
                        input.dispatchEvent(new Event('change'));
                    }
                });
            }
        </script>
    @endscript
</div>
