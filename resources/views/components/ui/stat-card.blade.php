@props([
    'label',
    'value',
    'subtitle' => null,
    'color' => 'default',
    'delay' => 0,
    'animate' => true,
    'mono' => false,
    'spotlight' => true,
])

@php
    $valueStyle = match ($color) {
        'success' => 'color: var(--success);',
        'warning' => 'color: var(--warning);',
        'danger'  => 'color: var(--danger);',
        default   => '',
    };

    $valueClasses = ($mono ? 'fs-4 font-mono' : 'fs-2 font-display') . ' fw-bold' . ($color === 'accent' ? ' text-accent' : '');
    $cardClass = ($spotlight ? 'art-card' : 'card') . ' p-3 h-100';
@endphp

<div {{ $attributes->merge(['class' => $cardClass]) }} @if ($delay) style="transition-delay: {{ $delay }}ms;" @endif>
    @if ($spotlight)<div class="art-card-inner">@endif
        <div class="section-label mb-2">{{ $label }}</div>
        <div
            class="{{ $valueClasses }}"
            @if ($valueStyle) style="{{ $valueStyle }}" @endif
            @if ($animate && is_numeric($value)) data-count="{{ $value }}" @endif
        >{{ $value }}</div>
        @if ($subtitle)
            <div class="small text-muted">{{ $subtitle }}</div>
        @endif
    @if ($spotlight)</div>@endif
</div>
