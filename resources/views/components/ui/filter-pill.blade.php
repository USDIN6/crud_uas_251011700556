@props([
    'href',
    'active' => false,
])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'filter-pill js-lineup-link' . ($active ? ' active' : '')]) }}>
    {{ $slot }}
</a>
