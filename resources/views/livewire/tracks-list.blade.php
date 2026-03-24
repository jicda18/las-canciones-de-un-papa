<div class="space-y-8">
    <!-- Tracks List -->
    <div class="space-y-4">
        @forelse ($tracks as $track)
            <x-track-card :track="$track" />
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
