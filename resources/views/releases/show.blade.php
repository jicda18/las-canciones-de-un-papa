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

            <!-- Release Header -->
            <div class="grid lg:grid-cols-2 gap-12 mb-16">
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
                    <div class="flex gap-2">
                        <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold {{ $release->type === 'album' ? 'bg-[#E67E22]/20 text-[#E67E22]' : 'bg-forest-600/20 text-forest-600' }}">
                            {{ ucfirst($release->type) }}
                        </span>
                    </div>

                    <!-- Title -->
                    <div>
                        <h1 class="text-5xl md:text-6xl font-bold text-ink-900 dark:text-[#f0ede9] mb-4">
                            {{ $release->title }}
                        </h1>
                        <p class="text-lg text-forest-500 dark:text-[#c5bfb5]">
                            Lanzado el {{ $release->release_date->format('d \d\e F \d\e Y') }}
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

                    <!-- Store Links -->
                    @php
                        $links = $release->links()->with('store')->orderBy('position')->get();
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
                    <x-share-buttons :text="'Te comparto este lanzamiento: ' . $release->title" />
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
