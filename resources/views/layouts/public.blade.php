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
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

        <!-- Schema.org -->
        {{ $schemaJson ?? '' }}


        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                <div class="flex items-center gap-8">
                    <a href="{{ route('releases') }}" class="text-brand-700 dark:text-[#f0ede9] text-sm font-medium hover:text-[#E67E22] transition-colors">
                        Lanzamientos
                    </a>
                    <a href="{{ route('tracks') }}" class="text-brand-700 dark:text-[#f0ede9] text-sm font-medium hover:text-[#E67E22] transition-colors">
                        Canciones
                    </a>
                    <a href="{{ route('home') }}#listen" class="text-brand-700 dark:text-[#f0ede9] text-sm font-medium hover:text-[#E67E22] transition-colors">
                        Donde Escuchar
                    </a>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main>
            {{ $slot }}
        </main>

        <x-footer />
    </body>
</html>
