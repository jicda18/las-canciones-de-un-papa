<div class="space-y-8">
    <!-- Tracks List -->
    <div class="space-y-4">
        @forelse ($tracks as $track)
            <div class="group cursor-pointer p-4 rounded-lg bg-white/50 dark:bg-brand-950/50 hover:bg-white/80 dark:hover:bg-brand-950/80 transition-colors border border-gray-200 dark:border-gray-700">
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

                    <!-- Action Button -->
                    <a
                        href="@if($track->release) #releases/@endif"
                        class="px-4 py-2 rounded-lg bg-[#E67E22] hover:bg-[#d97f1a] text-white text-sm font-semibold transition-colors shrink-0"
                    >
                        Escuchar
                    </a>
                </div>
            </div>
        @empty
            <div class="text-center py-20">
                <svg class="w-20 h-20 mx-auto text-[#E67E22]/30 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                </svg>
                <h3 class="text-2xl font-bold text-ink-900 dark:text-[#f0ede9] mb-2">
                    No hay canciones
                </h3>
                <p class="text-forest-500 dark:text-[#c5bfb5]">
                    Pronto tendremos nuevas canciones para compartir contigo.
                </p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if ($tracks->total() > 0)
        <div class="flex items-center justify-between py-8 px-4 md:px-6">
            <!-- Previous Button -->
            @if (!$tracks->onFirstPage())
                <button wire:click="previousPage" class="px-6 py-2 rounded-lg bg-[#E67E22] hover:bg-[#d97f1a] text-white text-sm font-semibold transition-colors">
                    ← Anterior
                </button>
            @endif

            <!-- Page Info -->
            <div class="text-center text-sm text-forest-500 dark:text-[#c5bfb5]">
                <p>Página <span class="font-semibold">{{ $tracks->currentPage() }}</span> de <span class="font-semibold">{{ $tracks->lastPage() }}</span></p>
            </div>

            <!-- Next Button -->
            @if ($tracks->hasMorePages())
                <button wire:click="nextPage" class="px-6 py-2 rounded-lg bg-[#E67E22] hover:bg-[#d97f1a] text-white text-sm font-semibold transition-colors">
                    Siguiente →
                </button>
            @endif
        </div>
    @endif
</div>
