<x-layouts::app :title="__('Panel')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        <!-- Header Welcome Section -->
        <div class="rounded-2xl border border-brand-200/50 dark:border-brand-700/50 bg-linear-to-br from-brand-50 to-amber-50 dark:from-brand-900/40 dark:to-amber-900/20 p-8 backdrop-blur-xl">
            <div class="flex flex-col gap-2">
                <flux:heading size="xl" class="text-brand-900 dark:text-amber-50">
                    {{ __('¡Bienvenido, :name!', ['name' => auth()->user()?->name ?? '']) }}
                </flux:heading>
                <flux:text class="text-brand-600 dark:text-amber-100/70">
                    {{ __('Resumen de tu panel musical') }}
                </flux:text>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <!-- Releases Stat -->
            <div class="group rounded-xl border border-brand-200/50 dark:border-brand-700/50 bg-white/50 dark:bg-brand-900/30 backdrop-blur-sm p-6 transition-all duration-300 hover:shadow-lg hover:shadow-brand-500/10 hover:border-brand-300 dark:hover:border-brand-600">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex flex-col gap-1">
                        <flux:text size="sm" class="text-brand-600 dark:text-amber-300/70 font-medium">
                            {{ __('Lanzamientos') }}
                        </flux:text>
                        <div class="text-3xl font-bold text-brand-900 dark:text-amber-50">
                            {{ \App\Models\Release::count() }}
                        </div>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-linear-to-br from-brand-100 to-amber-100 dark:from-brand-700/40 dark:to-amber-700/40 text-brand-600 dark:text-amber-300 transition-transform duration-300 group-hover:scale-110">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Tracks Stat -->
            <div class="group rounded-xl border border-brand-200/50 dark:border-brand-700/50 bg-white/50 dark:bg-brand-900/30 backdrop-blur-sm p-6 transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/10 hover:border-amber-300 dark:hover:border-amber-600">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex flex-col gap-1">
                        <flux:text size="sm" class="text-brand-600 dark:text-amber-300/70 font-medium">
                            {{ __('Canciones') }}
                        </flux:text>
                        <div class="text-3xl font-bold text-brand-900 dark:text-amber-50">
                            {{ \App\Models\Track::count() }}
                        </div>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-linear-to-br from-amber-100 to-amber-100 dark:from-amber-700/40 dark:to-amber-600/40 text-amber-600 dark:text-amber-300 transition-transform duration-300 group-hover:scale-110">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Stores Stat -->
            <div class="group rounded-xl border border-brand-200/50 dark:border-brand-700/50 bg-white/50 dark:bg-brand-900/30 backdrop-blur-sm p-6 transition-all duration-300 hover:shadow-lg hover:shadow-forest-500/10 hover:border-forest-300 dark:hover:border-forest-600">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex flex-col gap-1">
                        <flux:text size="sm" class="text-brand-600 dark:text-amber-300/70 font-medium">
                            {{ __('Plataformas') }}
                        </flux:text>
                        <div class="text-3xl font-bold text-brand-900 dark:text-amber-50">
                            {{ \App\Models\Store::count() }}
                        </div>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-linear-to-br from-forest-100 to-forest-100 dark:from-forest-700/40 dark:to-forest-600/40 text-forest-600 dark:text-forest-300 transition-transform duration-300 group-hover:scale-110">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Links Stat -->
            <div class="group rounded-xl border border-brand-200/50 dark:border-brand-700/50 bg-white/50 dark:bg-brand-900/30 backdrop-blur-sm p-6 transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/10 hover:border-amber-300 dark:hover:border-amber-600">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex flex-col gap-1">
                        <flux:text size="sm" class="text-brand-600 dark:text-amber-300/70 font-medium">
                            {{ __('Enlaces') }}
                        </flux:text>
                        <div class="text-3xl font-bold text-brand-900 dark:text-amber-50">
                            {{ \App\Models\Link::count() }}
                        </div>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-linear-to-br from-amber-100 to-orange-100 dark:from-orange-700/40 dark:to-orange-600/40 text-orange-600 dark:text-orange-300 transition-transform duration-300 group-hover:scale-110">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.658 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Content Section -->
        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Recent Releases -->
            <div class="col-span-2 rounded-2xl border border-brand-200/50 dark:border-brand-700/50 bg-white/50 dark:bg-brand-900/30 backdrop-blur-sm overflow-hidden">
                <div class="border-b border-brand-200/50 dark:border-brand-700/50 px-8 py-6">
                    <div class="flex items-center justify-between gap-4">
                        <flux:heading size="lg" class="text-brand-900 dark:text-amber-50">
                            {{ __('Últimos Lanzamientos') }}
                        </flux:heading>
                        {{-- <flux:link href="{{ route('releases.index') }}" wire:navigate class="text-sm font-semibold text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 transition-colors"> --}}
                        <flux:link wire:navigate class="text-sm font-semibold text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 transition-colors">
                            {{ __('Ver todos') }} →
                        </flux:link>
                    </div>
                </div>
                <div class="divide-y divide-brand-200/50 dark:divide-brand-700/50">
                    @forelse(\App\Models\Release::latest('release_date')->limit(3)->get() as $release)
                        <div class="flex items-center gap-4 p-6 hover:bg-brand-50/50 dark:hover:bg-brand-800/30 transition-colors">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-lg bg-linear-to-br from-brand-100 to-amber-100 dark:from-brand-700/40 dark:to-amber-700/40">
                                @if ($release->cover_path)
                                    <img src="{{ $release->cover }}" alt="{{ $release->title }}" class="h-full w-full object-cover rounded-lg">
                                @else
                                    <svg class="w-8 h-8 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                                    </svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-brand-900 dark:text-amber-50 truncate">
                                    {{ $release->title }}
                                </h3>
                                <p class="text-sm text-brand-600 dark:text-amber-100/70">
                                    {{ $release->release_date?->translatedFormat('d M, Y') }}
                                </p>
                            </div>
                            <flux:badge size="sm" color="amber" class="font-medium">
                                {{ $release->tracks_count ?? $release->tracks()->count() }} {{ __('canciones') }}
                            </flux:badge>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center gap-3 p-12 text-center">
                            <svg class="w-12 h-12 text-brand-300 dark:text-brand-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                            </svg>
                            <p class="text-sm text-brand-600 dark:text-amber-100/70">
                                {{ __('Aún no hay lanzamientos') }}
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="rounded-2xl border border-brand-200/50 dark:border-brand-700/50 bg-white/50 dark:bg-brand-900/30 backdrop-blur-sm overflow-hidden">
                <div class="border-b border-brand-200/50 dark:border-brand-700/50 px-8 py-6">
                    <flux:heading size="lg" class="text-brand-900 dark:text-amber-50">
                        {{ __('Acciones Rápidas') }}
                    </flux:heading>
                </div>
                <div class="flex flex-col gap-3 p-6 h-[calc(100%-(var(--spacing)*12)-(var(--text-base)*1.5))]">
                    {{-- <flux:link href="{{ route('releases.create') }}" wire:navigate class="flex items-center gap-3 rounded-lg border border-amber-200/50 dark:border-amber-700/50 bg-amber-50/50 dark:bg-amber-900/20 px-4 py-3 font-medium text-amber-700 dark:text-amber-200 transition-all hover:border-amber-300 dark:hover:border-amber-600 hover:shadow-md"> --}}
                    <flux:link wire:navigate class="flex! items-center gap-3 rounded-lg border border-amber-200/50 dark:border-amber-700/50 bg-amber-50/50 dark:bg-amber-900/20 px-4 py-3 font-medium text-amber-700 dark:text-amber-200 transition-all hover:border-amber-300 dark:hover:border-amber-600 hover:shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        {{ __('Nuevo Lanzamiento') }}
                    </flux:link>
                    {{-- <flux:link href="{{ route('tracks.create') }}" wire:navigate class="flex items-center gap-3 rounded-lg border border-brand-200/50 dark:border-brand-700/50 bg-brand-50/50 dark:bg-brand-900/20 px-4 py-3 font-medium text-brand-700 dark:text-brand-200 transition-all hover:border-brand-300 dark:hover:border-brand-600 hover:shadow-md"> --}}
                    <flux:link wire:navigate class="flex! items-center gap-3 rounded-lg border border-brand-200/50 dark:border-brand-700/50 bg-brand-50/50 dark:bg-brand-900/20 px-4 py-3 font-medium text-brand-700 dark:text-brand-200 transition-all hover:border-brand-300 dark:hover:border-brand-600 hover:shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        {{ __('Nueva Canción') }}
                    </flux:link>
                    {{-- <flux:link href="{{ route('stores.index') }}" wire:navigate class="flex items-center gap-3 rounded-lg border border-forest-200/50 dark:border-forest-700/50 bg-forest-50/50 dark:bg-forest-900/20 px-4 py-3 font-medium text-forest-700 dark:text-forest-200 transition-all hover:border-forest-300 dark:hover:border-forest-600 hover:shadow-md"> --}}
                    <flux:link href="{{ route('admin.stores') }}" wire:navigate class="flex! items-center gap-3 rounded-lg border border-forest-200/50 dark:border-forest-700/50 bg-forest-50/50 dark:bg-forest-900/20 px-4 py-3 font-medium text-forest-700 dark:text-forest-200 transition-all hover:border-forest-300 dark:hover:border-forest-600 hover:shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        {{ __('Gestionar Plataformas') }}
                    </flux:link>

                    <flux:button href="{{ route('profile.edit') }}" wire:navigate class="w-full gap-2 bg-linear-to-r from-brand-600 to-amber-600 hover:from-brand-700 hover:to-amber-700 dark:from-amber-600 dark:to-amber-500 dark:hover:from-amber-500 dark:hover:to-amber-400 font-medium mt-auto">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        {{ __('Configuración') }}
                    </flux:button>
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
