<?php

use Livewire\Component;

new class extends Component
{
    public $track;

    public function mount($track)
    {
        $this->track = $track;
        // Eager load links with store relationship
        $this->track->load(['links.store' => fn ($query) => $query->orderBy('position')]);
    }
};
?>

<a
    href="@if($track->release) {{ route('tracks.show', $track->slug) }} @else '#' @endif"
    class="group cursor-pointer p-4 rounded-lg bg-white/50 dark:bg-brand-950/50 hover:bg-white/80 dark:hover:bg-brand-950/80 transition-colors border border-gray-200 dark:border-gray-700 block"
>
    <div class="flex gap-2">
        <!-- Cover Thumbnail -->
        <div class="w-16 rounded-lg overflow-hidden shrink-0">
            <img
                src="{{ $track->cover ?? $track->release?->cover ?? asset('placeholder.png') }}"
                alt="{{ $track->title }}"
                class="w-full h-full object-cover"
            />
        </div>

        <div class="flex flex-col gap-4 grow max-w-[calc(100%-var(--spacing)*16)]">
            <!-- Track Header -->
            <div class="flex justify-between items-center gap-4">
                <!-- Track Info -->
                <div class="grow min-w-0">
                    <div class="flex items-center gap-2">
                        <h3 class="text-lg font-bold text-ink-900 dark:text-[#f0ede9] group-hover:text-[#E67E22] transition-colors truncate">
                            {{ $track->title }}
                        </h3>
                        @if ($track->release && $track->release->release_date > now())
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-brand-900/10 dark:bg-brand-100/10 text-brand-900 dark:text-brand-100 shrink-0">
                                Próximamente
                            </span>
                        @endif
                    </div>
                    @if ($track->release)
                        <p class="text-sm text-forest-500 dark:text-[#c5bfb5]">
                            del álbum <span class="font-semibold">{{ $track->release->title }}</span>
                        </p>
                    @endif
                    <p class="text-xs text-forest-500 dark:text-[#c5bfb5] mt-1">
                        {{ $track->created_at->format('d M Y') }}
                    </p>
                </div>

                <!-- Mobile Navigation Indicator -->
                <div class="shrink-0 text-gray-400 dark:text-gray-500 group-hover:text-[#E67E22] transition-colors lg:hidden flex items-center">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </div>

            <!-- Footer: Store Links & Share -->
            <div class="flex items-center justify-between flex-wrap gap-4 mt-2">
                <!-- Store Links -->
                <div class="flex gap-2 flex-wrap">
                    @if ($track->links->isNotEmpty())
                        @foreach ($track->links->sortBy('position') as $link)
                            @if ($link->store)
                                <button
                                    type="button"
                                    onclick="event.stopPropagation(); window.open('{{ $link->url }}', '_blank');"
                                    class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-white/60 dark:bg-brand-900/60 hover:bg-white/80 dark:hover:bg-brand-900/80 transition-colors border border-gray-200 dark:border-gray-700 cursor-pointer"
                                    title="{{ $link->store->name }}"
                                >
                                    <img
                                        src="{{ $link->store->logo }}"
                                        alt="{{ $link->store->name }}"
                                        class="h-5 object-contain"
                                    />
                                </button>
                            @endif
                        @endforeach
                    @endif
                </div>

                <!-- Share -->
                <div class="shrink-0 flex items-center justify-end ml-auto">
                    <x-share-buttons 
                        :url="$track->release ? route('tracks.show', $track->slug) : url('/')" 
                        :text="'Te comparto esta canción: ' . $track->title" 
                        :compact="true" 
                    />
                </div>
            </div>
        </div>
    </div>
</a>
