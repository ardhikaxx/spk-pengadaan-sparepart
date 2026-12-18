@props(['type' => 'info', 'text' => ''])

@php
    $classes = match($type) {
        'success' => 'badge-success',
        'warning' => 'badge-warning',
        'danger' => 'badge-danger',
        'neutral' => 'badge-neutral',
        default => 'badge-info',
    };
@endphp

<span {{ $attributes->merge(['class' => "badge $classes"]) }}>
    {{ $text ?: $slot }}
</span>
