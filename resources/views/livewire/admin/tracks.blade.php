<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row items-center justify-between gap-4 rounded-2xl border border-brand-200/50 dark:border-brand-700/50 bg-linear-to-br from-brand-50 to-amber-50 dark:from-brand-900/40 dark:to-amber-900/20 p-8 backdrop-blur-xl">
        <div class="flex flex-col gap-2">
            <flux:heading size="xl" class="text-brand-900 dark:text-amber-50">
                {{ __('Canciones') }}
            </flux:heading>
            <flux:text class="text-brand-600 dark:text-amber-100/70">
                {{ __('Gestiona tus canciones, carátulas y sus enlaces de streaming') }}
            </flux:text>
        </div>
        <flux:button wire:click="openCreate" variant="primary" icon="plus" class="cursor-pointer! w-full md:w-auto">
            {{ __('Nueva Canción') }}
        </flux:button>
    </div>

    <!-- Filtros y Búsqueda -->
    <div class="flex flex-col sm:flex-row items-center gap-4 bg-white dark:bg-brand-900/40 p-4 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm">
        <div class="w-full sm:max-w-md">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="{{ __('Buscar por título de canción...') }}" class="w-full" clearable />
        </div>

        <div class="w-full sm:w-64">
            <flux:select wire:model.live="release_id" placeholder="{{ __('Todos los lanzamientos') }}" clearable>
                <flux:select.option value="">{{ __('Todos los lanzamientos') }}</flux:select.option>
                @foreach($releases as $release)
                    <flux:select.option value="{{ $release->id }}">{{ $release->title }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
    </div>

    <!-- Tabla -->
    <div class="bg-white dark:bg-brand-900/40 border border-gray-200 dark:border-gray-800 shadow-sm rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50/50 dark:bg-brand-800/20 text-gray-500 dark:text-gray-400 font-medium border-b border-gray-200 dark:border-gray-800 uppercase tracking-wider text-xs">
                    <tr>
                        <th class="px-6 py-4">{{ __('Canción') }}</th>
                        <th class="px-6 py-4">{{ __('Lanzamiento') }}</th>
                        <th class="px-6 py-4">{{ __('Slug') }}</th>
                        <th class="px-6 py-4">{{ __('Duración') }}</th>
                        <th class="px-6 py-4">{{ __('Enlaces') }}</th>
                        <th class="px-8 py-4 text-right">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($tracks as $track)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-brand-800/10 transition-colors" wire:key="track-{{ $track->id }}">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100">
                                <div class="flex items-center gap-4">
                                    <div class="h-12 w-12 rounded-lg bg-gray-100 dark:bg-brand-800 flex items-center justify-center shrink-0 border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm">
                                        @if($track->cover_path)
                                            <img src="{{ $track->cover }}" alt="{{ $track->title }}" class="h-full w-full object-cover">
                                        @elseif($track->release && $track->release->cover_path)
                                            <img src="{{ $track->release->cover }}" alt="{{ $track->release->title }}" class="h-full w-full object-cover">
                                        @else
                                            <flux:icon.musical-note class="w-6 h-6 text-gray-400 dark:text-gray-500" />
                                        @endif
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-bold text-base text-gray-900 dark:text-gray-100">{{ $track->title }}</span>
                                        @if($track->position)
                                            <span class="text-xs text-gray-500 dark:text-gray-400">Pista {{ $track->position }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                @if($track->release)
                                    <div class="flex items-center gap-2">
                                        <flux:icon.rectangle-stack class="w-4 h-4 text-brand-500" />
                                        <span class="font-semibold">{{ $track->release->title }}</span>
                                    </div>
                                @else
                                    <span class="text-gray-400 italic">{{ __('Sin lanzamiento') }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-gray-500 dark:text-gray-400">
                                {{ $track->slug }}
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                @if($track->duration)
                                    {{ $track->durationFormatted }} <span class="text-xs text-gray-400">({{ $track->duration }}s)</span>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $linkCount = $track->links()->count();
                                @endphp
                                <div class="flex items-center gap-2 cursor-pointer group" wire:click="$dispatch('open-links-manager', { id: {{ $track->id }}, type: 'Track' })">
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
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-2 pr-1">
                                    <flux:button
                                        wire:click="$dispatch('open-links-manager', { id: {{ $track->id }}, type: 'Track' })"
                                        size="sm"
                                        variant="ghost"
                                        icon="link"
                                        class="text-emerald-600! dark:text-emerald-400 hover:bg-emerald-800/10! dark:hover:bg-emerald-200/10! transition-all cursor-pointer!"
                                        title="{{ __('Administrar links') }}"
                                    />
                                    <flux:button
                                        wire:click="openEdit({{ $track->id }})"
                                        size="sm"
                                        variant="ghost"
                                        icon="pencil-square"
                                        class="text-blue-600! dark:text-blue-400 hover:bg-blue-800/10! dark:hover:bg-blue-200/10! transition-all cursor-pointer!"
                                        title="{{ __('Editar') }}"
                                    />
                                    <flux:button
                                        wire:click="confirmDelete({{ $track->id }})"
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
                                    <flux:icon.musical-note class="w-12 h-12 mb-4 text-gray-300 dark:text-gray-600" />
                                    <p class="text-lg font-medium">{{ __('No se encontraron canciones') }}</p>
                                    <p class="text-sm mt-1">{{ __('Agrega una nueva canción para empezar a gestionar tu catálogo.') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tracks->hasPages())
            <div class="p-4 border-t border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-brand-900/20">
                {{ $tracks->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Formulario -->
    <flux:modal name="track-modal" class="w-full max-w-2xl" wire:close="closeModal">
        <form wire:submit="save" class="flex flex-col gap-6">
            <div>
                <flux:heading size="lg">{{ $editingTrackId ? __('Editar Canción') : __('Añadir Nueva Canción') }}</flux:heading>
                <flux:text>{{ __('Ingresa los detalles básicos y la carátula de la canción.') }}</flux:text>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Columna Izquierda: Detalles Básicos -->
                <div class="space-y-5">
                    <flux:field>
                        <flux:label>{{ __('Lanzamiento') }}</flux:label>
                        <flux:select wire:model="release_id" placeholder="Selecciona el lanzamiento..." required>
                            @foreach($releases as $release)
                                <flux:select.option value="{{ $release->id }}">{{ $release->title }}</flux:select.option>
                            @endforeach
                        </flux:select>
                        <flux:error name="release_id" />
                    </flux:field>

                    <flux:field>
                        <flux:label>{{ __('Título de la Canción') }}</flux:label>
                        <flux:input wire:model="title" placeholder="Ej. El Viaje del Héroe" required />
                        <flux:error name="title" />
                    </flux:field>

                    <flux:field>
                        <flux:label>{{ __('Slug (Opcional)') }}</flux:label>
                        <flux:input wire:model="slug" placeholder="Ej. el-viaje-del-heroe" />
                        <flux:error name="slug" />
                        <flux:description class="text-xs">{{ __('Si se deja en blanco, se generará automáticamente a partir del título.') }}</flux:description>
                    </flux:field>

                    <div class="grid grid-cols-2 gap-4">
                        <flux:field>
                            <flux:label>{{ __('Posición') }}</flux:label>
                            <flux:input wire:model="position" type="number" placeholder="Ej. 1" />
                            <flux:error name="position" />
                            <flux:description class="text-xs">{{ __('Nº de pista') }}</flux:description>
                        </flux:field>
                        <flux:field>
                            <flux:label>{{ __('Duración (segs)') }}</flux:label>
                            <flux:input wire:model="duration" type="number" placeholder="Ej. 215" />
                            <flux:error name="duration" />
                        </flux:field>
                    </div>

                    <flux:field>
                        <flux:label>{{ __('Descripción / Biografía') }}</flux:label>
                        <flux:textarea wire:model="description" rows="3" placeholder="Descripción sobre la canción..." />
                        <flux:error name="description" />
                    </flux:field>
                </div>

                <!-- Columna Derecha: Cover -->
                <div class="space-y-4">
                    <flux:field>
                        <flux:label>{{ __('Carátula (Opcional)') }}</flux:label>

                        <div class="mt-2 flex items-center justify-center w-full">
                            <label for="cover-upload" class="flex flex-col items-center justify-center w-full h-64 border-2 border-brand-300 border-dashed rounded-xl cursor-pointer bg-brand-50 hover:bg-brand-100 dark:border-brand-700 dark:bg-brand-900/50 dark:hover:bg-brand-800 transition-colors overflow-hidden relative group">

                                {{-- Preview de imagen existente si no hay nueva subida --}}
                                @if($existingCoverPath && !$coverFile && filter_var($existingCoverPath, FILTER_VALIDATE_URL))
                                    <div class="absolute inset-0 w-full h-full">
                                        <img src="{{ $existingCoverPath }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <span class="text-white font-medium flex items-center gap-2"><flux:icon.arrow-up-tray class="w-5 h-5"/> {{ __('Cambiar imagen') }}</span>
                                        </div>
                                    </div>
                                @elseif($existingCoverPath && !$coverFile)
                                    <div class="absolute inset-0 w-full h-full">
                                        <img src="{{ Storage::url($existingCoverPath) }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <span class="text-white font-medium flex items-center gap-2"><flux:icon.arrow-up-tray class="w-5 h-5"/> {{ __('Cambiar imagen') }}</span>
                                        </div>
                                    </div>
                                @endif

                                {{-- Preview de nueva imagen subida --}}
                                @if($coverFile)
                                    <div class="absolute inset-0 w-full h-full">
                                        <img src="{{ $coverFile->temporaryUrl() }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-black/50 flex flex-col items-center justify-center transition-opacity opacity-0 group-hover:opacity-100">
                                             <span class="text-white font-medium flex items-center gap-2 mb-2"><flux:icon.arrow-up-tray class="w-5 h-5"/> {{ __('Cambiar imagen') }}</span>
                                        </div>
                                    </div>
                                @endif

                                {{-- Estado vacío --}}
                                @if(!$existingCoverPath && !$coverFile)
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <flux:icon.photo class="w-10 h-10 mb-3 text-brand-400" />
                                        <p class="mb-2 text-sm text-brand-600 dark:text-brand-400 font-semibold">{{ __('Haz clic para subir') }}</p>
                                        <p class="text-xs text-brand-500 dark:text-brand-400 text-center px-4">{{ __('Si no subes nada, se usará la de lanzamiento') }}</p>
                                    </div>
                                @endif

                                <input id="cover-upload" type="file" wire:model="coverFile" class="hidden" accept="image/*" />
                            </label>
                        </div>
                        <div wire:loading wire:target="coverFile" class="text-sm text-brand-600 mt-2 font-medium flex items-center gap-2">
                            <flux:icon.arrow-path class="w-4 h-4 animate-spin" /> {{ __('Subiendo imagen...') }}
                        </div>
                        <flux:error name="coverFile" />
                        <flux:description class="text-xs pt-1 mt-2 text-center text-gray-500">{{ __('10 MB MÁX, JPG, PNG, WEBP.') }}</flux:description>
                    </flux:field>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-800 mt-2">
                <flux:button type="button" wire:click="closeModal" variant="ghost" class="cursor-pointer!">
                    {{ __('Cancelar') }}
                </flux:button>
                <flux:button type="submit" variant="primary" class="cursor-pointer!" wire:loading.attr="disabled">
                    {{ __('Guardar Canción') }}
                </flux:button>
            </div>
        </form>
    </flux:modal>

    <!-- Modal Confirmación Eliminar -->
    <flux:modal name="delete-confirm-modal" class="w-full max-w-md">
        <div class="flex flex-col gap-6">
            <div class="flex flex-col items-center text-center gap-2">
                <div class="w-16 h-16 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center delete-icon mb-2">
                    <flux:icon.exclamation-triangle class="w-8 h-8 text-red-600 dark:text-red-500" />
                </div>
                <flux:heading size="xl">{{ __('¿Estás seguro?') }}</flux:heading>
                <flux:text>{{ __('Esta acción eliminará la canción de forma permanente y no podrá deshacerse.') }}</flux:text>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 w-full">
                <flux:button wire:click="cancelDelete" variant="ghost" class="w-full sm:w-1/2 cursor-pointer! justify-center">
                    {{ __('Cancelar') }}
                </flux:button>
                <flux:button wire:click="delete" variant="danger" class="w-full sm:w-1/2 cursor-pointer! justify-center">
                    {{ __('Sí, eliminar') }}
                </flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- Link Manager Modal --}}
    <livewire:admin.links-manager />
</div>
