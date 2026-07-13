<!-- 4. CERTIFICATES SECTION -->
<section class="reveal mb-24 md:mb-32 relative active w-full mx-auto px-4 sm:px-8" id="certificates">
    <div class="absolute inset-0 halftone opacity-[0.03] pointer-events-none"></div>

    <!-- Header Section -->
    <div class="border-b-4 border-black mb-10 pb-3 relative z-10 w-full" data-reveal style="--reveal-delay: 0ms;">
        <h2 class="font-headline-lg text-zinc-900 uppercase italic font-black text-2xl sm:text-4xl md:text-5xl tracking-tighter">
            TOP SECRET <span class="text-zinc-400 not-italic font-normal">DOSSIER</span>
        </h2>
        <div class="flex justify-between items-center mt-2 gap-2 text-[9px] sm:text-[10px] font-black uppercase text-zinc-500">
            <span class="tracking-[0.1em] sm:tracking-[0.2em] shrink-0">
                <span class="sm:hidden">DOSSIER ED. • VOL. 88</span>
                <span class="hidden sm:inline">DOSSIER EDITION • VOL. 88 • NO. 303</span>
            </span>
            <span class="tracking-wider shrink-0 text-right text-zinc-400">ARCHIVE: VERIFIED;</span>
        </div>
    </div>

    <!-- Grid Utama: w-full dan grid-cols-4 murni tanpa min-width agar fiks mengunci layar -->
    <div class="grid grid-cols-4 gap-2 md:gap-6 relative z-10 w-full items-stretch" data-reveal style="--reveal-delay: 100ms;">
        @forelse ($certificates as $index => $cert)
            @php
                $badges = ['VERIFIED', 'SECRET', 'CLASSIFIED', 'TOP PRIORITY', 'CONFIRMED', 'SEALED'];
                $icons = ['verified', 'cloud_done', 'code_blocks', 'security', 'layers', 'workspace_premium'];
                
                $badge = $badges[$index % count($badges)];
                $icon = $icons[$index % count($icons)];
                $delay = round($index * 0.05, 2);
            @endphp

            <!-- Card Slot: Padding mikro di mobile (p-2) untuk memaksimalkan ruang sempit -->
            <div class="w-full bg-zinc-50/50 p-2 md:p-5 rounded-xl md:rounded-2xl border border-zinc-100/80 flex flex-col justify-between relative transition-all duration-300 hover:bg-white hover:border-zinc-300 hover:shadow-xl hover:shadow-zinc-200/40 group"
                 style="animation-delay: {{ $delay }}s;">
                
                <!-- Bagian Atas -->
                <div>
                    <!-- Badge Info Mikro: Disembunyikan di mobile agar tidak menumpuk teks -->
                    <div class="flex justify-between items-center mb-1.5 md:mb-3">
                        <span class="text-[7px] md:text-[8px] font-black tracking-widest text-zinc-400 bg-zinc-100 px-1 md:px-1.5 py-0.5 rounded group-hover:bg-zinc-950 group-hover:text-white transition-colors truncate max-w-[45px] md:max-w-none">
                            {{ $badge }}
                        </span>
                        <span class="material-symbols-outlined text-[10px] md:text-xs text-zinc-400 font-normal">
                            {{ $icon }}
                        </span>
                    </div>

                    <!-- Judul Sertifikat: Ukuran text-[8px] di mobile agar pas 4 kolom fiks layar -->
                    <h3 class="text-[8px] md:text-xs font-black uppercase tracking-tight text-zinc-900 line-clamp-3 md:line-clamp-2 mb-1 leading-tight">
                        {{ $cert->name }}
                    </h3>

                    <!-- Info Organizer & Holder: Hanya muncul di desktop/tablet, mobile di-hide -->
                    <p class="hidden md:block text-[9px] font-bold text-zinc-500 uppercase tracking-wide mb-0.5 truncate">
                        {{ $cert->organizer_name }}
                    </p>
                    <p class="hidden md:block text-[8px] font-medium text-zinc-400 uppercase tracking-wide truncate">
                        Holder: {{ $cert->holder_name }}
                    </p>
                </div>

                <!-- Bagian Bawah -->
                <div class="mt-2 md:mt-4 pt-1.5 md:pt-3 border-t border-zinc-200/60 flex flex-col md:flex-row md:items-center justify-between gap-1 md:gap-2">
                    <!-- Credential ID: Hanya muncul di desktop/tablet -->
                    <div class="overflow-hidden hidden md:block">
                        <p class="text-[7px] font-bold uppercase tracking-wider text-zinc-400 mb-0.5">CREDENTIAL ID</p>
                        <p class="text-[8px] font-mono font-black text-zinc-800 truncate max-w-[100px]">
                            {{ $cert->credential_id }}
                        </p>
                    </div>

                    @if ($cert->file_path)
                        <!-- Tombol Aksi: w-full di mobile dengan teks ultra-padat -->
                        <button type="button"
                            onclick="openCertificateModal({{ $cert->id }}, @js($cert->name), @js(Storage::url($cert->file_path)))"
                            class="inline-flex items-center justify-center gap-0.5 bg-white text-zinc-800 border border-zinc-200 px-1 md:px-2.5 py-1 rounded-md md:rounded-lg font-black uppercase text-[7px] md:text-[8px] tracking-wider shadow-sm hover:text-zinc-900 hover:border-zinc-400 hover:shadow transition-all w-full md:w-fit shrink-0">
                            <span class="material-symbols-outlined text-[8px] md:text-[10px] font-normal">description</span>
                            <span>VIEW</span>
                        </button>
                    @else
                        <span class="text-[7px] md:text-[8px] font-bold uppercase tracking-wider text-zinc-300 text-center w-full md:w-fit shrink-0">N/A</span>
                    @endif
                </div>

                <!-- Modal Preview Frame -->
                @if ($cert->file_path)
                    <dialog id="certificate-modal-{{ $cert->id }}"
                        class="cert-dialog p-0 rounded-2xl border border-zinc-100 bg-white w-[min(92vw,900px)] max-w-none backdrop:bg-zinc-950/40 backdrop:backdrop-blur-sm overflow-hidden shadow-2xl">
                        <div class="flex flex-col gap-4 p-5 md:p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="font-bold uppercase tracking-widest text-[9px] text-zinc-400">Certificate Document</p>
                                    <h4 class="text-base md:text-lg font-black uppercase text-zinc-900 tracking-tight mt-1">{{ $cert->name }}</h4>
                                    <!-- Detail info tambahan dipindahkan ke dalam modal khusus untuk user mobile -->
                                    <p class="text-[10px] font-bold text-zinc-500 uppercase mt-1">Issuer: {{ $cert->organizer_name }} | Credential ID: {{ $cert->credential_id }}</p>
                                </div>
                                <button type="button" 
                                    class="border border-zinc-200 hover:border-zinc-900 p-1.5 rounded-lg text-zinc-500 hover:text-zinc-900 transition-colors inline-flex items-center justify-center"
                                    onclick="closeCertificateModal({{ $cert->id }})" aria-label="Close document preview">
                                    <span class="material-symbols-outlined text-base">close</span>
                                </button>
                            </div>

                            <div class="border border-zinc-200 rounded-xl overflow-hidden bg-zinc-50 min-h-[50vh] md:min-h-[65vh]">
                                <iframe id="certificate-frame-{{ $cert->id }}" class="w-full h-[50vh] md:h-[65vh] border-0 block bg-white" title="Certificate document preview" loading="lazy"></iframe>
                            </div>
                        </div>
                    </dialog>
                @endif
            </div>
        @empty
            <div class="col-span-full text-center py-16 w-full">
                <p class="text-xs font-bold text-zinc-400 uppercase tracking-widest">— No certificates found —</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination Links -->
    <div class="mt-8 flex justify-center w-full">
        {{ $certificates->links('components.pagination') }}
    </div>

    {{-- CTA: View All Certificates --}}
    <div class="flex justify-center mt-12 w-full" data-reveal style="--reveal-delay: 160ms;">
        <a class="group relative inline-flex items-center gap-2 text-zinc-400 hover:text-zinc-900 font-black uppercase tracking-widest text-[10px] sm:text-xs transition-colors py-2"
            href="{{ route('admin.certificates') }}">
            <span class="material-symbols-outlined text-sm font-normal">workspace_premium</span>
            VIEW ALL CERTIFICATES
            <span class="text-xs transition-transform duration-300 group-hover:translate-x-1 font-normal">→</span>
            <span class="absolute bottom-0 left-0 w-0 h-[1px] bg-zinc-900 transition-all duration-300 group-hover:w-full"></span>
        </a>
    </div>
</section>

<!-- JS Modular -->
<script>
    window.openCertificateModal = (certificateId, certificateName, certificateUrl) => {
        const dialog = document.getElementById(`certificate-modal-${certificateId}`);
        const frame = document.getElementById(`certificate-frame-${certificateId}`);
        if (!dialog || !frame) return;
        frame.src = certificateUrl;
        if (typeof dialog.showModal === 'function') { dialog.showModal(); }
    };

    window.closeCertificateModal = (certificateId) => {
        const dialog = document.getElementById(`certificate-modal-${certificateId}`);
        const frame = document.getElementById(`certificate-frame-${certificateId}`);
        if (!dialog || !frame) return;
        frame.src = 'about:blank';
        if (typeof dialog.close === 'function') { dialog.close(); }
    };

    document.addEventListener('click', (e) => {
        if (e.target.tagName === 'DIALOG') { e.target.close(); }
    });
</script>