@php
    $unreadMessages = \App\Models\ContactMessage::where('is_read', false)->count();
    $navItems = [
        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard', 'order' => 0],
        ['route' => 'admin.projects', 'label' => 'Projects', 'icon' => 'work', 'order' => 1],
        ['route' => 'admin.certificates', 'label' => 'Certificates', 'icon' => 'verified', 'order' => 2],
        ['route' => 'admin.experience', 'label' => 'Experience', 'icon' => 'school', 'order' => 3],
        ['route' => 'admin.skills', 'label' => 'Skills', 'icon' => 'bolt', 'order' => 4],
        ['route' => 'admin.messages', 'label' => 'Messages', 'icon' => 'mail', 'order' => 5, 'badge' => $unreadMessages],
    ];
    $userName = auth()->user()?->name ?? 'Nurhasan';
    $userInitials = collect(explode(' ', $userName))
        ->filter()
        ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<aside data-sidebar
    class="fixed inset-y-0 left-0 z-50 flex flex-col w-72 max-w-[calc(100vw-3rem)] liquid-glass-elevated rounded-r-3xl md:rounded-none md:border-y-0 md:border-l-0 transform -translate-x-full transition-transform duration-200 ease-out md:sticky md:top-0 md:z-20 md:h-screen md:w-64 md:max-w-none md:translate-x-0">

    <div class="p-5 flex flex-col h-full gap-6 overflow-y-auto">
        {{-- Brand Header --}}
        <div class="flex items-center justify-between gap-3 pt-1">
            <a href="{{ route('admin.dashboard') }}" wire:navigate class="flex items-center gap-3 group">
                <div class="citrus-monogram-ring p-0.5 rounded-2xl shrink-0 shadow-sm">
                    <div class="w-10 h-10 rounded-[14px] bg-[#10173A]/85 flex items-center justify-center">
                        <span class="font-[family-name:var(--font-display)] text-lg font-extrabold text-white inline-flex items-baseline">
                            N<span class="w-1.5 h-1.5 rounded-full bg-[#FFED03] ml-0.5"></span>
                        </span>
                    </div>
                </div>
                <div class="min-w-0">
                    <span class="font-[family-name:var(--font-display)] text-base font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC] block leading-tight">
                        Nurhasan
                    </span>
                    <span class="font-[family-name:var(--font-mono)] text-[10px] font-semibold uppercase tracking-[0.14em] text-[#0278C2] dark:text-[#F0FEA6]">
                        Admin Workspace
                    </span>
                </div>
            </a>

            <button type="button"
                class="md:hidden liquid-glass-pill w-9 h-9 rounded-full flex items-center justify-center text-[#0F172A] dark:text-[#F8FAFC] shrink-0 cursor-pointer"
                data-sidebar-close aria-label="Close navigation menu">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>

        {{-- Navigation Links --}}
        <nav aria-label="Admin Navigation" class="flex flex-col gap-1.5">
            @foreach ($navItems as $item)
                @php
                    $isActive = request()->routeIs($item['route']);
                @endphp
                <a href="{{ route($item['route']) }}" wire:navigate data-sidebar-close data-route-order="{{ $item['order'] }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs sm:text-[13px] transition-all {{ $isActive
                        ? 'bg-[#FFED03] text-[#14193E] font-bold shadow-[0_8px_20px_-8px_rgba(255,237,3,0.7)]'
                        : 'font-medium text-[#334155] dark:text-[#CBD5E1] hover:bg-white/60 dark:hover:bg-white/10 hover:text-[#0F172A] dark:hover:text-[#F8FAFC]' }}">
                    <span class="material-symbols-outlined text-[19px]">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                    @if (! empty($item['badge']) && $item['badge'] > 0)
                        <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isActive ? 'bg-[#14193E] text-[#FFED03]' : 'bg-[#FFED03] text-[#14193E]' }}">
                            {{ $item['badge'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Bottom Actions & User Profile --}}
        <div class="mt-auto space-y-3 pt-4 border-t border-[#0F172A]/10 dark:border-white/10">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" data-sidebar-close
                class="liquid-glass-pill w-full inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-full text-xs font-semibold text-[#0F172A] dark:text-[#F8FAFC] hover:-translate-y-0.5 transition-all">
                <span>View Portfolio</span>
                <span class="material-symbols-outlined text-[15px]">open_in_new</span>
            </a>

            <div class="liquid-glass rounded-2xl p-3.5 space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#2B3378] text-white font-[family-name:var(--font-display)] text-xs font-extrabold flex items-center justify-center shrink-0">
                        {{ $userInitials ?: 'N' }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-[#0F172A] dark:text-[#F8FAFC] truncate">{{ $userName }}</p>
                        <p class="text-[11px] text-[#64748B] dark:text-[#94A3B8] truncate">{{ auth()->user()?->email }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full py-2 rounded-full bg-white/70 dark:bg-white/10 border border-white/85 dark:border-white/15 text-xs font-semibold text-[#0F172A] dark:text-[#F8FAFC] hover:bg-red-500 hover:text-white hover:border-red-500 transition-colors cursor-pointer">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
