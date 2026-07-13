<div class="relative min-h-screen">
    @php($isGuest = !auth()->check())
    <div class="relative z-10">
        <x-guest-banner />
        <main class="max-w-7xl mx-auto px-4 py-5 space-y-6">

            {{-- ===== HERO SECTION ===== --}}
            <section class="flex flex-col md:flex-row gap-5">

                {{-- Info --}}
                <div class="md:w-2/3 bg-surface-container-lowest neo-border neo-shadow p-5 relative overflow-hidden">
                    <div
                        class="absolute top-0 right-0 px-3 py-1 bg-on-background text-primary-container font-black uppercase tracking-widest text-[10px]">
                        Access: Restricted!
                    </div>
                    <h1 class="text-4xl font-black uppercase mb-3 leading-none">
                        CERTIFICATES <br /> MANAGEMENT
                    </h1>
                    <p class="text-sm leading-relaxed max-w-2xl text-on-tertiary-container mb-5">
                        Secure archival system for professional credentials, top-secret clearances,
                        and verified technical expertise certificates.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <div
                            class="px-4 py-2 neo-border bg-on-background text-primary-container font-label-bold text-xs flex items-center gap-2">
                            <span class="material-symbols-outlined text-base"
                                style="font-variation-settings: 'FILL' 1;">verified</span>
                            {{ $valid }} Valid
                        </div>

                        <div
                            class="px-4 py-2 neo-border bg-tertiary text-on-tertiary font-label-bold text-xs flex items-center gap-2">
                            <span class="material-symbols-outlined text-base"
                                style="font-variation-settings: 'FILL' 1;">schedule</span>
                            {{ $expiringSoon }} Expiring Soon
                        </div>

                        <div
                            class="px-4 py-2 neo-border bg-error text-on-error font-label-bold text-xs flex items-center gap-2">
                            <span class="material-symbols-outlined text-base"
                                style="font-variation-settings: 'FILL' 1;">dangerous</span>
                            {{ $expired }} Expired
                        </div>

                        <div class="px-4 py-2 neo-border bg-surface font-label-bold text-xs flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">inventory_2</span>
                            {{ $total }} Total
                        </div>
                    </div>
                </div>

                {{-- ===== DROP ZONE / REVIEW / CONFIRM ===== --}}
                <div class="md:w-1/3 {{ $isGuest ? 'opacity-70 pointer-events-none' : '' }}"
                    @if ($isGuest) aria-disabled="true" @endif>

                    {{-- IDLE: Drop zone --}}
                    @if ($step === 'idle')
                        <div class="bg-primary-container neo-border neo-shadow p-5 h-full flex flex-col gap-4">
                            <div class="flex gap-2">
                                <button type="button" wire:click="setEntryMode('auto')"
                                    class="flex-1 border-4 border-black py-2 font-black uppercase text-xs neo-shadow transition-transform {{ $entryMode === 'auto' ? 'bg-black text-primary-container' : 'bg-white' }}">
                                    Upload & AI Extract
                                </button>
                                <button type="button" wire:click="setEntryMode('manual')"
                                    class="flex-1 border-4 border-black py-2 font-black uppercase text-xs neo-shadow transition-transform {{ $entryMode === 'manual' ? 'bg-black text-primary-container' : 'bg-white' }}">
                                    Manual Entry
                                </button>
                            </div>

                            @if ($entryMode === 'manual')
                                <div class="space-y-3 flex-1">
                                    <div>
                                        <label class="text-[10px] font-black uppercase opacity-50">Upload
                                            Sertifikat</label>
                                        <input type="file" wire:model="file"
                                            class="w-full mt-1 border-4 border-black p-2 font-mono text-xs focus:outline-none bg-white neo-shadow"
                                            accept=".pdf,image/*" />
                                        @error('file')
                                            <p class="text-red-600 text-[10px] mt-1 font-mono">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="text-[10px] font-black uppercase opacity-50">Name Certificate
                                            *</label>
                                        <input type="text" wire:model="name"
                                            class="w-full mt-1 border-4 border-black p-2 font-mono text-xs focus:outline-none bg-white neo-shadow" />
                                        @error('name')
                                            <p class="text-red-600 text-[10px] mt-1 font-mono">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="text-[10px] font-black uppercase opacity-50">Holder Name</label>
                                        <input type="text" wire:model="holder_name"
                                            class="w-full mt-1 border-4 border-black p-2 font-mono text-xs focus:outline-none bg-white neo-shadow" />
                                    </div>

                                    <div>
                                        <label class="text-[10px] font-black uppercase opacity-50">Organizer</label>
                                        <input type="text" wire:model="organizer_name"
                                            class="w-full mt-1 border-4 border-black p-2 font-mono text-xs focus:outline-none bg-white neo-shadow" />
                                    </div>

                                    <div>
                                        <label class="text-[10px] font-black uppercase opacity-50">Credential ID</label>
                                        <input type="text" wire:model="credential_id"
                                            class="w-full mt-1 border-4 border-black p-2 font-mono text-xs focus:outline-none bg-white neo-shadow" />
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="text-[10px] font-black uppercase opacity-50">Issued</label>
                                            <input type="date" wire:model="issued_at"
                                                class="w-full mt-1 border-4 border-black p-2 font-mono text-xs focus:outline-none bg-white neo-shadow" />
                                        </div>
                                        <div>
                                            <label class="text-[10px] font-black uppercase opacity-50">Expired</label>
                                            <input type="date" wire:model="expired_at"
                                                class="w-full mt-1 border-4 border-black p-2 font-mono text-xs focus:outline-none bg-white neo-shadow" />
                                        </div>
                                    </div>

                                    @if ($error)
                                        <div
                                            class="w-full border-2 border-red-600 bg-red-50 p-3 text-red-700 text-[10px] font-mono text-left">
                                            ⚠ {{ $error }}
                                        </div>
                                    @endif
                                </div>

                                <div class="flex gap-2">
                                    <button wire:click="saveManual"
                                        class="flex-1 bg-black text-primary-container px-6 py-2 font-black uppercase text-sm neo-shadow hover:translate-y-1 transition-transform">
                                        Save Manual Entry
                                    </button>
                                    <button wire:click="resetForm"
                                        class="px-4 border-4 border-black bg-white font-black uppercase text-xs neo-shadow hover:translate-y-1 transition-transform">
                                        Cancel
                                    </button>
                                </div>
                            @else
                                <div class="flex flex-col items-center justify-center text-center flex-1 cursor-pointer transition-all duration-300"
                                    id="drop-zone" wire:click="$dispatch('open-picker')">

                                    @if ($loading)
                                        <span
                                            class="material-symbols-outlined text-5xl mb-3 animate-spin">autorenew</span>
                                        <p class="font-black uppercase text-lg">Analyzing...</p>
                                        <p class="text-[10px] font-mono opacity-60 mt-1">AI is reading the certificate
                                        </p>
                                    @elseif ($file)
                                        <span class="material-symbols-outlined text-4xl mb-2">task</span>
                                        <p class="font-black uppercase text-base leading-none">
                                            {{ $file->getClientOriginalName() }}</p>
                                        <p class="text-[10px] font-mono opacity-60 mt-1">
                                            {{ number_format($file->getSize() / 1024, 1) }} KB</p>
                                        <button wire:click.stop="extract"
                                            class="mt-4 bg-black text-primary-container px-6 py-2 font-black uppercase text-sm neo-shadow hover:translate-y-1 transition-transform">
                                            Ekstrak →
                                        </button>
                                        <button wire:click.stop="$set('file', null)"
                                            class="mt-2 text-[10px] font-mono opacity-50 hover:opacity-100 underline">
                                            change file
                                        </button>
                                    @else
                                        <div
                                            class="mb-3 p-4 border-4 border-dashed border-on-background bg-surface-container-lowest rounded-xl flex flex-col items-center group-hover:scale-105 transition-transform">
                                            <span class="material-symbols-outlined text-4xl mb-2">cloud_upload</span>
                                            <p class="text-xl font-black leading-none uppercase">Secure Upload</p>
                                        </div>
                                        <p class="font-label-bold text-xs uppercase tracking-tighter">Drag and drop
                                            PDF
                                        </p>
                                        <p class="text-[10px] mt-3 opacity-70">MAX FILE SIZE: 25MB</p>
                                    @endif

                                    @if ($error)
                                        <div
                                            class="mt-4 w-full border-2 border-red-600 bg-red-50 p-3 text-red-700 text-[10px] font-mono text-left">
                                            ⚠ {{ $error }}</div>
                                    @endif
                                </div>

                                <input type="file" id="file-input" class="hidden" wire:model="file"
                                    accept=".pdf,image/*" />
                            @endif

                            {{-- REVIEW: Edit form --}}
                        @elseif ($step === 'review')
                            <div class="bg-surface-container-lowest neo-border neo-shadow p-5 h-full flex flex-col">
                                <p class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-4">
                                    ✦ Review & Edit Extracted Data
                                </p>

                                <div class="space-y-3 flex-1">
                                    <div>
                                        <label class="text-[10px] font-black uppercase opacity-50">Name Certificate
                                            *</label>
                                        <input type="text" wire:model="name"
                                            class="w-full mt-1 border-4 border-black p-2 font-mono text-xs focus:outline-none bg-white neo-shadow"
                                            required />
                                        @error('name')
                                            <p class="text-red-600 text-[10px] mt-1 font-mono">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="text-[10px] font-black uppercase opacity-50">Holder Name</label>
                                        <input type="text" wire:model="holder_name"
                                            class="w-full mt-1 border-4 border-black p-2 font-mono text-xs focus:outline-none bg-white neo-shadow" />
                                    </div>
                                    <div>
                                        <label class="text-[10px] font-black uppercase opacity-50">Organizer</label>
                                        <input type="text" wire:model="organizer_name"
                                            class="w-full mt-1 border-4 border-black p-2 font-mono text-xs focus:outline-none bg-white neo-shadow" />
                                    </div>
                                    <div>
                                        <label class="text-[10px] font-black uppercase opacity-50">Credential
                                            ID</label>
                                        <input type="text" wire:model="credential_id"
                                            class="w-full mt-1 border-4 border-black p-2 font-mono text-xs focus:outline-none bg-white neo-shadow" />
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="text-[10px] font-black uppercase opacity-50">Issued</label>
                                            <input type="date" wire:model="issued_at"
                                                class="w-full mt-1 border-4 border-black p-2 font-mono text-xs focus:outline-none bg-white neo-shadow" />
                                        </div>
                                        <div>
                                            <label class="text-[10px] font-black uppercase opacity-50">Expired</label>
                                            <input type="date" wire:model="expired_at"
                                                class="w-full mt-1 border-4 border-black p-2 font-mono text-xs focus:outline-none bg-white neo-shadow" />
                                        </div>
                                    </div>
                                </div>

                                <div class="flex gap-2 mt-4">
                                    <button wire:click="confirm"
                                        class="flex-1 bg-primary-container border-4 border-black py-2 font-black uppercase text-xs neo-shadow hover:translate-y-1 transition-transform">
                                        Confirm →
                                    </button>
                                    <button wire:click="resetForm"
                                        class="px-3 border-4 border-black py-2 font-black uppercase text-xs neo-shadow hover:translate-y-1 transition-transform">
                                        ✕
                                    </button>
                                </div>
                            </div>

                            {{-- CONFIRM --}}
                        @elseif ($step === 'confirm')
                            <div class="bg-surface-container-lowest neo-border neo-shadow p-5 h-full flex flex-col">
                                <p class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-4">
                                    ✦ Confirm — Ready to save?
                                </p>

                                <div class="border-4 border-black divide-y-4 divide-black flex-1 text-xs font-mono">
                                    @foreach ([
        'Name' => $name,
        'Holder' => $holder_name,
        'Organizer' => $organizer_name,
        'Credential' => $credential_id,
        'Issued' => $issued_at,
        'Expired' => $expired_at,
    ] as $label => $value)
                                        <div class="flex gap-2 p-2">
                                            <span
                                                class="opacity-50 w-20 shrink-0 font-black uppercase text-[9px] pt-0.5">{{ $label }}</span>
                                            <span>{{ $value ?: '—' }}</span>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="flex gap-2 mt-4">
                                    <button wire:click="save"
                                        class="flex-1 bg-black text-primary-container border-4 border-black py-2 font-black uppercase text-xs neo-shadow hover:translate-y-1 transition-transform">
                                        ✓ Save
                                    </button>
                                    <button wire:click="$set('step', 'review')"
                                        class="px-3 border-4 border-black py-2 font-black uppercase text-xs neo-shadow hover:translate-y-1 transition-transform">
                                        ← Back
                                    </button>
                                </div>
                            </div>
                    @endif
                </div>
            </section>

            {{-- ===== CERTIFICATE GRID ===== --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach ($certificates as $cert)
                    <div
                        class="group bg-surface-container-lowest neo-border shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:-translate-y-1 transition-all duration-200 p-3 flex flex-col gap-2">

                        {{-- Header --}}
                        <div class="flex justify-between items-start gap-2">
                            {{-- Status badge --}}
                            @if ($cert->isExpired())
                                <span
                                    class="text-[9px] font-black uppercase bg-red-500 text-white px-2 py-0.5 neo-border border-2 shrink-0">Expired</span>
                            @elseif ($cert->isExpiringSoon())
                                <span
                                    class="text-[9px] font-black uppercase bg-yellow-400 text-black px-2 py-0.5 neo-border border-2 shrink-0">Soon</span>
                            @else
                                <span
                                    class="text-[9px] font-black uppercase bg-primary-container text-black px-2 py-0.5 neo-border border-2 shrink-0">Valid</span>
                            @endif

                            <div class="flex items-center gap-1">
                                @auth
                                    <button type="button" wire:click="togglePin({{ $cert->id }})"
                                        class="material-symbols-outlined text-sm transition-all shrink-0 {{ $cert->is_pinned ? 'text-primary-container' : 'text-on-tertiary-container opacity-60 group-hover:opacity-100' }}"
                                        title="{{ $cert->is_pinned ? 'Unpin' : 'Pin' }}">
                                        {{ $cert->is_pinned ? 'push_pin' : 'push_pin' }}
                                    </button>

                                    {{-- Delete --}}
                                    <button type="button"
                                        onclick="return portfolioConfirmLivewireAction(event, { title: 'Delete Certificate', text: 'Hapus sertifikat ini dari arsip?', confirmText: 'Yes, delete it' }, 'deleteCertificate', {{ $cert->id }})"
                                        class="material-symbols-outlined text-sm text-on-tertiary-container opacity-0 group-hover:opacity-100 hover:text-red-600 transition-all shrink-0">
                                        delete
                                    </button>
                                @endauth
                            </div>
                        </div>

                        {{-- Nama --}}
                        <h3 class="text-sm font-black uppercase leading-tight line-clamp-2 flex-1">
                            {{ $cert->name }}
                        </h3>

                        @if ($cert->is_pinned)
                            <div
                                class="inline-flex w-fit items-center gap-1 bg-primary-container text-black px-2 py-0.5 neo-border border-2 text-[9px] font-black uppercase">
                                <span class="material-symbols-outlined text-xs">push_pin</span>
                                Pinned
                            </div>
                        @endif

                        {{-- Meta --}}
                        <div class="space-y-0.5">
                            @if ($cert->organizer_name)
                                <div class="flex items-center gap-1.5 text-on-tertiary-container">
                                    <span class="material-symbols-outlined text-xs">business</span>
                                    <p class="font-label-bold text-[10px] uppercase truncate">
                                        {{ $cert->organizer_name }}
                                    </p>
                                </div>
                            @endif
                            @if ($cert->holder_name)
                                <div class="flex items-center gap-1.5 text-on-tertiary-container">
                                    <span class="material-symbols-outlined text-xs">person</span>
                                    <p class="font-label-bold text-[10px] uppercase truncate">{{ $cert->holder_name }}
                                    </p>
                                </div>
                            @endif
                            @if ($cert->issued_at)
                                <div class="flex items-center gap-1.5 text-on-tertiary-container">
                                    <span class="material-symbols-outlined text-xs">calendar_today</span>
                                    <p class="font-label-bold text-[10px] uppercase">
                                        {{ $cert->issued_at->format('M Y') }}</p>
                                </div>
                            @endif
                            @if ($cert->credential_id)
                                <div class="flex items-center gap-1.5 text-on-tertiary-container">
                                    <span class="material-symbols-outlined text-xs">tag</span>
                                    <p class="font-label-bold text-[10px] uppercase truncate">
                                        {{ $cert->credential_id }}</p>
                                </div>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="pt-1 border-t-2 border-black">
                            @if ($cert->file_path)
                                <div class="flex gap-1.5">
                                    <a href="{{ Storage::url($cert->file_path) }}" target="_blank"
                                        class="flex-1 neo-border bg-primary-container py-1.5 text-[10px] font-black text-center hover:bg-black hover:text-primary-container transition-colors">
                                        VIEW
                                    </a>
                                    <a href="{{ Storage::url($cert->file_path) }}" download
                                        class="neo-border bg-surface p-1.5 hover:bg-secondary-fixed transition-colors">
                                        <span class="material-symbols-outlined text-sm">download</span>
                                    </a>
                                </div>
                            @else
                                <div class="text-[10px] font-bold text-center opacity-40 py-1">NO FILE</div>
                            @endif
                        </div>

                    </div>
                @endforeach
            </div>

            <!-- Pagination Links -->
            <div class="mt-6 flex justify-center w-full">
                {{ $certificates->links('components.pagination') }}
            </div>

            {{-- ===== BOTTOM ===== --}}
            <section class="relative">
                <div
                    class="bg-surface-container-lowest neo-border shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] p-5 md:w-2/3 border-l-[10px] border-l-primary-container">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="material-symbols-outlined text-3xl">verified_user</span>
                        <h4 class="text-xl font-black uppercase">Integrity Verification</h4>
                    </div>
                    <p class="text-sm leading-relaxed text-on-tertiary-container mb-3">
                        All documents in the Chronicle Archive are cross-referenced
                        with cryptographic hashing.
                    </p>
                    <div class="flex gap-2">
                        <span
                            class="bg-secondary-container px-2 py-1 text-[9px] font-black neo-border border-2">SHA-256</span>
                        <span
                            class="bg-secondary-container px-2 py-1 text-[9px] font-black neo-border border-2">AES-2048</span>
                    </div>
                </div>
            </section>

        </main>
    </div>

    @script
        <script>
            // Search bar focus
            const searchInput = document.querySelector('input[type="text"]');
            if (searchInput) {
                searchInput.addEventListener('focus', () => searchInput.parentElement.classList.add('neo-shadow-sm'));
                searchInput.addEventListener('blur', () => searchInput.parentElement.classList.remove('neo-shadow-sm'));
            }

            // Drop zone drag & drop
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
