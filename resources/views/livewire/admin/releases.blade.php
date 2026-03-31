<div class="flex h-full w-full flex-1 flex-col gap-6">
    {{-- Header --}}
    <div class="flex items-center justify-between gap-4 rounded-2xl border border-brand-200/50 dark:border-brand-700/50 bg-linear-to-br from-brand-50 to-amber-50 dark:from-brand-900/40 dark:to-amber-900/20 p-8 backdrop-blur-xl">
        <div class="flex flex-col gap-2">
            <flux:heading size="xl" class="text-brand-900 dark:text-amber-50">
                {{ __('Lanzamientos') }}
            </flux:heading>
            <flux:text class="text-brand-600 dark:text-amber-100/70">
                {{ __('Gestiona tus discografía, álbumes, EPs y sencillos') }}
            </flux:text>
        </div>
        <flux:button wire:click="openCreate" variant="primary" icon="plus" class="cursor-pointer!">
            {{ __('Nuevo Lanzamiento') }}
        </flux:button>
    </div>

    {{-- Releases Table Container --}}
    <div class="relative overflow-hidden rounded-3xl border border-brand-200/50 dark:border-brand-700/50 bg-white/40 dark:bg-brand-900/10 backdrop-blur-3xl shadow-2xl shadow-brand-500/5 transition-all duration-500">
        
        {{-- Table Toolbar (Search & Filters) --}}
        <div class="p-4 border-b border-brand-200/50 dark:border-brand-700/50 bg-linear-to-r from-brand-50/50 to-transparent dark:from-brand-800/10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="max-w-md w-full">
                <flux:input 
                    wire:model.live.debounce.300ms="search" 
                    icon="magnifying-glass" 
                    placeholder="{{ __('Buscar por título...') }}" 
                    clearable
                    class="bg-white/80! dark:bg-brand-900/40! border-brand-200/50! dark:border-brand-700/50! shadow-xs ring-offset-2 focus:ring-brand-500 transition-all"
                />
            </div>
            
            <div class="flex items-center gap-3">
                <flux:text class="text-xs font-bold text-brand-500/60 uppercase tracking-widest">{{ \App\Models\Release::count() }} {{ __('registrados') }}</flux:text>
            </div>
        </div>

        @if ($releases->isEmpty())
            <div class="flex flex-col items-center justify-center gap-8 p-24 text-center">
                <div class="relative">
                    <div class="absolute -inset-8 rounded-full bg-linear-to-tr from-brand-500/30 to-amber-500/30 blur-3xl opacity-50 dark:opacity-20 animate-pulse"></div>
                    <div class="relative flex h-24 w-24 items-center justify-center rounded-3xl bg-linear-to-br from-brand-100 to-amber-100 dark:from-brand-800 dark:to-brand-700 shadow-2xl overflow-hidden group">
                        <flux:icon.magnifying-glass class="w-12 h-12 text-brand-600 dark:text-amber-400 group-hover:scale-110 transition-transform duration-500" />
                    </div>
                </div>
                <div class="flex flex-col gap-3 max-w-md">
                    <flux:heading size="xl" class="text-3xl font-black tracking-tight text-brand-900 dark:text-white uppercase italic">
                        {{ $search ? __('Sin resultados') : __('No hay lanzamientos') }}
                    </flux:heading>
                    <flux:text class="text-lg text-brand-600 dark:text-amber-100/40 leading-relaxed font-medium capitalize">
                        {{ $search ? __("No encontramos ningún lanzamiento que coincida con ':query'.", ['query' => $search]) : __('Comienza agregando tu primer álbum, EP o sencillo.') }}
                    </flux:text>
                </div>
                @if($search)
                    <flux:button wire:click="$set('search', '')" variant="ghost" icon="x-mark" class="cursor-pointer!">
                        {{ __('Limpiar búsqueda') }}
                    </flux:button>
                @else
                    <flux:button wire:click="openCreate" variant="primary" icon="plus" class="shadow-xl shadow-brand-500/30 text-lg uppercase tracking-wider px-8 py-4 font-black cursor-pointer!">
                        {{ __('Agregar mi primer Lanzamiento') }}
                    </flux:button>
                @endif
            </div>
        @else
            <div class="overflow-x-auto scrolling-touch">
                <table class="w-full text-left border-collapse table-fixed">
                    <thead>
                        <tr class="bg-linear-to-r from-brand-50/80 to-amber-50/20 dark:from-brand-800/20 dark:to-transparent">
                            <th class="w-1/3 px-8 py-6 text-sm font-black uppercase tracking-widest text-brand-600/70 dark:text-amber-300/50 border-b border-brand-200/50 dark:border-brand-700/50">
                                {{ __('Lanzamiento') }}
                            </th>
                            <th class="w-1/6 px-8 py-6 text-sm font-black uppercase tracking-widest text-brand-600/70 dark:text-amber-300/50 border-b border-brand-200/50 dark:border-brand-700/50">
                                {{ __('Fecha') }}
                            </th>
                            <th class="w-[200px] px-8 py-6 text-sm font-black uppercase tracking-widest text-brand-600/70 dark:text-amber-300/50 border-b border-brand-200/50 dark:border-brand-700/50">
                                {{ __('Smart Link') }}
                            </th>
                            <th class="w-[150px] px-8 py-6 text-sm font-black uppercase tracking-widest text-brand-600/70 dark:text-amber-300/50 border-b border-brand-200/50 dark:border-brand-700/50">
                                {{ __('Canciones') }}
                            </th>
                            <th class="w-[150px] px-8 py-6 text-sm font-black uppercase tracking-widest text-brand-600/70 dark:text-amber-300/50 border-b border-brand-200/50 dark:border-brand-700/50">
                                {{ __('Enlaces') }}
                            </th>
                            <th class="w-[150px] px-8 py-6 text-right text-sm font-black uppercase tracking-widest text-brand-600/70 dark:text-amber-300/50 border-b border-brand-200/50 dark:border-brand-700/50">
                                {{ __('') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-100/50 dark:divide-brand-800/30">
                        @foreach ($releases as $release)
                            <tr class="group transition-all duration-300 hover:bg-linear-to-r hover:from-white/40 hover:to-transparent dark:hover:from-brand-800/40 dark:hover:to-transparent" wire:key="release-{{ $release->id }}">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-5">
                                        <div class="relative shrink-0">
                                            <div class="absolute -inset-2 rounded-2xl bg-linear-to-tr from-brand-400/30 to-amber-400/30 opacity-0 group-hover:opacity-100 transition-all duration-500 blur-md"></div>
                                            <div class="relative flex h-16 items-center justify-center rounded-xl bg-white dark:bg-brand-900 border border-brand-100/50 dark:border-brand-700/50 shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-500 overflow-hidden aspect-square">
                                                @if($release->cover_path)
                                                    <img src="{{ $release->cover }}" alt="{{ $release->title }}" class="h-full w-full object-cover">
                                                @else
                                                    <div class="flex items-center justify-center h-full w-full bg-brand-50 dark:bg-brand-800">
                                                        <flux:icon.musical-note class="w-6 h-6 text-brand-300 dark:text-brand-600" />
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="text-lg font-black text-brand-700 dark:text-amber-50 truncate tracking-tight">{{ $release->title }}</span>
                                            <div class="flex items-center gap-2 mt-1">
                                                <flux:badge size="sm" variant="solid" color="{{ $release->type === 'album' ? 'amber' : 'brand' }}" class="text-[10px] font-black uppercase tracking-widest">
                                                    {{ $release->type === 'album' ? __('Álbum') : __('Sencillo') }}
                                                </flux:badge>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex flex-col">
                                        <span class="text-md font-bold text-brand-800 dark:text-amber-100/90 tabular-nums">
                                            {{ $release->release_date?->translatedFormat('d M, Y') }}
                                        </span>
                                        <span class="text-xs font-semibold uppercase text-brand-500/70 tracking-widest">
                                            {{ $release->release_date?->isFuture() ? __('Próximamente') : __('Lanzado') }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="w-full">
                                        @if($release->smart_link_url)
                                            <flux:link
                                                href="{{ $release->smart_link_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="flex! items-center gap-3 p-2 pr-4 rounded-xl bg-brand-50/50 dark:bg-brand-800/40 border border-brand-100/50 dark:border-brand-700/50 hover:bg-white dark:hover:bg-brand-900 transition-all group/link"
                                            >
                                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white dark:bg-brand-800 text-amber-600 dark:text-amber-400 shadow-sm transition-transform group-hover/link:rotate-12">
                                                    <flux:icon.arrow-top-right-on-square class="w-4 h-4" />
                                                </div>
                                                <span class="text-xs font-bold text-brand-600 dark:text-amber-100/70 truncate uppercase tracking-tighter">
                                                    {{ Str::limit(preg_replace('#^https?://#', '', $release->smart_link_url), 20) }}
                                                </span>
                                            </flux:link>
                                        @else
                                            <span class="text-xs text-brand-400/60 dark:text-brand-600/50 italic font-medium">{{ __('Sin enlace') }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center justify-start gap-2">
                                        <span class="text-2xl font-black text-brand-900 dark:text-white tabular-nums leading-none">{{ $release->tracks()->count() }}</span>
                                        <span class="text-[10px] font-black italic uppercase text-brand-500/70 tracking-widest">{{ __('Tracks') }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-end justify-start gap-2">
                                        <span class="text-2xl font-black text-emerald-600 dark:text-emerald-400 tabular-nums leading-none">{{ $release->links()->count() }}</span>
                                        <span class="text-[9px] font-black italic uppercase text-emerald-500/70 tracking-tighter">{{ __('Activos') }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-right">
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
                                            id="edit-release-{{ $release->id }}"
                                        />
                                        <flux:button
                                            wire:click="confirmDelete({{ $release->id }})"
                                            size="sm"
                                            variant="ghost"
                                            icon="trash"
                                            class="text-red-500! hover:bg-red-600/10 transition-all cursor-pointer!"
                                            id="delete-release-{{ $release->id }}"
                                        />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($releases->hasPages())
                <div class="bg-linear-to-r from-transparent via-brand-50/40 to-transparent dark:via-brand-800/10 border-t border-brand-200/50 dark:border-brand-700/50 px-10 py-6">
                    {{ $releases->links() }}
                </div>
            @endif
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
