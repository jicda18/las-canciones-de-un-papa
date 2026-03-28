<x-layouts::public :title="$track->title" :description="$track->description ?? 'Canción de ' . $release->title" :ogImage="$track->cover" ogType="MusicRecording">
    <x-slot:schemaJson>
        <script type="application/ld+json">
            {!! $schemaJson !!}
        </script>
    </x-slot:schemaJson>

    <section class="py-24 px-4 md:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto">
            <!-- Breadcrumb Navigation -->
            @if ($hasMultipleTracks)
                <x-breadcrumb :items="[
                    ['label' => 'Lanzamientos', 'href' => route('releases')],
                    ['label' => $release->title, 'href' => route('releases.show', $release->slug)],
                    ['label' => $track->title]
                ]" />
            @else
                <x-breadcrumb :items="[
                    ['label' => 'Canciones', 'href' => route('tracks')],
                    ['label' => $track->title]
                ]" />
            @endif

            <!-- Track Header -->
            <div class="grid lg:grid-cols-5 gap-12 mb-12">
                <!-- Cover Image -->
                <div class="lg:col-span-3 flex items-center justify-center">
                    <div class="w-full aspect-square rounded-2xl overflow-hidden shadow-2xl">
                        <img
                            src="{{ $track->cover ?? $release->cover }}"
                            alt="{{ $track->title }}"
                            class="w-full h-full object-cover"
                        />
                    </div>
                </div>

                <!-- Track Info -->
                <div class="lg:col-span-2 flex flex-col justify-center space-y-6">
                    <!-- Release Link -->
                    @if ($hasMultipleTracks)
                        <div>
                            <p class="text-sm font-semibold text-forest-500 dark:text-[#c5bfb5] uppercase tracking-wide mb-2">
                                De
                            </p>
                            <a href="{{ route('releases.show', $release->slug) }}" class="text-lg font-semibold text-[#E67E22] hover:text-[#d97f1a] transition-colors">
                                {{ $release->title }}
                            </a>
                        </div>
                    @endif

                    <!-- Title -->
                    <div>
                        <h1 class="text-5xl md:text-6xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">
                            {{ $track->title }}
                        </h1>
                        <div class="flex items-center gap-2 text-lg text-forest-500 dark:text-[#c5bfb5]">
                            @if ($hasMultipleTracks)
                                <span>Posición {{ $track->position }}</span>
                                @if ($track->durationFormatted)
                                    <span>&middot;</span>
                                @endif
                            @endif
                            @if ($track->durationFormatted)
                                <div class="flex items-center gap-1.5" title="Duración">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>{{ $track->durationFormatted }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Description -->
                    @if ($track->description)
                        <p class="text-lg text-ink-900/80 dark:text-[#e0dcd5] leading-relaxed">
                            {{ $track->description }}
                        </p>
                    @endif

                    <!-- Store Links -->
                    @php
                        $links = $track->links()->with('store')->orderBy('position')->get();
                    @endphp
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
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white/60 dark:bg-brand-900/60 hover:bg-white/80 dark:hover:bg-brand-900/80 transition-colors border border-gray-200 dark:border-gray-700"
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
                    @endif

                    <!-- Share Buttons -->
                    <x-share-buttons :text="'Te comparto esta canción: ' . $track->title" />
                </div>
            </div>

            <!-- Other Tracks from Release -->
            @if ($hasMultipleTracks)
                <div>
                    <h2 class="text-3xl font-bold text-ink-900 dark:text-[#f0ede9] mb-8">
                        Más canciones del álbum
                    </h2>
                    <div class="space-y-4">
                        @foreach ($release->tracks->where('id', '!=', $track->id)->sortBy('position') as $otherTrack)
                            <x-track-card :track="$otherTrack" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts::public>
