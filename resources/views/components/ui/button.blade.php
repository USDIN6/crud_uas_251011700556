@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'arrow' => false,
])

@php
    $variantClass = match ($variant) {
        'outline' => 'btn-outline-light',
        'accent'  => 'btn-outline-accent',
        'success' => 'btn-success',
        'danger'  => 'btn-danger',
        default   => 'btn-primary',
    };

    $sizeClass = match ($size) {
        'sm' => 'btn-sm',
        'lg' => 'btn-lg',
        default => '',
    };

    $classes = trim("btn {$variantClass} {$sizeClass}" . ($arrow ? ' btn-arrow' : ''));
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}@if ($arrow)<i class="bi bi-arrow-right ms-1"></i>@endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}@if ($arrow)<i class="bi bi-arrow-right ms-1"></i>@endif
    </button>
@endif
