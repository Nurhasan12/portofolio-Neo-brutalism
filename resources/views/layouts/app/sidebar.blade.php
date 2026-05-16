<!-- Sidebar Navigation -->
<aside
    class="hidden md:flex flex-col h-screen w-64 border-r-4 border-on-background bg-surface z-20 shadow-[8px_0px_0px_0px_rgba(0,0,0,1)] sticky top-0">
    <div class="p-stack-md flex flex-col h-full gap-stack-sm">
        <div class="mb-stack-lg">
            <span
                class="font-headline-md text-headline-md font-black text-on-surface uppercase tracking-tighter block">Chronicle
                Admin</span>
            <span class="font-body-md text-on-surface-variant uppercase tracking-widest text-[10px] font-bold">Management
                Hub</span>
        </div>
        <nav class="flex flex-col gap-unit">
            <!-- Dashboard (Active Checking) -->
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-primary-container text-on-primary-container font-bold border-2 border-on-background shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] translate-x-1' : 'text-on-surface-variant hover:text-on-surface hover:bg-secondary-container hover:translate-x-1 hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] border-2 border-transparent hover:border-on-background' }} group"
                href="{{ route('admin.dashboard') }}">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="uppercase tracking-tight">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.projects') ? 'bg-primary-container text-on-primary-container font-bold border-2 border-on-background shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] translate-x-1' : 'text-on-surface-variant hover:text-on-surface hover:bg-secondary-container hover:translate-x-1 hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] border-2 border-transparent hover:border-on-background' }} group"
                href="{{ route('admin.projects') }}">
                <span class="material-symbols-outlined">work</span>
                <span class="uppercase tracking-tight">Projects</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.certificates') ? 'bg-primary-container text-on-primary-container font-bold border-2 border-on-background shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] translate-x-1' : 'text-on-surface-variant hover:text-on-surface hover:bg-secondary-container hover:translate-x-1 hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] border-2 border-transparent hover:border-on-background' }} group"
                href="{{ route('admin.certificates') }}">
                <span class="material-symbols-outlined">verified</span>
                <span class="uppercase tracking-tight">Certificates</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.experience') ? 'bg-primary-container text-on-primary-container font-bold border-2 border-on-background shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] translate-x-1' : 'text-on-surface-variant hover:text-on-surface hover:bg-secondary-container hover:translate-x-1 hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] border-2 border-transparent hover:border-on-background' }} group"
                href="{{ route('admin.experience') }}">
                <span class="material-symbols-outlined">school</span>
                <span class="uppercase tracking-tight">Experience</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.skills') ? 'bg-primary-container text-on-primary-container font-bold border-2 border-on-background shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] translate-x-1' : 'text-on-surface-variant hover:text-on-surface hover:bg-secondary-container hover:translate-x-1 hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] border-2 border-transparent hover:border-on-background' }} group"
                href="{{ route('admin.skills') }}">
                <span class="material-symbols-outlined">bolt</span>
                <span class="uppercase tracking-tight">Skills</span>
            </a>
        </nav>
        <div class="mt-auto p-4 border-4 border-on-background bg-secondary-container comic-shadow-sm">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 border-2 border-on-background bg-surface overflow-hidden">
                    <img alt="Admin User Avatar" class="w-full h-full object-cover"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDXF7-6YsBdPf86nqqN0aJ3TDoyzemTLIdBJymEepru4WRlhSP4eF64AY6YAE5GEDSEZdzi7Anrx5R-L6qaNhLhIMiSRJ6gMcLW_Uiuk5QXvCcJA1HMJZSSZyNLwRHtNfS_nU0AeZ3YIgRihc9Y-UlLeIdWf40lGLZn_bCLZojZLVXo5eOENb-KSSGugDduBGyRbdZelNk8UkDQW_pFKDVdgPj4OstYR5r0jc1ORnucXbSfpx709kjV0gVD7RVsxDpJEUjURQ68t3vr" />
                </div>
                <div>
                    <p class="font-bold text-xs uppercase">{{ auth()->user()->name ?? 'Admin User' }}</p>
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
    </div>
</aside>
