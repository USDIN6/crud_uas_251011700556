@props([
    'variant' => null,
    'badgeClass' => null,
    'dot' => false,
])

@php
    $resolvedClass = $badgeClass ?? match ($variant) {
        'success' => 'badge-soft-success',
        'warning' => 'badge-soft-warning',
        'danger'  => 'badge-soft-danger',
        'neutral' => 'bg-dark border text-light',
        default   => 'badge-soft-accent',
    };

    $baseClass = $dot ? 'status-pill' : 'badge';
@endphp

<span {{ $attributes->merge(['class' => "{$baseClass} {$resolvedClass}"]) }}>
    @if ($dot)
        <span class="status-dot"></span>
    @endif
    {{ $slot }}
</span>
