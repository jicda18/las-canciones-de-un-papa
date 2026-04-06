@props([
    'name' => 'coverFile',
    'modelVar' => null,
    'existing' => null,
    'accept' => 'image/*',
    'id' => null,
    'label' => null,
])

@php
    $id ??= $name . '-upload';
    $label ??= __('Subir imagen');
@endphp

<flux:field>
    @if($label)
        <flux:label>{{ $label }}</flux:label>
    @endif

    <div class="mt-2 flex items-center justify-center w-full">
        <label for="{{ $id }}" class="flex flex-col items-center justify-center w-full h-64 border-2 border-brand-300 border-dashed rounded-xl cursor-pointer bg-brand-50 hover:bg-brand-100 dark:border-brand-700 dark:bg-brand-900/50 dark:hover:bg-brand-800 transition-colors overflow-hidden relative group">

            {{-- Existing image preview if no new file selected --}}
            @if($existing && ! $modelVar)
                <div class="absolute inset-0 w-full h-full">
                    <img src="{{ filter_var($existing, FILTER_VALIDATE_URL) ? $existing : Storage::url($existing) }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="text-white font-medium flex items-center gap-2"><flux:icon.arrow-up-tray class="w-5 h-5"/> {{ __('Cambiar imagen') }}</span>
                    </div>
                </div>
            @endif

            {{-- New uploaded preview --}}
            @if($modelVar)
                <div class="absolute inset-0 w-full h-full">
                    <img src="{{ $modelVar->temporaryUrl() }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/50 flex flex-col items-center justify-center transition-opacity opacity-0 group-hover:opacity-100">
                         <span class="text-white font-medium flex items-center gap-2 mb-2"><flux:icon.arrow-up-tray class="w-5 h-5"/> {{ __('Cambiar imagen') }}</span>
                    </div>
                </div>
            @endif

            {{-- Empty state --}}
            @if(! $existing && ! $modelVar)
                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                    <flux:icon.photo class="w-10 h-10 mb-3 text-brand-400" />
                    <p class="mb-2 text-sm text-brand-600 dark:text-brand-400 font-semibold">{{ __('Haz clic para subir') }}</p>
                    <p class="text-xs text-brand-500 dark:text-brand-400 text-center px-4">{{ __('Si no subes nada, se usará la de lanzamiento') }}</p>
                </div>
            @endif

            <input id="{{ $id }}" type="file" wire:model="{{ $name }}" class="hidden" accept="{{ $accept }}" />
        </label>
    </div>

    <div wire:loading wire:target="{{ $name }}" class="text-sm text-brand-600 mt-2 font-medium flex items-center gap-2">
        <flux:icon.arrow-path class="w-4 h-4 animate-spin" /> {{ __('Subiendo imagen...') }}
    </div>

    <flux:error name="{{ $name }}" />
    <flux:description class="text-xs pt-1 mt-2 text-center text-gray-500">{{ __('10 MB MÁX, JPG, PNG, WEBP.') }}</flux:description>
</flux:field>
