@props([
    'cols' => 3,
])

@php
    $gridCols = match ((int) $cols) {
        2 => 'grid-cols-1 sm:grid-cols-2',
        4 => 'grid-cols-2 lg:grid-cols-4',
        default => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
    };
@endphp

<div {{ $attributes->merge(['class' => "grid {$gridCols} gap-3.5"]) }}>
    {{ $slot }}
</div>
