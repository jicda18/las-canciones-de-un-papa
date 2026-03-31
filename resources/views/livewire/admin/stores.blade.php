<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row items-center justify-between gap-4 rounded-2xl border border-brand-200/50 dark:border-brand-700/50 bg-linear-to-br from-brand-50 to-amber-50 dark:from-brand-900/40 dark:to-amber-900/20 p-8 backdrop-blur-xl">
        <div class="flex flex-col gap-2">
            <flux:heading size="xl" class="text-brand-900 dark:text-amber-50">
                {{ __('Plataformas') }}
            </flux:heading>
            <flux:text class="text-brand-600 dark:text-amber-100/70">
                {{ __('Gestiona las plataformas de streaming y descarga musical') }}
            </flux:text>
        </div>
        <flux:button wire:click="openCreate" variant="primary" icon="plus" class="cursor-pointer! w-full md:w-auto">
            {{ __('Nueva Plataforma') }}
        </flux:button>
    </div>

    <!-- Filtros y Búsqueda -->
    <div class="flex items-center gap-4 bg-white dark:bg-brand-900/40 p-4 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm">
        <div class="w-full max-w-md">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="{{ __('Buscar por nombre de plataforma...') }}" class="w-full" clearable />
        </div>
    </div>

    <!-- Tabla -->
    <div class="bg-white dark:bg-brand-900/40 border border-gray-200 dark:border-gray-800 shadow-sm rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left min-w-[800px]">
                <thead class="bg-gray-50/50 dark:bg-brand-800/20 text-gray-500 dark:text-gray-400 font-medium border-b border-gray-200 dark:border-gray-800 uppercase tracking-wider text-xs">
                    <tr>
                        <th class="px-6 py-4 w-24">{{ __('Posición') }}</th>
                        <th class="px-6 py-4">{{ __('Plataforma') }}</th>
                        <th class="px-6 py-4">{{ __('Perfil Artista / Enlace') }}</th>
                        <th class="px-6 py-4">{{ __('Enlaces') }}</th>
                        <th class="px-8 py-4 text-right">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($stores as $store)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-brand-800/10 transition-colors" wire:key="store-{{ $store->id }}">
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400 font-mono text-xs">
                                #{{ str_pad($store->position, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100">
                                <div class="flex items-center gap-4">
                                    <div class="h-10 w-10 rounded-lg bg-gray-100 dark:bg-brand-800 flex items-center justify-center shrink-0 border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm p-1.5">
                                        @if($store->logo_path)
                                            <img src="{{ $store->logo }}" alt="{{ $store->name }}" class="h-full w-full object-contain" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <flux:icon.building-storefront class="w-5 h-5 text-gray-400 dark:text-gray-500 hidden" />
                                        @else
                                            <flux:icon.building-storefront class="w-5 h-5 text-gray-400 dark:text-gray-500" />
                                        @endif
                                    </div>
                                    <span class="font-bold text-base text-gray-900 dark:text-gray-100">{{ $store->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                @if($store->artist_url)
                                    <a href="{{ $store->artist_url }}" target="_blank" class="flex items-center gap-2 hover:text-brand-500 transition-colors">
                                        <flux:icon.arrow-top-right-on-square class="w-4 h-4 text-brand-500" />
                                        <span>{{ Str::limit(preg_replace('#^https?://#', '', $store->artist_url), 30) }}</span>
                                    </a>
                                @else
                                    <span class="text-gray-400 italic">{{ __('Sin enlace de artista') }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $linkCount = $store->links()->count();
                                @endphp
                                <div class="flex items-center gap-2">
                                    <div class="flex items-center justify-center h-8 w-8 rounded-full {{ $linkCount > 0 ? 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400' : 'bg-gray-100 dark:bg-gray-800 text-gray-400 dark:text-gray-500' }}">
                                        <flux:icon.link class="w-4 h-4" />
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-xs font-bold {{ $linkCount > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-gray-400 dark:text-gray-500' }}">
                                            {{ $linkCount }} {{ $linkCount === 1 ? __('activo') : __('activos') }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-4 text-right">
                                <div class="flex items-center justify-end gap-2 pr-1">
                                    <flux:button
                                        wire:click="openEdit({{ $store->id }})"
                                        size="sm"
                                        variant="ghost"
                                        icon="pencil-square"
                                        class="text-blue-600! dark:text-blue-400 hover:bg-blue-800/10! dark:hover:bg-blue-200/10! transition-all cursor-pointer!"
                                        title="{{ __('Editar') }}"
                                    />
                                    <flux:button
                                        wire:click="confirmDelete({{ $store->id }})"
                                        size="sm"
                                        variant="ghost"
                                        icon="trash"
                                        class="text-red-600! dark:text-red-400 hover:bg-red-800/10! dark:hover:bg-red-200/10! transition-all cursor-pointer!"
                                        title="{{ __('Eliminar') }}"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <flux:icon.building-storefront class="w-12 h-12 mb-4 text-gray-300 dark:text-gray-600" />
                                    <p class="text-lg font-medium">{{ __('No se encontraron plataformas') }}</p>
                                    <p class="text-sm mt-1">{{ __('Agrega las tiendas donde está disponible tu música.') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($stores->hasPages())
            <div class="p-4 border-t border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-brand-900/20">
                {{ $stores->links() }}
            </div>
        @endif
    </div>

    {{-- Create / Edit Modal --}}
    <flux:modal name="store-modal" class="w-full max-w-lg">
        <div class="flex flex-col gap-6">
            <div>
                <flux:heading size="lg">
                    {{ $editingStoreId ? __('Editar Plataforma') : __('Nueva Plataforma') }}
                </flux:heading>
                <flux:text class="mt-1 text-brand-500 dark:text-amber-100/60">
                    {{ $editingStoreId ? __('Actualiza los datos de la plataforma.') : __('Agrega una nueva plataforma musical.') }}
                </flux:text>
            </div>

            <form wire:submit="save" class="flex flex-col gap-4">
                <flux:field>
                    <flux:label>{{ __('Nombre') }}</flux:label>
                    <flux:input
                        wire:model="name"
                        type="text"
                        placeholder="Spotify"
                        id="store-name"
                    />
                    <flux:error name="name" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('URL del Artista') }}</flux:label>
                    <flux:input
                        wire:model="artistUrl"
                        type="url"
                        placeholder="https://open.spotify.com/artist/..."
                        id="store-artist-url"
                    />
                    <flux:error name="artistUrl" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Posición') }}</flux:label>
                    <flux:input
                        wire:model="position"
                        type="number"
                        min="0"
                        id="store-position"
                    />
                    <flux:error name="position" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Logo') }}</flux:label>
                    @if ($existingLogoPath && ! $logoFile)
                        <div class="mb-2 flex items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-lg border border-brand-200/50 dark:border-brand-700/50 bg-white dark:bg-brand-800 p-1.5">
                                <img src="{{ filter_var($existingLogoPath, FILTER_VALIDATE_URL) ? $existingLogoPath : Storage::url($existingLogoPath) }}" alt="Logo actual" class="h-full w-full object-contain">
                            </div>
                            <flux:text size="sm" class="text-brand-500 dark:text-amber-100/60">
                                {{ __('Logo actual. Sube uno nuevo para reemplazarlo.') }}
                            </flux:text>
                        </div>
                    @endif
                    @if ($logoFile)
                        <div class="mb-2 flex items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-lg border border-brand-200/50 dark:border-brand-700/50 bg-white dark:bg-brand-800 p-1.5">
                                <img src="{{ $logoFile->temporaryUrl() }}" alt="Vista previa" class="h-full w-full object-contain">
                            </div>
                            <flux:text size="sm" class="text-amber-600 dark:text-amber-400">
                                {{ __('Vista previa del nuevo logo') }}
                            </flux:text>
                        </div>
                    @endif
                    <flux:input
                        wire:model="logoFile"
                        type="file"
                        accept="image/*"
                        id="store-logo"
                    />
                    <flux:error name="logoFile" />
                </flux:field>

                <div class="flex items-center justify-end gap-3 pt-2 border-t border-brand-200/50 dark:border-brand-700/50">
                    <flux:button type="button" wire:click="closeModal" variant="ghost" class="cursor-pointer!">
                        {{ __('Cancelar') }}
                    </flux:button>
                    <flux:button type="submit" variant="primary" id="store-save-btn" class="cursor-pointer!">
                        {{ $editingStoreId ? __('Actualizar') : __('Crear') }}
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    {{-- Delete Confirmation Modal --}}
    <flux:modal name="delete-confirm-modal" class="w-full max-w-md">
        <div class="flex flex-col gap-6">
            <div class="flex items-start gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30">
                    <flux:icon.exclamation-triangle class="w-6 h-6 text-red-600 dark:text-red-400" />
                </div>
                <div class="flex flex-col gap-1">
                    <flux:heading size="lg">{{ __('Eliminar Plataforma') }}</flux:heading>
                    <flux:text class="text-brand-500 dark:text-amber-100/60">
                        {{ __('¿Estás seguro? Esta acción eliminará la plataforma y todos sus enlaces asociados. No se puede deshacer.') }}
                    </flux:text>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <flux:button type="button" wire:click="cancelDelete" variant="ghost" class="cursor-pointer!">
                    {{ __('Cancelar') }}
                </flux:button>
                <flux:button
                    wire:click="delete"
                    variant="danger"
                    id="confirm-delete-btn"
                    class="cursor-pointer!"
                >
                    {{ __('Eliminar') }}
                </flux:button>
            </div>
        </div>
    </flux:modal>
</div>
