<section class="reveal mb-5" id="certificates">

    {{-- HEADER: responsif mobile --}}
    <div class="flex items-center gap-3 mb-10" data-reveal style="--reveal-delay: 0ms;">
        <h2 class="cert-section-title font-headline-lg text-black uppercase italic font-black whitespace-nowrap">
            TOP SECRET <span class="bg-primary-container px-2 md:px-4">DOSSIER</span>
        </h2>
        <div class="h-3 md:h-4 bg-black flex-grow"></div>
    </div>

    <div class="cert-grid mt-10 px-2" data-reveal style="--reveal-delay: 100ms;">
        @forelse ($certificates as $index => $cert)
            @php
                // Desktop rotations
                $rotations = [
                    '-3deg',
                    '4deg',
                    '-1.5deg',
                    '2.5deg',
                    '-4deg',
                    '1deg',
                    '5deg',
                    '-2deg',
                    '3.5deg',
                    '-0.5deg',
                ];

                // Mobile rotations
                $rotMobile = [
                    '-2deg',
                    '2.5deg',
                    '-1deg',
                    '3deg',
                    '-2.5deg',
                    '1.5deg',
                    '3.5deg',
                    '-1.5deg',
                    '2deg',
                    '-0.5deg',
                ];

                $bgStyles = [
                    ['card' => 'bg-white border-black', 'dark' => false],
                    ['card' => 'bg-zinc-50 border-black', 'dark' => false],
                    ['card' => 'bg-black border-white', 'dark' => true],
                    ['card' => 'bg-zinc-100 border-black', 'dark' => false],
                    ['card' => 'bg-white border-black', 'dark' => false],
                ];
                $shadows = [
                    '6px 6px 0px 0px rgba(0,0,0,1)',
                    '6px 6px 0px 0px rgba(204,255,0,1)',
                    '5px 5px 0px 0px rgba(0,0,0,1)',
                    '7px 7px 0px 0px rgba(204,255,0,1)',
                ];
                $badges = ['VERIFIED', 'SECRET', 'CLASSIFIED', 'TOP PRIORITY', 'CONFIRMED', 'SEALED'];
                $icons = [
                    'verified',
                    'cloud_done',
                    'code_blocks',
                    'security',
                    'layers',
                    'view_in_ar',
                    'workspace_premium',
                    'military_tech',
                ];

                // Desktop offset acak
                $offsetsY = ['0px', '-12px', '8px', '-18px', '5px', '-8px', '14px', '-5px', '10px', '-14px'];
                $offsetsX = ['0px', '-6px', '4px', '-10px', '6px', '-4px', '8px', '-8px', '3px', '-3px'];

                // Mobile offset — vertikal saja biar tetap 3 kolom tapi acak
                $mobileOffY = ['0px', '-8px', '6px', '-10px', '4px', '-6px', '8px', '-4px', '5px', '-8px'];

                $rot = $rotations[$index % count($rotations)];
                $rotMob = $rotMobile[$index % count($rotMobile)];
                $style = $bgStyles[$index % count($bgStyles)];
                $shadow = $shadows[$index % count($shadows)];
                $badge = $badges[$index % count($badges)];
                $icon = $icons[$index % count($icons)];
                $offsetY = $offsetsY[$index % count($offsetsY)];
                $offsetX = $offsetsX[$index % count($offsetsX)];
                $mobOffY = $mobileOffY[$index % count($mobileOffY)];
                $isDark = $style['dark'];
                $cardBg = $style['card'];
                $delay = round($index * 0.07, 2);
                $zBase = [15, 25, 12, 30, 18, 22, 10, 28][$index % 8];
            @endphp

            <div class="cert-slot" data-reveal
                style="
                    --rot: {{ $rot }};
                    --rot-mob: {{ $rotMob }};
                    --shadow: {{ $shadow }};
                    --mob-off-y: {{ $mobOffY }};
                    animation-delay: {{ $delay }}s;
                    z-index: {{ $zBase }};
                    margin-top: {{ $offsetY }};
                    margin-left: {{ $offsetX }};
                 ">

                <div
                    class="cert-card border-4 {{ $cardBg }} {{ $isDark ? 'text-white' : 'text-black' }} relative overflow-hidden">

                    {{-- Badge --}}
                    <div
                        class="cert-badge absolute top-0 right-0 bg-primary-container text-black font-black border-b-2 border-l-2 border-black uppercase tracking-widest">
                        {{ $badge }}
                    </div>

                    {{-- Nama --}}
                    <h3
                        class="cert-title font-headline-xl uppercase leading-tight {{ $isDark ? 'text-white' : 'text-black' }}">
                        {{ $cert->name }}
                    </h3>

                    {{-- Organizer --}}
                    <p
                        class="cert-org font-mono uppercase tracking-wider {{ $isDark ? 'text-primary-container' : 'text-zinc-500' }}">
                        {{ $cert->organizer_name }}
                    </p>

                    {{-- Holder --}}
                    <p class="cert-holder font-mono uppercase text-zinc-400">
                        Holder: {{ $cert->holder_name }}
                    </p>

                    {{-- Divider --}}
                    <div class="cert-divider {{ $isDark ? 'bg-primary-container' : 'bg-black' }}"></div>

                    {{-- Footer --}}
                    <div class="cert-footer">
                        <span
                            class="material-symbols-outlined cert-icon {{ $isDark ? 'text-primary-container' : 'text-primary-container bg-black rounded-full' }}">
                            {{ $icon }}
                        </span>
                        <div class="text-right flex flex-col items-end gap-1">
                            <div>
                                <p class="cert-cred-label font-black uppercase tracking-widest text-zinc-400">CREDENTIAL
                                    ID
                                </p>
                                <p
                                    class="cert-cred-val font-mono font-black {{ $isDark ? 'text-white' : 'text-black' }}">
                                    {{ $cert->credential_id }}
                                </p>
                            </div>

                            @if ($cert->file_path)
                                <button type="button"
                                    onclick="openCertificateModal({{ $cert->id }}, @js($cert->name), @js(Storage::url($cert->file_path)))"
                                    class="cert-view-btn inline-flex items-center gap-1 border-2 border-black bg-primary-container px-2 py-1 font-black uppercase tracking-widest text-black transition-transform hover:-translate-y-0.5 hover:bg-black hover:text-primary-container">
                                    <span class="material-symbols-outlined text-[10px]">description</span>
                                    View Doc
                                </button>
                            @else
                                <span class="font-black uppercase tracking-widest text-[5px] text-zinc-400">No
                                    doc</span>
                            @endif
                        </div>
                    </div>

                    @if ($cert->file_path)
                        <dialog id="certificate-modal-{{ $cert->id }}"
                            class="cert-dialog p-0 border-4 border-black bg-surface-container-lowest w-[min(92vw,900px)] max-w-none backdrop:bg-black/70">
                            <div class="cert-dialog-shell">
                                <div class="cert-dialog-header">
                                    <div>
                                        <p class="font-black uppercase tracking-[0.25em] text-[10px] text-zinc-500">
                                            Certificate Document</p>
                                        <h4 class="cert-dialog-title font-headline-xl uppercase">{{ $cert->name }}
                                        </h4>
                                    </div>
                                    <button type="button" class="cert-dialog-close"
                                        onclick="closeCertificateModal({{ $cert->id }})"
                                        aria-label="Close document preview">
                                        <span class="material-symbols-outlined">close</span>
                                    </button>
                                </div>

                                <div class="cert-dialog-frame-wrap">
                                    <iframe id="certificate-frame-{{ $cert->id }}" class="cert-dialog-frame"
                                        title="Certificate document preview" loading="lazy"></iframe>
                                </div>
                            </div>
                        </dialog>
                    @endif

                    <div class="absolute bottom-0 left-0 halftone opacity-10 pointer-events-none"
                        style="width:28px;height:28px;"></div>
                </div>
            </div>

        @empty
            <div class="text-center py-24 w-full">
                <p class="font-mono text-zinc-400 text-sm uppercase tracking-widest">— No certificates found —</p>
            </div>
        @endforelse
    </div>

    {{-- CTA: View All Certificates --}}
    <div class="mt-10 flex justify-center" data-reveal style="--reveal-delay: 160ms;">
        <a
            href="{{ route('admin.certificates') }}"
            class="group inline-flex items-center gap-3 bg-black text-primary-container px-6 py-3.5 border-4 border-black font-black uppercase text-sm tracking-widest shadow-[6px_6px_0px_0px_rgba(204,255,0,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all"
        >
            <span class="material-symbols-outlined text-base">workspace_premium</span>
            VIEW ALL CERTIFICATES
            <span class="material-symbols-outlined text-base group-hover:translate-x-1 transition-transform">arrow_forward</span>
        </a>
    </div>

