<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row items-center justify-between gap-4 rounded-2xl border border-brand-200/50 dark:border-brand-700/50 bg-linear-to-br from-brand-50 to-amber-50 dark:from-brand-900/40 dark:to-amber-900/20 p-8 backdrop-blur-xl">
        <div class="flex flex-col gap-2">
            <flux:heading size="xl" class="text-brand-900 dark:text-amber-50">
                {{ __('Usuarios') }}
            </flux:heading>
            <flux:text class="text-brand-600 dark:text-amber-100/70">
                {{ __('Administra los usuarios con acceso al panel de control.') }}
            </flux:text>
        </div>
        <flux:button wire:click="openCreate" variant="primary" icon="plus" class="cursor-pointer! w-full md:w-auto">
            {{ __('Nuevo Usuario') }}
        </flux:button>
    </div>

    @if (session()->has('error'))
        <div class="p-4 bg-red-100 border border-red-300 text-red-700 rounded-xl">
            <div class="flex items-center gap-2">
                <flux:icon.exclamation-triangle class="w-5 h-5 text-red-500" />
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Filtros y Búsqueda -->
    <div class="flex items-center gap-4 bg-white dark:bg-brand-900/40 p-4 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm">
        <div class="w-full max-w-md">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="{{ __('Buscar por nombre, usuario o email...') }}" class="w-full" clearable />
        </div>
    </div>

    <!-- Tabla -->
    <div class="bg-white dark:bg-brand-900/40 border border-gray-200 dark:border-gray-800 shadow-sm rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50/50 dark:bg-brand-800/20 text-gray-500 dark:text-gray-400 font-medium border-b border-gray-200 dark:border-gray-800 uppercase tracking-wider text-xs">
                    <tr>
                        <th class="px-6 py-4">{{ __('Usuario') }}</th>
                        <th class="px-6 py-4">{{ __('Username') }}</th>
                        <th class="px-6 py-4">{{ __('Email') }}</th>
                        <th class="px-8 py-4 text-right">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-brand-800/10 transition-colors" wire:key="user-{{ $user->id }}">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100">
                                <div class="flex items-center gap-4">
                                    <flux:avatar :name="$user->name" :initials="$user->initials()" class="bg-brand-100 text-brand-700 dark:bg-brand-900/50 dark:text-brand-300 shadow-sm" />
                                    <div class="flex flex-col">
                                        <span class="font-bold text-base text-gray-900 dark:text-gray-100">{{ $user->name }}</span>
                                        @if($user->id === auth()->id())
                                            <span class="text-xs text-emerald-600 dark:text-emerald-400 font-semibold">{{ __('(Tú)') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-mono text-sm text-gray-600 dark:text-gray-300">
                                {{ '@' . $user->username }}
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                {{ $user->email }}
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-2 pr-1">
                                    <flux:button
                                        wire:click="openEdit({{ $user->id }})"
                                        size="sm"
                                        variant="ghost"
                                        icon="pencil-square"
                                        class="text-blue-600! dark:text-blue-400 hover:bg-blue-800/10! dark:hover:bg-blue-200/10! transition-all cursor-pointer!"
                                        title="{{ __('Editar') }}"
                                    />
                                    @if($user->id !== auth()->id() && $users->total() > 1)
                                        <flux:button
                                            wire:click="confirmDelete({{ $user->id }})"
                                            size="sm"
                                            variant="ghost"
                                            icon="trash"
                                            class="text-red-600! dark:text-red-400 hover:bg-red-800/10! dark:hover:bg-red-200/10! transition-all cursor-pointer!"
                                            title="{{ __('Eliminar') }}"
                                        />
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <flux:icon.users class="w-12 h-12 mb-4 text-gray-300 dark:text-gray-600" />
                                    <p class="text-lg font-medium">{{ __('No se encontraron usuarios') }}</p>
                                    <p class="text-sm mt-1">{{ __('Agrega al primer administrador.') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-brand-900/20">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Formulario -->
    <flux:modal name="user-modal" class="w-full max-w-xl" wire:close="closeModal">
        <form wire:submit="save" class="flex flex-col gap-6">
            <div>
                <flux:heading size="lg">{{ $isEditing ? __('Editar Usuario') : __('Añadir Nuevo Usuario') }}</flux:heading>
                <flux:text>{{ __('Ingresa los datos para este administrador.') }}</flux:text>
            </div>

            <div class="space-y-5">
                <flux:field>
                    <flux:label>{{ __('Nombre Completo') }}</flux:label>
                    <flux:input wire:model="name" placeholder="Ej. Juan Pérez" required />
                    <flux:error name="name" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Nombre de Usuario (Username)') }}</flux:label>
                    <flux:input wire:model="username" placeholder="Ej. juanperez" required />
                    <flux:error name="username" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Correo Electrónico') }}</flux:label>
                    <flux:input wire:model="email" type="email" placeholder="Ej. juan@ejemplo.com" required />
                    <flux:error name="email" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ $isEditing ? __('Nueva Contraseña (Dejar en blanco para no cambiar)') : __('Contraseña') }}</flux:label>
                    <flux:input wire:model="password" type="password" viewable />
                    <flux:error name="password" />
                </flux:field>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-800 mt-2">
                <flux:button type="button" wire:click="closeModal" variant="ghost" class="cursor-pointer!">
                    {{ __('Cancelar') }}
                </flux:button>
                <flux:button type="submit" variant="primary" class="cursor-pointer!" wire:loading.attr="disabled">
                    {{ __('Guardar') }}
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
                <flux:text>{{ __('Cualquier cuenta de usuario eliminada perderá su acceso para siempre. Esta acción no se puede revertir.') }}</flux:text>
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
</div>
