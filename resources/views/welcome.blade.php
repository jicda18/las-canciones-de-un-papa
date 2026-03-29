@php
    $upcoming = \App\Models\Release::upcoming()->oldest('release_date')->take(1)->get();
    $released = \App\Models\Release::released()->latest('release_date')->take(8 - $upcoming->count())->get();
    $releases = $upcoming->concat($released);
    $stores = \App\Models\Store::orderBy('position')->get();
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'MusicGroup',
        'name' => 'Las Canciones de un Papá',
        'url' => route('home'),
        'logo' => asset('images/logo.png'),
        'sameAs' => $stores->pluck('artist_url')->all(),
        'description' => 'Música generada por IA que celebra la paternidad, la calidez familiar y la cercanía del corazón.',
    ];
@endphp

<x-layouts::public>
    @slot('schemaJson')
        <script type="application/ld+json">
            {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    @endslot

    <!-- Hero Section -->
    <section class="pt-32 pb-20 w-full bg-paper-100 dark:bg-brand-950">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center px-4 md:px-6 lg:px-8 max-w-7xl mx-auto">
            <!-- Left Content -->
            <div class="space-y-8">
                <div class="space-y-4">
                    <h1 class="text-5xl md:text-6xl font-bold text-brand-700 dark:text-[#f0ede9] leading-tight">
                        Las Canciones <br /> de un Papá
                    </h1>
                    <p class="text-lg md:text-xl text-forest-500 dark:text-[#d0ccc5] font-light">
                        Este es un proyecto de música infantil en español que transforma canciones inventadas por un papá en canciones reales para compartir con el mundo.
                    </p>
                </div>

                <p class="text-base text-ink-900 dark:text-[#c5bfb5] leading-relaxed max-w-md">
                    Cada canción es una historia. Cada ritmo, un latido del corazón. Descubre cómo la tecnología y la humanidad se encuentran en la música que nos une como familia.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <a href="#releases"
                        class="px-8 py-3 rounded-2xl bg-[#E67E22] hover:bg-[#d97f1a] text-white font-semibold text-center transition-all transform hover:scale-105 shadow-lg">
                        Ultimos Lanzamientos
                    </a>
                </div>
            </div>

            <!-- Right Decoration -->
            <div class="hidden md:flex justify-center items-center">
                <div class="relative size-64 md:size-128 rounded-3xl overflow-hidden shadow-2xl">
                    <img src="{{ asset('images/hero.jpg') }}" alt="Logo de Las Canciones de un Papá" class="w-full h-full object-contain animate-float" />
                </div>
            </div>
        </div>
    </section>


    <!-- Releases Section -->
    <section id="releases" class="py-24 px-4 md:px-6 lg:px-8 bg-white/50 dark:bg-[#161615]/50">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-16 space-y-4">
                <h2 class="text-4xl md:text-5xl font-bold text-brand-700 dark:text-[#f0ede9]">
                    Últimos Lanzamientos
                </h2>
                <p class="text-lg text-forest-500 dark:text-[#d0ccc5] max-w-2xl mx-auto">
                    Descubre cada nueva historia musical, cada release es una experiencia única compartida con el corazón.
                </p>
            </div>

            @if ($releases->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($releases as $release)
                        <x-release-card :release="$release" />
                    @endforeach

                    <!-- Ver Más Card -->
                    <a href="{{ route('releases') }}" class="group cursor-pointer">
                        <div class="space-y-4 h-full">
                            <div class="relative overflow-hidden rounded-2xl shadow-lg h-64 flex items-center justify-center bg-linear-to-br from-[#E67E22]/20 to-brand-700/20 dark:from-[#E67E22]/10 dark:to-brand-700/10">
                                <div class="text-center space-y-4">
                                    <svg class="w-16 h-16 mx-auto text-ink-900 dark:text-[#f0ede9] group-hover:text-[#E67E22] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                    </svg>
                                    <p class="text-lg font-semibold text-ink-900 dark:text-[#f0ede9] group-hover:text-[#E67E22] transition-colors">Ver Más</p>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <h3 class="text-xl font-bold text-ink-900 dark:text-[#f0ede9] group-hover:text-[#E67E22] transition-colors">
                                    Explorar Todos
                                </h3>
                                <p class="text-sm text-forest-500 dark:text-[#c5bfb5]">
                                    Descubre toda nuestra discografía completa con todos nuestros lanzamientos.
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-20">
                    <svg class="w-20 h-20 mx-auto text-[#E67E22]/30 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                    </svg>
                    <h3 class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9] mb-2">
                        Próximos Lanzamientos
                    </h3>
                    <p class="text-forest-500 dark:text-[#c5bfb5]">
                        Estamos preparando nuevas historias musicales para compartir contigo muy pronto.
                    </p>
                </div>
            @endif
        </div>
    </section>

    <!-- About Section -->
    <section class="py-20 px-4 md:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <!-- About Content -->
                <div class="space-y-6 order-2 md:order-1">
                    <h2 class="text-3xl md:text-4xl font-bold text-brand-700 dark:text-[#f0ede9]">
                        Sobre Este Proyecto
                    </h2>
                    <p class="text-ink-900 dark:text-[#d0ccc5] leading-relaxed">
                        "Las Canciones de un Papá" es un proyecto único que combina la potencia de la Inteligencia Artificial con la calidez de las emociones humanas. Cada tema narra parte de la experiencia de ser padre, de conectar con nuestros seres queridos a través de la música.
                    </p>
                    <p class="text-ink-900 dark:text-[#d0ccc5] leading-relaxed">
                        Aunque la IA es la herramienta de creación, el corazón es la brújula. Aquí encontrarás música orgánica, auténtica y profundamente humana que celebra los momentos que nos hacen familia.
                    </p>

                    <!-- Features -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-6">
                        @foreach ([
                            ['icon' => '🎵', 'title' => 'Música Auténtica', 'desc' => 'Canciones con corazón'],
                            ['icon' => '🤖', 'title' => 'Tecnología IA', 'desc' => 'Innovación creativa'],
                            ['icon' => '👨‍👧‍👦', 'title' => 'Para La Familia', 'desc' => 'Historias compartidas'],
                            ['icon' => '❤️', 'title' => 'Corazón', 'desc' => 'Cálido y cercano'],
                        ] as $feature)
                            <div class="flex gap-3 p-4 rounded-lg bg-[#E67E22]/10 dark:bg-[#E67E22]/5">
                                <span class="text-2xl">{{ $feature['icon'] }}</span>
                                <div>
                                    <h4 class="font-bold text-brand-700 dark:text-[#f0ede9]">{{ $feature['title'] }}</h4>
                                    <p class="text-sm text-forest-500 dark:text-[#c5bfb5]">{{ $feature['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- About Image -->
                <div class="relative order-1 md:order-2">
                    <div class="relative w-full aspect-square rounded-3xl overflow-hidden shadow-2xl">
                        <div class="absolute inset-0 bg-linear-to-br from-brand-700/20 via-[#E67E22]/10 to-forest-600/20"></div>

                        <!-- Logo -->
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="text-center space-y-4">
                                <div class="inline-flex items-center justify-center">
                                    <img src="{{ asset('images/about.jpg') }}" alt="Logo de Las Canciones de un Papá" class="w-full h-full object-contain" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Donde Escuchar Section -->
    <section id="listen" class="py-24 px-4 md:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-16 space-y-4">
                <h2 class="text-4xl md:text-5xl font-bold">
                    Donde Escuchar
                </h2>
                <p class="text-lg max-w-2xl mx-auto">
                    Encuentra nuestras canciones en todas las plataformas de música principales.
                </p>
            </div>

            <!-- Platforms Grid -->
            @if ($stores->count() > 0)
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($stores as $store)
                        <a
                            href="{{ $store->artist_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group flex flex-col items-center justify-center p-6 rounded-2xl bg-white/10 hover:bg-white/20 dark:bg-white/5 dark:hover:bg-white/10 transition-all transform hover:scale-105"
                        >
                            <img
                                src="{{ $store->logo }}"
                                alt="{{ $store->name }}"
                                class="h-12 object-contain mb-3 group-hover:scale-110 transition-transform"
                            />
                            <span class="text-sm font-semibold text-white text-center">{{ $store->name }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts::public>
