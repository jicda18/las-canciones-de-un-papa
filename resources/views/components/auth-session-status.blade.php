@props([
    'status',
])

@if ($status)
    <flux:callout color="green" icon="check-circle">
        {{ $status }}
    </flux:callout>
@endif
