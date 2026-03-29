<x-layouts::public :title="$release->title" :description="$release->description ?? 'Lanzamiento musical único'" :ogImage="$release->cover" ogType="MusicAlbum">
    <x-slot:schemaJson>
        <script type="application/ld+json">
            {!! $schemaJson !!}
        </script>
    </x-slot:schemaJson>

    <section class="py-24 px-4 md:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <!-- Breadcrumb Navigation -->
            <x-breadcrumb :items="[
                ['label' => 'Lanzamientos', 'href' => route('releases')],
                ['label' => $release->title]
            ]" />

            @php
                $links = $release->links()->with('store')->orderBy('position')->get();
            @endphp

            <!-- Release Header -->
            <div class="grid lg:grid-cols-2 gap-12 mb-16 mt-8">
                    <!-- Cover Image -->
                    <div class="flex items-center justify-center">
                        <div class="w-full aspect-square rounded-2xl overflow-hidden shadow-2xl">
                            <img
                                src="{{ $release->cover }}"
                                alt="{{ $release->title }}"
                                class="w-full h-full object-cover"
                            />
                        </div>
                    </div>

                    <!-- Release Info -->
                    <div class="flex flex-col justify-center space-y-6">
                        <!-- Type Badge -->
                        <div class="flex gap-2 flex-wrap">
                            <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold {{ $release->type === 'album' ? 'bg-[#E67E22]/20 text-[#E67E22]' : 'bg-forest-600/20 text-forest-600' }}">
                                {{ ucfirst($release->type) }}
                            </span>
                            @if ($release->release_date > now())
                                <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-bold bg-brand-900/10 dark:bg-brand-100/10 text-brand-900 dark:text-brand-100 shadow-xs border border-brand-900/10 dark:border-brand-100/10">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Próximamente
                                </span>
                            @endif
                        </div>

                        <!-- Title -->
                        <div>
                            <h1 class="text-5xl md:text-6xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">
                                {{ $release->title }}
                            </h1>
                            <p class="text-lg text-forest-500 dark:text-[#c5bfb5]">
                                {{ $release->release_date > now() ? 'Se lanzará el' : 'Lanzado el' }} {{ $release->release_date->format('d \d\e F \d\e Y') }}
                            </p>
                        </div>

                        <!-- Description -->
                        @if ($release->description)
                            <p class="text-lg text-ink-900/80 dark:text-[#e0dcd5] leading-relaxed">
                                {{ $release->description }}
                            </p>
                        @endif

                        <!-- Metadata -->
                        <div class="flex gap-6 text-sm">
                            @if ($release->tracks()->count() > 0)
                                <div>
                                    <p class="text-forest-500 dark:text-[#c5bfb5]">Canciones</p>
                                    <p class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9]">
                                        {{ $release->tracks()->count() }}
                                    </p>
                                </div>
                            @endif
                        </div>

                        <!-- Store Links / Pre-Save -->
                        @if ($links->count() > 0)
                            <div>
                                <p class="text-sm font-semibold text-forest-500 dark:text-[#c5bfb5] mb-3">
                                    Escucha en:
                                </p>
                                <div class="flex flex-wrap gap-3">
                                    @foreach ($links as $link)
                                        <a
                                            href="{{ $link->url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            title="{{ $link->store->name }}"
                                            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white/60 dark:bg-brand-900/60 hover:bg-white/80 dark:hover:bg-brand-900/80 transition-colors border border-gray-200 dark:border-gray-700 backdrop-blur-md shadow-xs"
                                        >
                                            <img
                                                src="{{ $link->store->logo }}"
                                                alt="{{ $link->store->name }}"
                                                class="h-5 object-contain"
                                            />
                                            <span class="text-sm font-medium">{{ $link->store->name }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @elseif ($release->smart_link_url)
                            <div>
                                <p class="text-sm font-semibold text-forest-500 dark:text-[#c5bfb5] mb-3">
                                    {{ $release->release_date > now() ? 'Pre-guardar en:' : 'Escuchar en:' }}
                                </p>
                                <a 
                                    href="{{ $release->smart_link_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#E67E22] hover:bg-[#d97f1a] text-white font-medium transition-colors shadow-lg shadow-[#E67E22]/20 hover:shadow-xl hover:-translate-y-0.5"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M18 3a1 1 0 00-1.196-.98l-10 2A1 1 0 006 5v9.114A4.369 4.369 0 005 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V7.236l8-1.6V11.114A4.369 4.369 0 0015 11c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V3z" />
                                    </svg>
                                    {{ $release->release_date > now() ? 'Pre-guardar' : 'Smart Link' }}
                                </a>
                            </div>
                        @endif

                        <!-- Share Buttons -->
                        <x-share-buttons :text="'Te comparto este lanzamiento: ' . $release->title" :url="route('releases.show', $release->slug)" />
                    </div>
                </div>

                <!-- Tracks Section -->
                @if ($release->tracks()->count() > 0)
                    <div>
                        <h2 class="text-3xl font-bold text-ink-900 dark:text-[#f0ede9] mb-8">
                            Canciones
                        </h2>
                        <div class="space-y-4">
                            @foreach ($release->tracks as $track)
                                <x-track-card :track="$track" />
                            @endforeach
                        </div>
                    </div>
                @endif
        </div>
    </section>
</x-layouts::public>
