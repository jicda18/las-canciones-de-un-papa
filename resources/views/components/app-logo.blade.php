@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="LCP" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-12 items-center justify-center rounded-lg text-white">
            <x-app-logo-icon class="size-12 fill-current text-white" />
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="LCP" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-12 items-center justify-center rounded-lg text-white">
            <x-app-logo-icon class="size-12 fill-current text-white" />
        </x-slot>
    </flux:brand>
@endif
