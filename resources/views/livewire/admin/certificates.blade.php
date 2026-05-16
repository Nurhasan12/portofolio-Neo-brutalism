<div class="relative min-h-screen">
    <!-- actual content -->
    <div class="relative z-10">
        <!-- Content Body -->
        <main class="max-w-7xl mx-auto px-4 py-5 space-y-6">

            <!-- Hero Section -->
            <section class="flex flex-col md:flex-row gap-5">

                <div class="md:w-2/3 bg-surface-container-lowest neo-border neo-shadow p-5 relative overflow-hidden">

                    <div
                        class="absolute top-0 right-0 px-3 py-1 bg-on-background text-primary-container font-black uppercase tracking-widest text-[10px]">
                        Access: Restricted
                    </div>

                    <h1 class="text-4xl font-black uppercase mb-3 leading-none">
                        CERTIFICATES <br />
                        MANAGEMENT
                    </h1>

                    <p class="text-sm leading-relaxed max-w-2xl text-on-tertiary-container mb-5">
                        Secure archival system for professional credentials, top-secret clearances,
                        and verified technical expertise certificates.
                    </p>

                    <div class="flex flex-wrap gap-3">

                        <div
                            class="px-4 py-2 neo-border bg-on-background text-primary-container font-label-bold text-xs flex items-center gap-2">

                            <span class="material-symbols-outlined text-base"
                                style="font-variation-settings: 'FILL' 1;">
                                verified
                            </span>

                            24 Total Valid
                        </div>

                        <div
                            class="px-4 py-2 neo-border bg-error text-on-error font-label-bold text-xs flex items-center gap-2">

                            <span class="material-symbols-outlined text-base"
                                style="font-variation-settings: 'FILL' 1;">
                                warning
                            </span>

                            2 Expiring Soon
                        </div>

                    </div>

                </div>

                <!-- Upload -->
                <div class="md:w-1/3 bg-primary-container neo-border neo-shadow p-5 flex flex-col items-center justify-center text-center group cursor-pointer transition-colors duration-300"
                    id="drop-zone">

                    <div
                        class="mb-3 p-4 border-4 border-dashed border-on-background bg-surface-container-lowest rounded-xl flex flex-col items-center group-hover:scale-105 transition-transform">

                        <span class="material-symbols-outlined text-4xl mb-2">
                            cloud_upload
                        </span>

                        <p class="text-xl font-black leading-none uppercase">
                            Secure Upload
                        </p>

                    </div>

                    <p class="font-label-bold text-xs uppercase tracking-tighter">
                        Drag and drop PDF/Images
                    </p>

                    <p class="text-[10px] mt-3 opacity-70">
                        MAX FILE SIZE: 25MB
                    </p>

                    <input class="hidden" id="file-input" type="file" />

                </div>

            </section>

            <!-- Certificate Grid -->
            <section>

                <div class="flex justify-between items-end mb-5">

                    <h2 class="text-xl font-black uppercase">
                        Credential Archive
                    </h2>

                    <div class="flex gap-3">

                        <button
                            class="neo-border bg-surface px-3 py-1.5 text-xs font-bold flex items-center gap-2 hover:bg-secondary-fixed transition-colors">

                            <span class="material-symbols-outlined text-base">
                                filter_list
                            </span>

                            Filter
                        </button>

                        <button
                            class="neo-border bg-surface px-3 py-1.5 text-xs font-bold flex items-center gap-2 hover:bg-secondary-fixed transition-colors">

                            <span class="material-symbols-outlined text-base"
                                style="font-variation-settings: 'FILL' 1;">
                                grid_view
                            </span>

                            Grid
                        </button>

                    </div>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                    <!-- Card -->
                    <div
                        class="group relative bg-surface-container-lowest neo-border shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] transition-all">

                        <div class="h-36 bg-on-background relative flex items-center justify-center overflow-hidden">

                            <div class="absolute inset-0 halftone opacity-30"></div>

                            <span
                                class="material-symbols-outlined text-5xl text-primary-container group-hover:scale-110 transition-transform"
                                style="font-variation-settings: 'FILL' 1;">
                                folder_special
                            </span>

                            <div
                                class="absolute bottom-3 left-3 bg-error text-on-error px-2 py-1 text-[9px] font-black uppercase neo-border border-2">
                                Top Secret
                            </div>

                        </div>

                        <div class="p-4 space-y-3">

                            <div class="flex justify-between items-start">

                                <h3 class="text-xl font-black uppercase leading-tight">
                                    Advanced Systems Security
                                </h3>

                                <button
                                    class="material-symbols-outlined text-on-tertiary-container hover:text-on-background text-base">
                                    more_vert
                                </button>

                            </div>

                            <div class="space-y-1">

                                <div class="flex items-center gap-2 text-on-tertiary-container">

                                    <span class="material-symbols-outlined text-sm">
                                        corporate_fare
                                    </span>

                                    <p class="font-label-bold text-[10px] uppercase">
                                        Global Defense Acad.
                                    </p>

                                </div>

                                <div class="flex items-center gap-2 text-on-tertiary-container">

                                    <span class="material-symbols-outlined text-sm">
                                        calendar_today
                                    </span>

                                    <p class="font-label-bold text-[10px] uppercase">
                                        Issued: Oct 2023
                                    </p>

                                </div>

                            </div>

                            <div class="pt-2 flex gap-2">

                                <button
                                    class="flex-1 neo-border bg-primary-container py-2 text-xs font-bold hover:bg-primary-fixed transition-colors">
                                    VIEW
                                </button>

                                <button class="p-2 neo-border bg-surface hover:bg-secondary-fixed transition-colors">

                                    <span class="material-symbols-outlined text-base">
                                        download
                                    </span>

                                </button>

                            </div>

                        </div>

                    </div>
                    <div
                        class="group relative bg-surface-container-lowest neo-border shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] transition-all">

                        <div class="h-36 bg-on-background relative flex items-center justify-center overflow-hidden">

                            <div class="absolute inset-0 halftone opacity-30"></div>

                            <span
                                class="material-symbols-outlined text-5xl text-primary-container group-hover:scale-110 transition-transform"
                                style="font-variation-settings: 'FILL' 1;">
                                folder_special
                            </span>

                            <div
                                class="absolute bottom-3 left-3 bg-error text-on-error px-2 py-1 text-[9px] font-black uppercase neo-border border-2">
                                Top Secret
                            </div>

                        </div>

                        <div class="p-4 space-y-3">

                            <div class="flex justify-between items-start">

                                <h3 class="text-xl font-black uppercase leading-tight">
                                    Advanced Systems Security
                                </h3>

                                <button
                                    class="material-symbols-outlined text-on-tertiary-container hover:text-on-background text-base">
                                    more_vert
                                </button>

                            </div>

                            <div class="space-y-1">

                                <div class="flex items-center gap-2 text-on-tertiary-container">

                                    <span class="material-symbols-outlined text-sm">
                                        corporate_fare
                                    </span>

                                    <p class="font-label-bold text-[10px] uppercase">
                                        Global Defense Acad.
                                    </p>

                                </div>

                                <div class="flex items-center gap-2 text-on-tertiary-container">

                                    <span class="material-symbols-outlined text-sm">
                                        calendar_today
                                    </span>

                                    <p class="font-label-bold text-[10px] uppercase">
                                        Issued: Oct 2023
                                    </p>

                                </div>

                            </div>

                            <div class="pt-2 flex gap-2">

                                <button
                                    class="flex-1 neo-border bg-primary-container py-2 text-xs font-bold hover:bg-primary-fixed transition-colors">
                                    VIEW
                                </button>

                                <button class="p-2 neo-border bg-surface hover:bg-secondary-fixed transition-colors">

                                    <span class="material-symbols-outlined text-base">
                                        download
                                    </span>

                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            </section>

            <!-- Bottom -->
            <section class="relative">

                <div
                    class="bg-surface-container-lowest neo-border shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] p-5 md:w-2/3 border-l-[10px] border-l-primary-container">

                    <div class="flex items-center gap-3 mb-3">

                        <span class="material-symbols-outlined text-3xl">
                            verified_user
                        </span>

                        <h4 class="text-xl font-black uppercase">
                            Integrity Verification
                        </h4>

                    </div>

                    <p class="text-sm leading-relaxed text-on-tertiary-container mb-3">
                        All documents in the Chronicle Archive are cross-referenced
                        with cryptographic hashing.
                    </p>

                    <div class="flex gap-2">

                        <span class="bg-secondary-container px-2 py-1 text-[9px] font-black neo-border border-2">
                            SHA-256
                        </span>

                        <span class="bg-secondary-container px-2 py-1 text-[9px] font-black neo-border border-2">
                            AES-2048
                        </span>

                    </div>

                </div>

            </section>

        </main>
    </div>
</div>
<!-- Micro-interaction Scripts -->
@script
    <script>
        // Drop Zone Interaction
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('file-input');

        dropZone.addEventListener('click', () => fileInput.click());

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropZone.classList.add('drag-over');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropZone.classList.remove('drag-over');
            }, false);
        });

        dropZone.addEventListener('drop', (e) => {
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                alert('Uploading ' + files[0].name + ' to secure archives...');
            }
        });

        // Search Bar Focus Effect
        const searchInput = document.querySelector('input[type="text"]');
        searchInput.addEventListener('focus', () => {
            searchInput.parentElement.classList.add('neo-shadow-sm');
        });
        searchInput.addEventListener('blur', () => {
            searchInput.parentElement.classList.remove('neo-shadow-sm');
        });
    </script>
@endscript
