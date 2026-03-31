<div class="flex h-full w-full flex-1 flex-col gap-6">
    {{-- Header --}}
    <div class="flex items-center justify-between gap-4 rounded-2xl border border-brand-200/50 dark:border-brand-700/50 bg-linear-to-br from-brand-50 to-amber-50 dark:from-brand-900/40 dark:to-amber-900/20 p-8 backdrop-blur-xl">
        <div class="flex flex-col gap-2">
            <flux:heading size="xl" class="text-brand-900 dark:text-amber-50">
                {{ __('Plataformas') }}
            </flux:heading>
            <flux:text class="text-brand-600 dark:text-amber-100/70">
                {{ __('Gestiona las plataformas de streaming y descarga musical') }}
            </flux:text>
        </div>
        <flux:button wire:click="openCreate" variant="primary" icon="plus" class="cursor-pointer!">
            {{ __('Nueva Plataforma') }}
        </flux:button>
    </div>

    {{-- Stores Table Container --}}
    <div class="relative overflow-hidden rounded-3xl border border-brand-200/50 dark:border-brand-700/50 bg-white/40 dark:bg-brand-900/10 backdrop-blur-3xl shadow-2xl shadow-brand-500/5 transition-all duration-500">
        
        {{-- Table Toolbar (Search & Filters) --}}
        <div class="p-4 border-b border-brand-200/50 dark:border-brand-700/50 bg-linear-to-r from-brand-50/50 to-transparent dark:from-brand-800/10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="max-w-md w-full">
                <flux:input 
                    wire:model.live.debounce.300ms="search" 
                    icon="magnifying-glass" 
                    placeholder="{{ __('Buscar por nombre...') }}" 
                    clearable
                    class="bg-white/80! dark:bg-brand-900/40! border-brand-200/50! dark:border-brand-700/50! shadow-xs ring-offset-2 focus:ring-brand-500 transition-all"
                />
            </div>
            
            <div class="flex items-center gap-3">
                <flux:text class="text-xs font-bold text-brand-500/60 uppercase tracking-widest">{{ \App\Models\Store::count() }} {{ __('registradas') }}</flux:text>
            </div>
        </div>

        @if ($stores->isEmpty())
            <div class="flex flex-col items-center justify-center gap-8 p-24 text-center">
                <div class="relative">
                    <div class="absolute -inset-8 rounded-full bg-linear-to-tr from-brand-500/30 to-amber-500/30 blur-3xl opacity-50 dark:opacity-20 animate-pulse"></div>
                    <div class="relative flex h-24 w-24 items-center justify-center rounded-3xl bg-linear-to-br from-brand-100 to-amber-100 dark:from-brand-800 dark:to-brand-700 shadow-2xl overflow-hidden group">
                        <flux:icon.magnifying-glass class="w-12 h-12 text-brand-600 dark:text-amber-400 group-hover:scale-110 transition-transform duration-500" />
                    </div>
                </div>
                <div class="flex flex-col gap-3 max-w-md">
                    <flux:heading size="xl" class="text-3xl font-black tracking-tight text-brand-900 dark:text-white uppercase italic">
                        {{ $search ? __('Sin resultados') : __('No hay plataformas') }}
                    </flux:heading>
                    <flux:text class="text-lg text-brand-600 dark:text-amber-100/40 leading-relaxed font-medium capitalize">
                        {{ $search ? __("No encontramos ninguna plataforma que coincida con ':query'.", ['query' => $search]) : __('Comienza agregando los servicios donde tu música está disponible.') }}
                    </flux:text>
                </div>
                @if($search)
                    <flux:button wire:click="$set('search', '')" variant="ghost" icon="x-mark" class="cursor-pointer!">
                        {{ __('Limpiar búsqueda') }}
                    </flux:button>
                @else
                    <flux:button wire:click="openCreate" variant="primary" icon="plus" class="shadow-xl shadow-brand-500/30 text-lg uppercase tracking-wider px-8 py-4 font-black cursor-pointer!">
                        {{ __('Agregar mi primera plataforma') }}
                    </flux:button>
                @endif
            </div>
        @else
            <div class="overflow-x-auto scrolling-touch">
                <table class="w-full text-left border-collapse table-fixed">
                    <thead>
                        <tr class="bg-linear-to-r from-brand-50/80 to-amber-50/20 dark:from-brand-800/20 dark:to-transparent">
                            <th class="w-24 px-8 py-6 text-sm font-black uppercase tracking-widest text-brand-600/70 dark:text-amber-300/50 border-b border-brand-200/50 dark:border-brand-700/50">
                                {{ __('Posición') }}
                            </th>
                            <th class="w-1/3 px-8 py-6 text-sm font-black uppercase tracking-widest text-brand-600/70 dark:text-amber-300/50 border-b border-brand-200/50 dark:border-brand-700/50">
                                {{ __('Nombre') }}
                            </th>
                            <th class="w-1/3 px-8 py-6 text-sm font-black uppercase tracking-widest text-brand-600/70 dark:text-amber-300/50 border-b border-brand-200/50 dark:border-brand-700/50">
                                {{ __('Logo') }}
                            </th>
                            <th class="w-[300px] px-8 py-6 text-sm font-black uppercase tracking-widest text-brand-600/70 dark:text-amber-300/50 border-b border-brand-200/50 dark:border-brand-700/50">
                                {{ __('Perfil Artista') }}
                            </th>
                            <th class="w-[200px] px-8 py-6 text-sm font-black uppercase tracking-widest text-brand-600/70 dark:text-amber-300/50 border-b border-brand-200/50 dark:border-brand-700/50">
                                {{ __('Enlaces') }}
                            </th>
                            <th class="w-[180px] px-8 py-6 text-right text-sm font-black uppercase tracking-widest text-brand-600/70 dark:text-amber-300/50 border-b border-brand-200/50 dark:border-brand-700/50">
                                {{ __('') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-100/50 dark:divide-brand-800/30">
                        @foreach ($stores as $store)
                            <tr class="group transition-all duration-300 hover:bg-linear-to-r hover:from-white/40 hover:to-transparent dark:hover:from-brand-800/40 dark:hover:to-transparent" wire:key="store-{{ $store->id }}">
                                <td class="px-8 py-6">
                                    <span class="text-xl font-black text-brand-800/50 dark:text-amber-200/20 tabular-nums italic">#{{ str_pad($store->position, 2, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="text-lg font-black text-brand-700 dark:text-amber-50 tabular-nums italic">{{ $store->name }}</span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-5">
                                        <div class="relative shrink-0">
                                            <div class="absolute -inset-2 rounded-2xl bg-linear-to-tr from-brand-400/30 to-amber-400/30 opacity-0 group-hover:opacity-100 transition-all duration-500 blur-md"></div>
                                            <div class="relative flex h-14 items-center justify-center rounded-2xl bg-white dark:bg-brand-900 border-2 border-brand-100/50 dark:border-brand-700/50 p-2.5 shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-500">
                                                <img
                                                    src="{{ $store->logo }}"
                                                    alt="{{ $store->name }}"
                                                    class="h-full w-full object-contain"
                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                >
                                                <div class="hidden items-center justify-center h-full w-full">
                                                    <flux:icon.link class="w-7 h-7 text-brand-200" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="w-full">
                                        <flux:link
                                            href="{{ $store->artist_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="flex! items-center gap-3 p-2 pr-4 rounded-xl bg-brand-50/50 dark:bg-brand-800/40 border border-brand-100/50 dark:border-brand-700/50 hover:bg-white dark:hover:bg-brand-900 transition-all group/link"
                                        >
                                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white dark:bg-brand-800 text-amber-600 dark:text-amber-400 shadow-sm transition-transform group-hover/link:rotate-12">
                                                <flux:icon.arrow-top-right-on-square class="w-4 h-4" />
                                            </div>
                                            <span class="text-xs font-bold text-brand-600 dark:text-amber-100/70 truncate uppercase tracking-tighter">
                                                {{ Str::limit(preg_replace('#^https?://#', '', $store->artist_url), 20) }}
                                            </span>
                                        </flux:link>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex flex-col gap-2">
                                        <div class="flex items-end justify-between px-1">
                                            <span class="text-2xl font-black text-brand-900 dark:text-white tabular-nums leading-none">{{ $store->links()->count() }}</span>
                                            <span class="text-[9px] font-black italic uppercase text-emerald-500 tracking-tighter">{{ __('Active Links') }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <div class="flex items-center justify-end gap-2 pr-1">
                                        <flux:button
                                            wire:click="openEdit({{ $store->id }})"
                                            size="sm"
                                            variant="ghost"
                                            icon="pencil-square"
                                            class="text-blue-600! dark:text-blue-400 hover:bg-blue-800/10! dark:hover:bg-blue-200/10! transition-all cursor-pointer!"
                                            id="edit-store-{{ $store->id }}"
                                        />
                                        <flux:button
                                            wire:click="confirmDelete({{ $store->id }})"
                                            size="sm"
                                            variant="ghost"
                                            icon="trash"
                                            class="text-red-500! hover:bg-red-600/10 transition-all cursor-pointer!"
                                            id="delete-store-{{ $store->id }}"
                                        />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($stores->hasPages())
                <div class="bg-linear-to-r from-transparent via-brand-50/40 to-transparent dark:via-brand-800/10 border-t border-brand-200/50 dark:border-brand-700/50 px-10 py-6">
                    {{ $stores->links() }}
                </div>
            @endif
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
