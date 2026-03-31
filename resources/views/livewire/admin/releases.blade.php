<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row items-center justify-between gap-4 rounded-2xl border border-brand-200/50 dark:border-brand-700/50 bg-linear-to-br from-brand-50 to-amber-50 dark:from-brand-900/40 dark:to-amber-900/20 p-8 backdrop-blur-xl">
        <div class="flex flex-col gap-2">
            <flux:heading size="xl" class="text-brand-900 dark:text-amber-50">
                {{ __('Lanzamientos') }}
            </flux:heading>
            <flux:text class="text-brand-600 dark:text-amber-100/70">
                {{ __('Gestiona tus discografía, álbumes, EPs y sencillos') }}
            </flux:text>
        </div>
        <flux:button wire:click="openCreate" variant="primary" icon="plus" class="cursor-pointer! w-full md:w-auto">
            {{ __('Nuevo Lanzamiento') }}
        </flux:button>
    </div>

    <!-- Filtros y Búsqueda -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white dark:bg-brand-900/40 p-4 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm">
        <div class="w-full md:max-w-md">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="{{ __('Buscar por título de lanzamiento...') }}" class="w-full" clearable />
        </div>
        <div class="w-full md:w-auto flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider min-w-12">{{ __('Desde') }}</span>
                <flux:input type="date" wire:model.live="dateFrom" class="w-full" clearable />
            </div>
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider min-w-12">{{ __('Hasta') }}</span>
                <flux:input type="date" wire:model.live="dateTo" class="w-full" clearable />
            </div>
        </div>
    </div>

    <!-- Tabla -->
    <div class="bg-white dark:bg-brand-900/40 border border-gray-200 dark:border-gray-800 shadow-sm rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left min-w-[1000px]">
                <thead class="bg-gray-50/50 dark:bg-brand-800/20 text-gray-500 dark:text-gray-400 font-medium border-b border-gray-200 dark:border-gray-800 uppercase tracking-wider text-xs">
                    <tr>
                        <th class="px-6 py-4">{{ __('Lanzamiento') }}</th>
                        <th class="px-6 py-4">{{ __('Fecha') }}</th>
                        <th class="px-6 py-4">{{ __('Smart Link') }}</th>
                        <th class="px-6 py-4">{{ __('Canciones') }}</th>
                        <th class="px-6 py-4">{{ __('Enlaces') }}</th>
                        <th class="px-8 py-4 text-right">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($releases as $release)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-brand-800/10 transition-colors" wire:key="release-{{ $release->id }}">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100">
                                <div class="flex items-center gap-4">
                                    <div class="h-12 w-12 rounded-lg bg-gray-100 dark:bg-brand-800 flex items-center justify-center shrink-0 border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm">
                                        @if($release->cover_path)
                                            <img src="{{ $release->cover }}" alt="{{ $release->title }}" class="h-full w-full object-cover">
                                        @else
                                            <flux:icon.musical-note class="w-6 h-6 text-gray-400 dark:text-gray-500" />
                                        @endif
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-bold text-base text-gray-900 dark:text-gray-100">{{ $release->title }}</span>
                                        <span class="text-xs text-brand-600 dark:text-brand-400 font-medium uppercase tracking-widest mt-0.5">
                                            {{ $release->type === 'album' ? __('Álbum') : __('Sencillo') }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                <div class="flex flex-col">
                                    <span class="font-semibold">{{ $release->release_date?->translatedFormat('d M, Y') }}</span>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $release->release_date?->isFuture() ? __('Próximamente') : __('Lanzado') }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                @if($release->smart_link_url)
                                    <a href="{{ $release->smart_link_url }}" target="_blank" class="flex items-center gap-2 hover:text-brand-500 transition-colors">
                                        <flux:icon.arrow-top-right-on-square class="w-4 h-4 text-brand-500" />
                                        <span>{{ Str::limit(preg_replace('#^https?://#', '', $release->smart_link_url), 30) }}</span>
                                    </a>
                                @else
                                    <span class="text-gray-400 italic">{{ __('Sin enlace') }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-gray-900 dark:text-white">{{ $release->tracks()->count() }}</span>
                                    <span class="text-xs text-gray-500">{{ __('Tracks') }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $linkCount = $release->links()->count();
                                @endphp
                                <div class="flex items-center gap-2 cursor-pointer group" wire:click="$dispatch('open-links-manager', { id: {{ $release->id }}, type: 'Release' })">
                                    <div class="flex items-center justify-center h-8 w-8 rounded-full {{ $linkCount > 0 ? 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400' : 'bg-gray-100 dark:bg-gray-800 text-gray-400 dark:text-gray-500' }} group-hover:scale-110 transition-transform">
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
                                        wire:click="$dispatch('open-links-manager', { id: {{ $release->id }}, type: 'Release' })"
                                        size="sm"
                                        variant="ghost"
                                        icon="link"
                                        class="text-emerald-600! dark:text-emerald-400 hover:bg-emerald-800/10! dark:hover:bg-emerald-200/10! transition-all cursor-pointer!"
                                        title="{{ __('Administrar links') }}"
                                    />
                                    <flux:button
                                        wire:click="openEdit({{ $release->id }})"
                                        size="sm"
                                        variant="ghost"
                                        icon="pencil-square"
                                        class="text-blue-600! dark:text-blue-400 hover:bg-blue-800/10! dark:hover:bg-blue-200/10! transition-all cursor-pointer!"
                                        title="{{ __('Editar') }}"
                                    />
                                    <flux:button
                                        wire:click="confirmDelete({{ $release->id }})"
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
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <flux:icon.rectangle-stack class="w-12 h-12 mb-4 text-gray-300 dark:text-gray-600" />
                                    <p class="text-lg font-medium">{{ __('No se encontraron lanzamientos') }}</p>
                                    <p class="text-sm mt-1">{{ __('Agrega tu primer álbum o sencillo para empezar a gestionar tu catálogo.') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($releases->hasPages())
            <div class="p-4 border-t border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-brand-900/20">
                {{ $releases->links() }}
            </div>
        @endif
    </div>

    {{-- Create / Edit Modal --}}
    <flux:modal name="release-modal" class="w-full max-w-lg" id="release-modal">
        <div class="flex flex-col gap-6">
            <div>
                <flux:heading size="lg">
                    {{ $editingReleaseId ? __('Editar Lanzamiento') : __('Nuevo Lanzamiento') }}
                </flux:heading>
                <flux:text class="mt-1 text-brand-500 dark:text-amber-100/60">
                    {{ $editingReleaseId ? __('Actualiza los detalles del lanzamiento.') : __('Agrega un nuevo álbum o sencillo a tu discografía.') }}
                </flux:text>
            </div>

            <form wire:submit="save" class="flex flex-col gap-4">
                <flux:field>
                    <flux:label>{{ __('Título') }}</flux:label>
                    <flux:input
                        wire:model="title"
                        type="text"
                        required
                        placeholder="Ej. El Lado Oscuro de la Luna"
                        id="release-title"
                    />
                    <flux:error name="title" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Slug (opcional)') }}</flux:label>
                    <flux:input
                        wire:model="slug"
                        type="text"
                        placeholder="Dejar en blanco para auto-generar"
                        id="release-slug"
                    />
                    <flux:error name="slug" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Fecha de Lanzamiento') }}</flux:label>
                    <flux:input
                        wire:model="release_date"
                        type="date"
                        required
                        id="release-date"
                    />
                    <flux:error name="release_date" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Smart Link (URL)') }}</flux:label>
                    <flux:input
                        wire:model="smart_link_url"
                        type="url"
                        placeholder="https://linktr.ee/..."
                        id="release-smart-link"
                    />
                    <flux:error name="smart_link_url" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Descripción / Reseña') }}</flux:label>
                    <flux:textarea
                        wire:model="description"
                        rows="3"
                        placeholder="Cuenta la historia detrás de la música..."
                        id="release-description"
                    />
                    <flux:error name="description" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Portada (Artwork)') }}</flux:label>
                    @if ($existingCoverPath && ! $coverFile)
                        <div class="mb-2 flex items-center gap-3">
                            <div class="flex h-16 w-16 items-center justify-center rounded-lg border border-brand-200/50 dark:border-brand-700/50 bg-white dark:bg-brand-800 overflow-hidden">
                                <img src="{{ filter_var($existingCoverPath, FILTER_VALIDATE_URL) ? $existingCoverPath : Storage::url($existingCoverPath) }}" alt="Portada actual" class="h-full w-full object-cover">
                            </div>
                            <flux:text size="sm" class="text-brand-500 dark:text-amber-100/60">
                                {{ __('Portada actual.') }}
                            </flux:text>
                        </div>
                    @endif
                    @if ($coverFile)
                        <div class="mb-2 flex items-center gap-3">
                            <div class="flex h-16 w-16 items-center justify-center rounded-lg border border-brand-200/50 dark:border-brand-700/50 bg-white dark:bg-brand-800 overflow-hidden">
                                <img src="{{ $coverFile->temporaryUrl() }}" alt="Vista previa" class="h-full w-full object-cover">
                            </div>
                            <flux:text size="sm" class="text-amber-600 dark:text-amber-400">
                                {{ __('Vista previa nueva portada') }}
                            </flux:text>
                        </div>
                    @endif
                    <flux:input
                        wire:model="coverFile"
                        type="file"
                        accept="image/*"
                        id="release-cover"
                    />
                    <flux:error name="coverFile" />
                </flux:field>

                <div class="flex items-center justify-end gap-3 pt-2 border-t border-brand-200/50 dark:border-brand-700/50">
                    <flux:button type="button" wire:click="closeModal" variant="ghost" class="cursor-pointer!">
                        {{ __('Cancelar') }}
                    </flux:button>
                    <flux:button type="submit" variant="primary" id="release-save-btn" class="cursor-pointer!">
                        {{ $editingReleaseId ? __('Actualizar') : __('Guardar') }}
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    {{-- Delete Confirmation Modal --}}
    <flux:modal name="delete-confirm-modal" class="w-full max-w-md" id="delete-release-modal">
        <div class="flex flex-col gap-6">
            <div class="flex items-start gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30">
                    <flux:icon.exclamation-triangle class="w-6 h-6 text-red-600 dark:text-red-400" />
                </div>
                <div class="flex flex-col gap-1">
                    <flux:heading size="lg">{{ __('Eliminar Lanzamiento') }}</flux:heading>
                    <flux:text class="text-brand-500 dark:text-amber-100/60">
                        {{ __('¿Estás seguro? Esta acción eliminará el lanzamiento. Todas las canciones asociadas podrían quedar huérfanas o ser eliminadas en cascada dependieno de la configuración. No se puede deshacer.') }}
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

    {{-- Link Manager Modal --}}
    <livewire:admin.links-manager />
</div>
