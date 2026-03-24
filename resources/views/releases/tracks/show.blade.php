<x-layouts::public :title="$track->title" :description="$track->description ?? 'Canción de ' . $release->title" :ogImage="$track->cover" ogType="MusicRecording">
    <section class="py-24 px-4 md:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Breadcrumb Navigation -->
            <x-breadcrumb :items="[
                ['label' => 'Lanzamientos', 'href' => route('releases')],
                ['label' => $release->title, 'href' => route('releases.show', $release->slug)],
                ['label' => $track->title]
            ]" />

            <!-- Track Header -->
            <div class="grid lg:grid-cols-3 gap-12 mb-12">
                <!-- Cover Image -->
                <div class="lg:col-span-1 flex items-center justify-center">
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
                    <div>
                        <p class="text-sm font-semibold text-forest-500 dark:text-[#c5bfb5] uppercase tracking-wide mb-2">
                            De
                        </p>
                        <a href="{{ route('releases.show', $release->slug) }}" class="text-lg font-semibold text-[#E67E22] hover:text-[#d97f1a] transition-colors">
                            {{ $release->title }}
                        </a>
                    </div>

                    <!-- Title -->
                    <div>
                        <h1 class="text-5xl md:text-6xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">
                            {{ $track->title }}
                        </h1>
                        <p class="text-lg text-forest-500 dark:text-[#c5bfb5]">
                            Posición {{ $track->position }}
                            @if ($track->durationFormatted)
                                · {{ $track->durationFormatted }}
                            @endif
                        </p>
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
                </div>
            </div>

            <!-- Other Tracks from Release -->
            @if ($release->tracks()->count() > 1)
                <div>
                    <h2 class="text-3xl font-bold text-ink-900 dark:text-[#f0ede9] mb-8">
                        Más canciones del álbum
                    </h2>
                    <div class="space-y-4">
                        @foreach ($release->tracks()->where('id', '!=', $track->id)->orderBy('position')->get() as $otherTrack)
                            <x-track-card :track="$otherTrack" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts::public>
