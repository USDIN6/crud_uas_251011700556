@props([
    'type' => 'success',
    'dismissible' => true,
])

@php
    $alertClass = $type === 'danger' ? 'alert-danger' : 'alert-success';
    $classes = "alert {$alertClass}" . ($dismissible ? ' alert-dismissible fade show' : '');
@endphp

<div {{ $attributes->merge(['class' => $classes, 'role' => 'alert']) }}>
    {{ $slot }}
    @if ($dismissible)
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Tutup"></button>
    @endif
</div>
