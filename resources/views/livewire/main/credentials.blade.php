<section id="credentials" class="scroll-mt-28">
    <div id="certificates"></div>
    <div class="mb-8">
        <p data-gsap-fade wire:ignore class="font-[family-name:var(--font-mono)] text-[11px] font-semibold uppercase tracking-[0.2em] text-[#0278C2] dark:text-[#F0FEA6] mb-2">
            04 · CREDENTIALS
        </p>
        <h2 data-gsap-words wire:ignore class="font-[family-name:var(--font-display)] text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC]">
            Verified Certificates
        </h2>
    </div>

    @if ($certificates->isEmpty())
        <div data-motion-card="enter-only" data-motion-index="0" class="liquid-glass rounded-[24px] p-12 text-center">
            <p class="font-[family-name:var(--font-mono)] text-xs uppercase tracking-widest text-[#64748B] dark:text-[#94A3B8]">
                No certificates found.
            </p>
        </div>
    @else
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
            @foreach ($certificates as $index => $cert)
                @php
                    $badges = ['VERIFIED', 'CONFIRMED', 'CERTIFIED', 'CREDENTIAL'];
                    $badge = $badges[$index % count($badges)];
                    $hasFile = ! empty($cert->file_path);
                @endphp

                <article wire:key="certificate-{{ $cert->id }}"
                    data-motion-card
                    data-motion-index="{{ $loop->index }}"
                    @if ($hasFile)
                        data-cert-card-id="{{ $cert->id }}"
                        data-cert-card-url="{{ Storage::url($cert->file_path) }}"
                    @endif
                    class="liquid-glass rounded-[20px] sm:rounded-[24px] p-3 sm:p-5 flex flex-col justify-between gap-3 sm:gap-4 {{ $hasFile ? 'cursor-pointer' : '' }}">
                    <div>
                        <div class="flex items-center justify-between gap-1.5 sm:gap-2 mb-2 sm:mb-3">
                            <span class="px-2 sm:px-2.5 py-0.5 rounded-full bg-[#F0FEA6] dark:bg-[#F0FEA6]/15 text-[#14193E] dark:text-[#F0FEA6] border border-white/60 dark:border-[#F0FEA6]/30 text-[8px] sm:text-[9px] font-bold uppercase tracking-wider">
                                {{ $badge }}
                            </span>
                            <span class="material-symbols-outlined text-[16px] sm:text-[18px] text-[#0278C2] dark:text-[#F0FEA6]">
                                verified
                            </span>
                        </div>

                        <h3 class="font-[family-name:var(--font-display)] text-[13px] sm:text-[15px] font-bold text-[#0F172A] dark:text-[#F8FAFC] leading-snug line-clamp-2 mb-1.5 sm:mb-2">
                            {{ $cert->name }}
                        </h3>

                        <p class="text-[11px] sm:text-xs font-medium text-[#334155] dark:text-[#CBD5E1] truncate">
                            {{ $cert->organizer_name }}
                        </p>
                        <p class="hidden sm:block font-[family-name:var(--font-mono)] text-[10px] text-[#64748B] dark:text-[#94A3B8] truncate mt-1">
                            ID: {{ $cert->credential_id ?: 'N/A' }}
                        </p>
                    </div>

                    <div class="pt-2.5 sm:pt-3 border-t border-[#0F172A]/10 dark:border-white/10">
                        @if ($hasFile)
                            <button type="button"
                                onclick="openCertificateModal({{ $cert->id }}, @js(Storage::url($cert->file_path)))"
                                class="liquid-glass-pill w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 sm:py-1.5 rounded-full text-[11px] sm:text-xs font-semibold text-[#0F172A] dark:text-[#F8FAFC] hover:-translate-y-0.5 transition-all cursor-pointer">
                                <span class="material-symbols-outlined text-[14px] sm:text-[15px]">description</span>
                                <span>Preview PDF</span>
                            </button>
                        @else
                            <span class="font-[family-name:var(--font-mono)] text-[10px] uppercase tracking-wider text-[#94A3B8] dark:text-[#64748B]">
                                Document N/A
                            </span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Native Certificate Modals (outside card grid to avoid hover/click interference) --}}
        @foreach ($certificates as $cert)
            @if ($cert->file_path)
                <dialog wire:key="certificate-modal-{{ $cert->id }}"
                    id="certificate-modal-{{ $cert->id }}"
                    closedby="any"
                    aria-labelledby="cert-modal-title-{{ $cert->id }}"
                    class="cert-dialog m-auto p-0 rounded-[24px] sm:rounded-[28px] liquid-glass-elevated w-[95vw] sm:w-[min(94vw,900px)] max-h-[90dvh] max-w-none overflow-hidden text-[#0F172A] dark:text-[#F8FAFC]">
                    <div class="flex flex-col gap-3.5 sm:gap-4 p-4 sm:p-6">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.18em] text-[#0278C2] dark:text-[#F0FEA6]">
                                    Certificate Document
                                </p>
                                <h3 id="cert-modal-title-{{ $cert->id }}"
                                    class="font-[family-name:var(--font-display)] text-base sm:text-xl font-extrabold tracking-tight mt-1">
                                    {{ $cert->name }}
                                </h3>
                                <p class="text-[11px] sm:text-xs text-[#334155] dark:text-[#CBD5E1] mt-1">
                                    Issuer: {{ $cert->organizer_name }} · ID: {{ $cert->credential_id ?: 'N/A' }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ Storage::url($cert->file_path) }}" target="_blank" rel="noopener noreferrer"
                                    class="liquid-glass-pill inline-flex items-center gap-1 px-3 py-2 rounded-full text-[11px] font-semibold text-[#0278C2] dark:text-[#F0FEA6]">
                                    <span>Open</span>
                                    <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                </a>
                                <button type="button"
                                    class="liquid-glass-pill w-9 h-9 rounded-full inline-flex items-center justify-center text-[#0F172A] dark:text-[#F8FAFC] shrink-0 cursor-pointer"
                                    onclick="closeCertificateModal({{ $cert->id }})"
                                    aria-label="Close document preview">
                                    <span class="material-symbols-outlined text-[18px]">close</span>
                                </button>
                            </div>
                        </div>

                        <div class="rounded-2xl overflow-hidden border border-white/70 dark:border-white/15 bg-white/80 dark:bg-[#070B18]">
                            <iframe id="certificate-frame-{{ $cert->id }}"
                                class="w-full h-[52dvh] sm:h-[68vh] border-0 block bg-white"
                                title="Certificate document preview for {{ $cert->name }}"
                                loading="lazy"></iframe>
                        </div>
                    </div>
                </dialog>
            @endif
        @endforeach

        <div class="mt-8 flex justify-center">
            {{ $certificates->links('components.pagination') }}
        </div>
    @endif
</section>

<script>
    window.openCertificateModal = (certificateId, certificateUrl) => {
        const dialog = document.getElementById(`certificate-modal-${certificateId}`);
        const frame = document.getElementById(`certificate-frame-${certificateId}`);
        if (!dialog || !frame) return;
        frame.src = certificateUrl;
        if (typeof dialog.showModal === 'function') {
            dialog.showModal();
        }
    };

    window.closeCertificateModal = (certificateId) => {
        const dialog = document.getElementById(`certificate-modal-${certificateId}`);
        const frame = document.getElementById(`certificate-frame-${certificateId}`);
        if (!dialog || !frame) return;
        frame.src = 'about:blank';
        if (typeof dialog.close === 'function') {
            dialog.close();
        }
    };

    if (!window.__certCardDelegatedBound) {
        window.__certCardDelegatedBound = true;
        document.addEventListener('click', (event) => {
            const card = event.target.closest('[data-cert-card-id]');
            if (!card) return;
            if (event.target.closest('a, button, input, textarea, select, dialog')) return;
            if (window.getSelection?.()?.toString().trim()) return;
            window.openCertificateModal?.(card.dataset.certCardId, card.dataset.certCardUrl);
        });
    }
</script>
