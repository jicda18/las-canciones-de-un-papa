<div>
    <flux:modal name="links-manager-modal" class="w-full max-w-2xl" id="links-manager-modal" wire:close="closeModal">
        <div class="flex flex-col gap-6">
            <div>
                <flux:heading size="lg">
                    {{ __('Administrar Enlaces') }}
                </flux:heading>
                <flux:text class="text-brand-500">
                    {{ $model ? $model->title ?? $model->name : '' }}
                </flux:text>
            </div>

            <form wire:submit="save" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-start p-5 rounded-xl bg-brand-50/50 dark:bg-brand-900/20">
                <div class="sm:col-span-4">
                    <flux:field>
                        <flux:label>{{ __('Plataforma') }}</flux:label>
                        <flux:select wire:model="store_id" placeholder="Selecciona..." required>
                            @foreach($availableStores as $store)
                                <flux:select.option value="{{ $store->id }}">{{ $store->name }}</flux:select.option>
                            @endforeach
                        </flux:select>
                        <flux:error name="store_id" />
                    </flux:field>
                </div>
                <div class="sm:col-span-6">
                    <flux:field>
                        <flux:label>{{ __('URL') }}</flux:label>
                        <flux:input wire:model="url" type="url" placeholder="https://..." required />
                        <flux:error name="url" />
                    </flux:field>
                </div>
                <div class="sm:col-span-2 pt-1 sm:pt-[28px]">
                    <flux:button type="submit" variant="primary" icon="plus" class="w-full cursor-pointer!">
                        {{ __('Añadir') }}
                    </flux:button>
                </div>
            </form>

            <div class="mt-4 flex flex-col gap-2 max-h-96 overflow-y-auto pr-2"
                 x-data="{
                    initSortable() {
                        if (typeof Sortable === 'undefined') {
                            let script = document.createElement('script');
                            script.src = 'https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js';
                            script.onload = () => this.initSortableInstance();
                            document.head.appendChild(script);
                        } else {
                            this.initSortableInstance();
                        }
                    },
                    initSortableInstance() {
                        new Sortable(this.$refs.sortableList, {
                            animation: 150,
                            handle: '.drag-handle',
                            ghostClass: 'opacity-50',
                            onEnd: (evt) => {
                                let items = Array.from(evt.to.children).map((el, index) => {
                                    return { id: el.dataset.id, position: index };
                                });
                                $wire.updateOrder(items);
                            }
                        });
                    }
                 }"
                 x-init="initSortable()">
                
                <div x-ref="sortableList" class="flex flex-col gap-2">
                    @forelse($links as $link)
                        <div data-id="{{ $link->id }}" class="flex items-center justify-between p-3 rounded-lg border border-brand-100 dark:border-brand-800 bg-white dark:bg-brand-900/50 hover:border-brand-300 dark:hover:border-brand-600 transition-all" wire:key="link-{{ $link->id }}">
                            <div class="flex items-center gap-2 sm:gap-4 truncate w-full">
                                <button type="button" class="drag-handle cursor-grab active:cursor-grabbing px-1 sm:px-2 -ml-1 sm:-ml-2 text-brand-400 hover:text-brand-600 dark:hover:text-brand-300">
                                    <flux:icon name="bars-2" variant="micro" class="size-5" />
                                </button>
                                
                                <div class="flex flex-col items-center justify-center p-2 rounded bg-brand-50 dark:bg-brand-800 min-w-8 shadow-inner">
                                    <span class="text-[10px] font-black uppercase text-brand-400 dark:text-brand-500 leading-none mb-1">POS</span>
                                    <span class="text-sm font-black text-brand-700 dark:text-brand-300 leading-none">{{ $link->position }}</span>
                                </div>
                                
                                <div class="h-10 w-10 rounded-md bg-brand-50 dark:bg-brand-800 flex items-center justify-center shrink-0 border border-brand-100 dark:border-brand-700 overflow-hidden">
                                    @if($link->store->logo_path)
                                        <img src="{{ $link->store->logo }}" alt="{{ $link->store->name }}" class="h-full w-full object-cover">
                                    @else
                                        <flux:icon name="musical-note" class="w-4 h-4 text-brand-300" />
                                    @endif
                                </div>
                                
                                <div class="flex flex-col truncate">
                                    <span class="text-sm font-black text-brand-900 dark:text-amber-50">{{ $link->store->name }}</span>
                                    <a href="{{ $link->url }}" target="_blank" class="text-xs font-semibold text-brand-500 hover:text-brand-700 dark:hover:text-amber-300 truncate max-w-[200px] sm:max-w-xs transition-colors">{{ $link->url }}</a>
                                </div>
                            </div>
                            <flux:button wire:click="deleteLink({{ $link->id }})" size="sm" variant="ghost" icon="x-mark" class="text-red-500! hover:bg-red-500/10! rounded-full cursor-pointer! ml-2 shrink-0" />
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-10 opacity-70">
                            <flux:icon name="link" class="w-10 h-10 text-brand-300 dark:text-brand-700 mb-3" />
                            <span class="text-brand-600 dark:text-brand-400 font-medium">{{ __('No hay enlaces configurados') }}</span>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="flex justify-end pt-4 mt-2 border-t border-brand-200/50 dark:border-brand-700/50">
                <flux:button type="button" wire:click="closeModal" variant="ghost" class="cursor-pointer!">
                    {{ __('Cerrar') }}
                </flux:button>
            </div>
        </div>
    </flux:modal>
</div>
