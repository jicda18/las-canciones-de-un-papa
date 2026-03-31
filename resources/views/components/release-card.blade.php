@props(['release', 'withDescription' => false])

@php
    $links = $release->links()->with('store')->orderBy('position')->get();
@endphp

<a href="{{ route('releases.show', $release->slug) }}" class="group cursor-pointer block">
    <div class="space-y-4">
        <!-- Cover Image -->
        <div class="relative overflow-hidden rounded-2xl shadow-lg">
            <img
                src="{{ $release->cover }}"
                alt="{{ $release->title }}"
                class="w-full aspect-square object-cover transition-transform duration-500 group-hover:scale-110"
            />
            <!-- Upcoming Badge -->
            @if ($release->release_date > now())
                <div class="absolute top-3 right-3 bg-brand-900/80 backdrop-blur-sm text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-md z-10 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Próximamente
                </div>
            @endif
            <!-- Overlay on Hover -->
            <div class="absolute inset-0 bg-linear-to-t from-brand-700/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                <div class="w-full py-3 rounded-xl bg-[#E67E22] group-hover:bg-[#d97f1a] text-white font-semibold text-lg transition-colors text-center">
                    Más Info
                </div>
            </div>
        </div>

        <!-- Release Info -->
        <div class="space-y-2">
            <div class="flex items-start justify-between gap-2">
                <h3 class="text-xl font-bold text-ink-900 dark:text-[#f0ede9] group-hover:text-[#E67E22] transition-colors line-clamp-2">
                    {{ $release->title }}
                </h3>
                
                <!-- Mobile Navigation Indicator -->
                <div class="shrink-0 text-gray-400 dark:text-gray-500 group-hover:text-[#E67E22] transition-colors lg:hidden mt-0.5">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </div>

            <span class="text-sm text-forest-500 dark:text-[#c5bfb5] flex items-center gap-2">
                <svg class="w-4 h-4 text-[#E67E22]" fill="currentColor" viewBox="0 0 640 640">
                    <path d="M216 64C229.3 64 240 74.7 240 88L240 128L400 128L400 88C400 74.7 410.7 64 424 64C437.3 64 448 74.7 448 88L448 128L480 128C515.3 128 544 156.7 544 192L544 480C544 515.3 515.3 544 480 544L160 544C124.7 544 96 515.3 96 480L96 192C96 156.7 124.7 128 160 128L192 128L192 88C192 74.7 202.7 64 216 64zM216 176L160 176C151.2 176 144 183.2 144 192L144 240L496 240L496 192C496 183.2 488.8 176 480 176L216 176zM144 288L144 480C144 488.8 151.2 496 160 496L480 496C488.8 496 496 488.8 496 480L496 288L144 288z"/>
                </svg>
                {{ $release->release_date->format('d M Y') }}
            </span>

            @if ($withDescription && $release->description)
                <p class="text-sm text-ink-900 dark:text-[#d0ccc5] line-clamp-2">
                    {{ $release->description }}
                </p>
            @endif

            <!-- Type Badge and Share -->
            <div class="pt-2 flex gap-2">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $release->type === 'album' ? 'bg-[#E67E22]/20 text-[#E67E22]' : 'bg-forest-600/20 text-forest-600' }}">
                    {{ ucfirst($release->type) }}
                </span>
                @if ($release->tracks()->count() > 0)
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-forest-500/20 text-forest-500">
                        {{ $release->tracks()->count() }} canción{{ $release->tracks()->count() !== 1 ? 'es' : '' }}
                    </span>
                @endif

                <!-- Share -->
                <div class="shrink-0 flex items-center justify-end ml-auto">
                    <x-share-buttons 
                        :url="route('releases.show', $release->slug)" 
                        :text="'Te comparto este lanzamiento: ' . $release->title" 
                        :compact="true" 
                    />
                </div>
            </div>

            <!-- Footer: Store Links  -->
            <div class="flex items-center justify-between flex-wrap gap-4 mt-4 pt-2 border-t border-gray-100 dark:border-brand-900/50">
                <!-- Store Links -->
                <div class="flex flex-wrap gap-2">
                    @if ($links->count() > 0)
                        @foreach ($links as $link)
                            <button
                                type="button"
                                onclick="event.preventDefault(); event.stopPropagation(); window.open('{{ $link->url }}', '_blank');"
                                title="{{ $link->store->name }}"
                                class="inline-flex items-center justify-center py-2 rounded-lg group/store cursor-pointer"
                            >
                                <img
                                    src="{{ $link->store->logo }}"
                                    alt="{{ $link->store->name }}"
                                    class="h-5 object-contain"
                                />
                            </button>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</a>