</section>

<style>
    /* header */
    .cert-section-title {
        font-size: clamp(1.4rem, 5vw, 3.75rem);
        line-height: 1;
    }

    /* grid */
    .cert-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        justify-content: center;
        align-items: flex-start;
        overflow: visible;
        position: relative;
    }

    /* slot */
    .cert-slot {
        width: 155px;
        height: 135px;
        flex-shrink: 0;
        position: relative;
        animation: slotDrop 0.5s ease both;
    }

    .cert-slot:hover {
        z-index: 9999 !important;
        transition: z-index 0s linear 0s;
    }

    .cert-slot:not(:hover) {
        transition: z-index 0s linear 0.42s;
    }

    /* Card */
    .cert-card {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        padding: 10px;
        box-shadow: var(--shadow);
        transform: rotate(var(--rot)) scale(1);
        transform-origin: center center;
        transition:
            transform 0.42s cubic-bezier(0.34, 1.56, 0.64, 1),
            box-shadow 0.42s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .cert-slot:hover .cert-card {
        transform: rotate(0deg) scale(2.15) translateY(-14%);
        box-shadow: 16px 16px 0px 0px rgba(0, 0, 0, 0.15);
    }

    /* typografi  */
    .cert-title {
        font-size: 9px;
        line-height: 1.2;
        margin-bottom: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cert-org {
        font-size: 6px;
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cert-holder {
        font-size: 6px;
        margin-bottom: 7px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cert-divider {
        height: 1.5px;
        width: 100%;
        margin-bottom: 6px;
    }

    .cert-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .cert-icon {
        font-size: 14px;
        padding: 2px;
        line-height: 1;
    }

    .cert-cred-label {
        font-size: 5px;
    }

    .cert-cred-val {
        font-size: 6px;
    }

    .cert-view-btn {
        font-size: 5px;
        line-height: 1;
    }

    .cert-dialog::backdrop {
        background: rgba(0, 0, 0, 0.72);
    }

    .cert-dialog-shell {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding: 14px;
    }

    .cert-dialog-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }

    .cert-dialog-title {
        font-size: clamp(1rem, 2vw, 1.8rem);
        line-height: 1;
        margin-top: 4px;
    }

    .cert-dialog-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border: 2px solid #000;
        background: #ccff00;
        color: #000;
        box-shadow: 3px 3px 0px 0px rgba(0, 0, 0, 1);
        transition: transform 0.18s ease, background-color 0.18s ease;
        flex-shrink: 0;
    }

    .cert-dialog-close:hover {
        transform: translateY(-1px);
        background: #000;
        color: #ccff00;
    }

    .cert-dialog-frame-wrap {
        border: 3px solid #000;
        min-height: min(72vh, 760px);
        background: #f6f3f2;
        overflow: hidden;
    }

    .cert-dialog-frame {
        width: 100%;
        height: min(72vh, 760px);
        border: 0;
        display: block;
        background: #fff;
    }

    .cert-badge {
        font-size: 5px;
        padding: 2px 4px;
    }

    /* Mobile acak 3 kolom */
    @media (max-width: 767px) {
        .cert-grid {
            /* Pakai grid supaya 3 kolom presisi */
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            /* overflow visible supaya hover tetap timbul */
            overflow: visible;
            /* padding kanan kiri supaya tidak mentok */
            padding: 20px 8px 40px;
        }

        .cert-slot {
            width: 100%;
            /* ikut lebar kolom grid */
            height: 110px;
            /* Reset margin offset desktop */
            margin-top: 0 !important;
            margin-left: 0 !important;
            /* Terapkan offset vertikal acak via translateY di card-nya */
        }

        /* Mobile: rotasi pakai --rot-mob, offset Y via translateY */
        .cert-card {
            transform: rotate(var(--rot-mob)) translateY(var(--mob-off-y)) scale(1);
        }

        /* Mobile hover: ke atas, lebih kecil scale-nya biar tidak clip */
        .cert-slot:hover .cert-card {
            transform: rotate(0deg) translateY(0) scale(1.85) translateY(-12%);
            box-shadow: 10px 10px 0px 0px rgba(0, 0, 0, 0.15);
        }

        /* Typography mobile */
        .cert-title {
            font-size: 7px;
        }

        .cert-org,
        .cert-holder {
            font-size: 5.5px;
        }

        .cert-cred-label {
            font-size: 4.5px;
        }

        .cert-cred-val {
            font-size: 5.5px;
        }

        .cert-view-btn {
            font-size: 4.5px;
            padding: 3px 6px;
        }

        .cert-dialog-shell {
            padding: 10px;
            gap: 10px;
        }

        .cert-dialog-frame-wrap,
        .cert-dialog-frame {
            min-height: 68vh;
            height: 68vh;
        }

        .cert-icon {
            font-size: 11px;
        }

        .cert-badge {
            font-size: 4.5px;
            padding: 1.5px 3px;
        }
    }

    /* ENTRY ANIMATION*/
    @keyframes slotDrop {
        0% {
            opacity: 0;
            transform: translateY(-18px) scale(0.85);
        }

        65% {
            opacity: 1;
        }

        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
</style>

<script>
    window.openCertificateModal = (certificateId, certificateName, certificateUrl) => {
        const dialog = document.getElementById(`certificate-modal-${certificateId}`);
        const frame = document.getElementById(`certificate-frame-${certificateId}`);

        if (!dialog || !frame) return;

        frame.src = certificateUrl;
        frame.title = `${certificateName} document preview`;

        if (typeof dialog.showModal === 'function') {
            dialog.showModal();
        } else {
            dialog.setAttribute('open', 'open');
        }
    };

    window.closeCertificateModal = (certificateId) => {
        const dialog = document.getElementById(`certificate-modal-${certificateId}`);
        const frame = document.getElementById(`certificate-frame-${certificateId}`);

        if (!dialog || !frame) return;

        frame.src = 'about:blank';

        if (typeof dialog.close === 'function') {
            dialog.close();
        } else {
            dialog.removeAttribute('open');
        }
    };

    document.addEventListener('click', (event) => {
        const dialog = event.target.closest('dialog.cert-dialog');

        if (!dialog) return;

        const rect = dialog.getBoundingClientRect();
        const clickedInside =
            rect.top <= event.clientY &&
            event.clientY <= rect.top + rect.height &&
            rect.left <= event.clientX &&
            event.clientX <= rect.left + rect.width;

        if (!clickedInside && typeof dialog.close === 'function') {
            dialog.close();
        }
    });
</script>
