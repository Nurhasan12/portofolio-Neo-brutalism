<!-- Sidebar Navigation -->
<aside data-sidebar
    class="fixed inset-y-0 left-0 z-50 flex flex-col w-72 max-w-[calc(100vw-3rem)] border-r-4 border-on-background bg-surface shadow-[8px_0px_0px_0px_rgba(0,0,0,1)] transform -translate-x-full transition-transform duration-200 ease-out md:sticky md:top-0 md:z-20 md:h-screen md:w-64 md:max-w-none md:translate-x-0">
    <div class="p-stack-md flex flex-col h-full gap-stack-sm overflow-y-auto">
        @php($unreadMessages = \App\Models\ContactMessage::where('is_read', false)->count())
        <div class="mb-stack-lg flex items-start justify-between gap-4">
            <div>
                <span
                    class="font-headline-md text-headline-md font-black text-on-surface uppercase tracking-tighter block">Chronicle
                    Admin</span>
                <span
                    class="font-body-md text-on-surface-variant uppercase tracking-widest text-[10px] font-bold">Management
                    Hub</span>
            </div>
            <button type="button"
                class="md:hidden w-10 h-10 flex items-center justify-center border-2 border-on-background bg-secondary-container comic-shadow-sm btn-interact shrink-0"
                data-sidebar-close aria-label="Close navigation menu">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <nav class="flex flex-col gap-unit">
            <!-- Dashboard (Active Checking) -->
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-primary-container text-on-primary-container font-bold border-2 border-on-background shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] translate-x-1' : 'text-on-surface-variant hover:text-on-surface hover:bg-secondary-container hover:translate-x-1 hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] border-2 border-transparent hover:border-on-background' }} group"
                href="{{ route('admin.dashboard') }}" wire:navigate data-sidebar-close data-route-order="0">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="uppercase tracking-tight">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.projects') ? 'bg-primary-container text-on-primary-container font-bold border-2 border-on-background shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] translate-x-1' : 'text-on-surface-variant hover:text-on-surface hover:bg-secondary-container hover:translate-x-1 hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] border-2 border-transparent hover:border-on-background' }} group"
                href="{{ route('admin.projects') }}" wire:navigate data-sidebar-close data-route-order="1">
                <span class="material-symbols-outlined">work</span>
                <span class="uppercase tracking-tight">Projects</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.certificates') ? 'bg-primary-container text-on-primary-container font-bold border-2 border-on-background shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] translate-x-1' : 'text-on-surface-variant hover:text-on-surface hover:bg-secondary-container hover:translate-x-1 hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] border-2 border-transparent hover:border-on-background' }} group"
                href="{{ route('admin.certificates') }}" wire:navigate data-sidebar-close data-route-order="2">
                <span class="material-symbols-outlined">verified</span>
                <span class="uppercase tracking-tight">Certificates</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.experience') ? 'bg-primary-container text-on-primary-container font-bold border-2 border-on-background shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] translate-x-1' : 'text-on-surface-variant hover:text-on-surface hover:bg-secondary-container hover:translate-x-1 hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] border-2 border-transparent hover:border-on-background' }} group"
                href="{{ route('admin.experience') }}" wire:navigate data-sidebar-close data-route-order="3">
                <span class="material-symbols-outlined">school</span>
                <span class="uppercase tracking-tight">Experience</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.skills') ? 'bg-primary-container text-on-primary-container font-bold border-2 border-on-background shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] translate-x-1' : 'text-on-surface-variant hover:text-on-surface hover:bg-secondary-container hover:translate-x-1 hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] border-2 border-transparent hover:border-on-background' }} group"
                href="{{ route('admin.skills') }}" wire:navigate data-sidebar-close data-route-order="4">
                <span class="material-symbols-outlined">bolt</span>
                <span class="uppercase tracking-tight">Skills</span>
            </a>
            @auth
                <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.messages') ? 'bg-primary-container text-on-primary-container font-bold border-2 border-on-background shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] translate-x-1' : 'text-on-surface-variant hover:text-on-surface hover:bg-secondary-container hover:translate-x-1 hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] border-2 border-transparent hover:border-on-background' }} group"
                    href="{{ route('admin.messages') }}" wire:navigate data-sidebar-close data-route-order="5">
                    <span class="material-symbols-outlined">mail</span>
                    <span class="uppercase tracking-tight">Messages</span>
                    @if ($unreadMessages > 0)
                        <span
                            class="ml-auto px-2 py-0.5 bg-error text-on-error text-[10px] font-black border-2 border-on-background">{{ $unreadMessages }}</span>
                    @endif
                </a>
            @endauth
        </nav>
        @auth
            <div class="mt-auto p-4 border-4 border-on-background bg-secondary-container comic-shadow-sm">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 border-2 border-on-background bg-surface overflow-hidden">
                        <img alt="Admin User Avatar" class="w-full h-full object-cover"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDXF7-6YsBdPf86nqqN0aJ3TDoyzemTLIdBJymEepru4WRlhSP4eF64AY6YAE5GEDSEZdzi7Anrx5R-L6qaNhLhIMiSRJ6gMcLW_Uiuk5QXvCcJA1HMJZSSZyNLwRHtNfS_nU0AeZ3YIgRihc9Y-UlLeIdWf40lGLZn_bCLZojZLVXo5eOENb-KSSGugDduBGyRbdZelNk8UkDQW_pFKDVdgPj4OstYR5r0jc1ORnucXbSfpx709kjV0gVD7RVsxDpJEUjURQ68t3vr" />
                    </div>
                    <div>
                        <p class="font-bold text-xs uppercase">{{ auth()->user()?->name ?? 'Admin User' }}</p>
                        <p class="text-[10px] opacity-70">Super User</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full py-2 bg-on-background text-white font-bold text-xs uppercase btn-interact">Log
                        Out</button>
                </form>
            </div>
        @else
            {{-- Guest panel: read-only info --}}
            <div
                class="mt-auto p-4 border-4 border-on-background bg-primary-container comic-shadow-sm relative overflow-hidden">
                <div class="absolute inset-0 halftone opacity-10 pointer-events-none"></div>
                <div class="relative flex items-center gap-2 mb-2">
                    <span class="material-symbols-outlined text-base">visibility</span>
                    <p class="font-black text-xs uppercase tracking-wider">Read Only</p>
                </div>
                <p class="text-[10px] font-bold uppercase leading-tight text-on-primary-container opacity-80">
                    You are viewing as a guest. Content cannot be modified.
                </p>
                <a href="{{ route('home') }}" data-sidebar-close
                    class="mt-3 inline-flex w-full items-center justify-center gap-2 border-2 border-on-background bg-on-background px-3 py-2 text-[11px] font-black uppercase tracking-wider text-surface shadow-[3px_3px_0px_0px_rgba(0,0,0,0.3)] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition-all">
                    <span class="material-symbols-outlined text-base">arrow_back</span>
                    Back to Landing
                </a>
            </div>
        @endauth
    </div>
</aside>
