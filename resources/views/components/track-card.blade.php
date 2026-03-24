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
    href="@if($track->release) {{ route('releases.tracks.show', [$track->release->slug, $track->slug]) }} @else '#' @endif"
    class="group cursor-pointer p-4 rounded-lg bg-white/50 dark:bg-brand-950/50 hover:bg-white/80 dark:hover:bg-brand-950/80 transition-colors border border-gray-200 dark:border-gray-700 block"
>
    <div class="flex flex-col gap-4">
        <!-- Track Header -->
        <div class="flex items-center gap-4">
            <!-- Cover Thumbnail -->
            <div class="w-16 h-16 rounded-lg overflow-hidden shrink-0">
                <img
                    src="{{ $track->release?->cover ?? asset('placeholder.png') }}"
                    alt="{{ $track->title }}"
                    class="w-full h-full object-cover"
                />
            </div>

            <!-- Track Info -->
            <div class="grow min-w-0">
                <h3 class="text-lg font-bold text-ink-900 dark:text-[#f0ede9] group-hover:text-[#E67E22] transition-colors truncate">
                    {{ $track->title }}
                </h3>
                @if ($track->release)
                    <p class="text-sm text-forest-500 dark:text-[#c5bfb5]">
                        del álbum <span class="font-semibold">{{ $track->release->title }}</span>
                    </p>
                @endif
                <p class="text-xs text-forest-500 dark:text-[#c5bfb5] mt-1">
                    {{ $track->created_at->format('d M Y') }}
                </p>
            </div>

            <!-- More Info Button -->
            <div class="px-4 py-2 rounded-lg bg-[#E67E22] hover:bg-[#d97f1a] text-white text-sm font-semibold transition-colors shrink-0">
                Más info
            </div>
        </div>

        <!-- Store Links -->
        @if ($track->links->isNotEmpty())
            <div class="flex gap-2 flex-wrap">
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
                                class="w-4 h-4 object-contain"
                            />
                            <span class="text-xs font-medium text-ink-900 dark:text-[#f0ede9]">
                                {{ $link->store->name }}
                            </span>
                        </button>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</a>
