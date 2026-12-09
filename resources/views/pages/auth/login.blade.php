<x-layouts::auth :title="__('Log in')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Welcome back')" :description="__('Sign in to manage your portfolio content')" />

        <x-auth-session-status class="text-center text-xs font-semibold text-[#0278C2] dark:text-[#F0FEA6]" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5">
            @csrf

            <div>
                <label for="email" class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#1E293B] dark:text-[#CBD5E1] mb-1.5">
                    {{ __('Email address') }}
                </label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                    autocomplete="email" placeholder="email@example.com" class="citrus-input" />
                @error('email')
                    <p class="mt-1.5 text-xs font-semibold text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div x-data="{ show: false }">
                <div class="flex items-center justify-between gap-2 mb-1.5">
                    <label for="password" class="block font-[family-name:var(--font-mono)] text-[10px] font-bold uppercase tracking-wider text-[#1E293B] dark:text-[#CBD5E1]">
                        {{ __('Password') }}
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" wire:navigate
                            class="text-xs font-semibold text-[#0278C2] dark:text-[#F0FEA6] hover:underline">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>

                <div class="relative">
                    <input id="password" name="password" :type="show ? 'text' : 'password'" required
                        autocomplete="current-password" placeholder="••••••••" class="citrus-input pr-11" />
                    <button type="button" @click="show = !show"
                        class="absolute inset-y-0 right-2.5 inline-flex items-center justify-center text-[#64748B] dark:text-[#94A3B8] hover:text-[#0F172A] dark:hover:text-[#F8FAFC] cursor-pointer"
                        aria-label="Toggle password visibility">
                        <span class="material-symbols-outlined text-[18px]" x-text="show ? 'visibility_off' : 'visibility'">visibility</span>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1.5 text-xs font-semibold text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                    class="w-4 h-4 rounded border-[#CBD5E1] dark:border-white/25 text-[#2B3378] focus:ring-[#0278C2]" />
                <span class="text-xs font-medium text-[#334155] dark:text-[#CBD5E1]">{{ __('Remember me') }}</span>
            </label>

            <button type="submit" data-test="login-button"
                class="citrus-btn-primary w-full inline-flex items-center justify-center gap-2 py-3 rounded-full text-sm font-bold cursor-pointer">
                <span>{{ __('Log in') }}</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </button>
        </form>
    </div>
</x-layouts::auth>
