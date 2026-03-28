<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Las Canciones de un Papá' }}</title>
        <meta name="description" content="{{ $description ?? 'Música generada por IA que celebra la paternidad, la calidez familiar y la cercanía del corazón.' }}">
        <meta name="keywords" content="{{ $keywords ?? 'música infantil, canciones para niños, música en español, inteligencia artificial, música y paternidad, cuentos cantados, canciones de cuna, Spanish children music, AI music, fatherhood songs' }}">
        <!-- Open Graph -->
        <meta property="og:title" content="{{ $title ?? 'Las Canciones de un Papá' }}">
        <meta property="og:description" content="{{ $description ?? 'Música generada por IA que celebra la paternidad, la calidez familiar y la cercanía del corazón.' }}">
        <meta property="og:type" content="{{ $ogType ?? 'website' }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ $ogImage ?? asset('images/og-image.png') }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:type" content="image/jpeg">

        <!-- Twitter Card -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $title ?? 'Las Canciones de un Papá' }}">
        <meta name="twitter:description" content="{{ $description ?? 'Música generada por IA que celebra la paternidad, la calidez familiar y la cercanía del corazón.' }}">
        <meta name="twitter:image" content="{{ $ogImage ?? asset('images/og-image.png') }}">

        <!-- Canonical URL -->
        <link rel="canonical" href="{{ url()->current() }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700|inter:400,500,600,700&display=swap" rel="stylesheet">

        <!-- Schema.org -->
        {{ $schemaJson ?? '' }}


        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Theme Initialization -->
        <script>
            (function() {
                const theme = localStorage.getItem('theme');
                if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            })();
        </script>
    </head>
    <body class="bg-[#FDFCF0] dark:bg-zinc-950 text-ink-900 dark:text-[#f0ede9] font-sans antialiased">
        <!-- Navigation -->
        <nav class="fixed top-0 left-0 right-0 p-4 md:p-6 z-50 bg-paper-100 dark:bg-brand-950">
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <x-app-logo-icon class="w-10 h-10 object-contain" />
                    </a>
                </div>
                <!-- Menu Items -->
                <div class="flex items-center gap-6 md:gap-8">
                    <a href="{{ route('releases') }}" class="text-brand-700 dark:text-[#f0ede9] text-sm font-medium hover:text-[#E67E22] transition-colors">
                        Lanzamientos
                    </a>
                    <a href="{{ route('tracks') }}" class="text-brand-700 dark:text-[#f0ede9] text-sm font-medium hover:text-[#E67E22] transition-colors">
                        Canciones
                    </a>
                    <a href="{{ route('home') }}#listen" class="hidden sm:block text-brand-700 dark:text-[#f0ede9] text-sm font-medium hover:text-[#E67E22] transition-colors">
                        Donde Escuchar
                    </a>
                    
                    <button id="theme-toggle" type="button" class="text-brand-700 dark:text-[#f0ede9] hover:text-[#E67E22] transition-colors p-1 rounded-full outline-offset-4 outline-[#E67E22]" aria-label="Cambiar tema oscuro">
                        <svg id="theme-toggle-dark-icon" class="hidden w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                        </svg>
                        <svg id="theme-toggle-light-icon" class="hidden w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                        </svg>
                    </button>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main>
            {{ $slot }}
        </main>

        <x-footer />

        <script>
            const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
            const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
            const themeToggleBtn = document.getElementById('theme-toggle');

            if (document.documentElement.classList.contains('dark')) {
                themeToggleLightIcon.classList.remove('hidden');
            } else {
                themeToggleDarkIcon.classList.remove('hidden');
            }

            themeToggleBtn.addEventListener('click', function() {
                themeToggleDarkIcon.classList.toggle('hidden');
                themeToggleLightIcon.classList.toggle('hidden');

                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                }
            });
        </script>
    </body>
</html>
