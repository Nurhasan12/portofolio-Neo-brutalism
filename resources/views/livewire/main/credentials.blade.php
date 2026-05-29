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
                        <div class="text-right">
                            <p class="cert-cred-label font-black uppercase tracking-widest text-zinc-400">CREDENTIAL ID
                            </p>
                            <p class="cert-cred-val font-mono font-black {{ $isDark ? 'text-white' : 'text-black' }}">
                                {{ $cert->credential_id }}
                            </p>
                        </div>
                    </div>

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
