<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Las Canciones de un Papá' }}</title>
        <meta name="description" content="{{ $description ?? 'Música generada por IA que celebra la paternidad, la calidez familiar y la cercanía del corazón.' }}">
        <meta property="og:title" content="{{ $title ?? 'Las Canciones de un Papá' }}">
        <meta property="og:description" content="{{ $description ?? 'Música generada por IA que celebra la paternidad, la calidez familiar y la cercanía del corazón.' }}">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta name="twitter:card" content="summary_large_image">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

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

            <!-- Footer -->
        <footer class="bg-brand-700! dark:bg-brand-950 text-white py-12 px-4 md:px-6 lg:px-8 mt-20">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                    <!-- Brand -->
                    <div class="space-y-4">
                        <h3 class="text-2xl font-bold text-[#E67E22]">Las Canciones de un Papá</h3>
                        <p class="text-sm text-white/60">Música que celebra la familia y la paternidad.</p>
                    </div>

                    <!-- Links -->
                    {{-- <div class="space-y-4">
                        <h4 class="font-bold">Navegación</h4>
                        <ul class="space-y-2 text-sm text-white/70 hover:text-white">
                            <li><a href="#releases" class="hover:text-[#E67E22] transition-colors">Lanzamientos</a></li>
                            <li><a href="#" class="hover:text-[#E67E22] transition-colors">Sobre Nosotros</a></li>
                            <li><a href="#" class="hover:text-[#E67E22] transition-colors">Contacto</a></li>
                        </ul>
                    </div> --}}

                    <!-- Social -->
                    <div class="space-y-4">
                        <h4 class="font-bold">Social</h4>
                        <ul class="space-y-2 text-sm text-white/70">
                            <li><a href="#" class="hover:text-[#E67E22] transition-colors">Spotify</a></li>
                            <li><a href="#" class="hover:text-[#E67E22] transition-colors">Apple Music</a></li>
                            <li><a href="#" class="hover:text-[#E67E22] transition-colors">YouTube</a></li>
                        </ul>
                    </div>

                    <!-- Store -->
                    <div class="space-y-4">
                        <h4 class="font-bold">Tienda</h4>
                        <ul class="space-y-2 text-sm text-white/70">
                            <li><a href="#" class="hover:text-[#E67E22] transition-colors">Spotify</a></li>
                            <li><a href="#" class="hover:text-[#E67E22] transition-colors">Apple Music</a></li>
                            <li><a href="#" class="hover:text-[#E67E22] transition-colors">YouTube</a></li>
                        </ul>
                    </div>

                    <!-- Legal -->
                    <div class="space-y-4">
                        <h4 class="font-bold">Legal</h4>
                        <ul class="space-y-2 text-sm text-white/70">
                            <li><a href="#" class="hover:text-[#E67E22] transition-colors">Privacidad</a></li>
                            <li><a href="#" class="hover:text-[#E67E22] transition-colors">Términos</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-white/20 pt-8">
                    <div class="flex flex-col md:flex-row justify-between items-center text-sm text-white/60">
                        <p>&copy; {{ now()->year }} Las Canciones de un Papá. Todos los derechos reservados.</p>
                        <p>Hecho con <span class="text-[#E67E22]">♥</span> y tecnología</p>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>
