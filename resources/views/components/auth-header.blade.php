@props([
    'title',
    'description',
])

<div class="flex w-full flex-col gap-2 text-center">
    <flux:heading size="lg" class="text-brand-900 dark:text-amber-50">
        {{ $title }}
    </flux:heading>
    <flux:text size="sm" class="text-brand-600 dark:text-amber-100/70">
        {{ $description }}
    </flux:text>
</div>
