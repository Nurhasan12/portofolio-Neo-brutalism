<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">

<head>
    @include('partials.head')
    <style>
        .auth-shell {
            background: #fcf9f8;
            color: #1c1b1b;
        }

        .auth-card {
            background: #ffffff;
            border: 4px solid #000000;
            box-shadow: 8px 8px 0px 0px rgba(0, 0, 0, 1);
        }

        .auth-kicker {
            background: #ccff00;
            border: 3px solid #000000;
            box-shadow: 4px 4px 0px 0px rgba(0, 0, 0, 1);
        }
    </style>
</head>

<body class="min-h-screen antialiased auth-shell">
    <div class="relative flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
        <div class="absolute inset-0 halftone opacity-10 pointer-events-none"></div>
        <div class="relative flex w-full max-w-sm flex-col gap-4">
            <a href="{{ route('home') }}" class="flex flex-col items-center gap-2 font-black uppercase tracking-tight"
                wire:navigate>
                <span class="flex h-10 w-10 items-center justify-center border-2 border-black bg-white">
                    <x-app-logo-icon class="size-8 fill-current text-black" />
                </span>
                <span class="auth-kicker px-3 py-1 text-[10px] uppercase tracking-widest">Chronicle Access</span>
                <span class="sr-only">{{ config('app.name', 'Laravel') }}</span>
            </a>
            <div class="auth-card px-6 py-6">
                {{ $slot }}
            </div>
        </div>
    </div>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>

</html>
