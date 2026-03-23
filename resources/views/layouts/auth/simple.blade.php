<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen antialiased">
        <!-- Fondo elegante con degradado sutil -->
        <div class="fixed inset-0 bg-linear-to-br from-paper-100 via-paper-100 to-brand-50 dark:from-brand-950/95 dark:via-brand-900/90 dark:to-ink-900/95 -z-10"></div>

        <!-- Componentes decorativos sutiles -->
        <div class="fixed inset-0 overflow-hidden -z-10">
            <div class="absolute -top-40 -right-40 w-80 h-80 rounded-full bg-amber-400/5 dark:bg-amber-500/10 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-32 w-72 h-72 rounded-full bg-forest-600/5 dark:bg-forest-600/10 blur-3xl"></div>
        </div>

        <div class="flex min-h-svh flex-col items-center justify-center gap-8 p-6 md:p-10">
            <div class="flex w-full max-w-sm flex-col gap-8">
                <!-- Logo con mejora visual -->
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-1 transition-transform hover:scale-105 duration-300" wire:navigate>
                    <div class="flex h-25 w-25 items-center justify-center rounded-2xl">
                        <x-app-logo-icon class="size-25 fill-current text-white" />
                    </div>
                    <span class="text-lg font-bold tracking-wide text-brand-700 dark:text-amber-300">
                        {{ config('app.name', 'Laravel') }}
                    </span>
                    <span class="sr-only">{{ config('app.name', 'Laravel') }}</span>
                </a>

                <!-- Contenedor del formulario con tarjeta elegante -->
                <div class="rounded-2xl border border-brand-200/50 dark:border-brand-700/50 bg-white/80 dark:bg-brand-900/40 backdrop-blur-xl shadow-xl shadow-black/5 dark:shadow-black/30 p-8 md:p-10">
                    <div class="flex flex-col gap-6">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
