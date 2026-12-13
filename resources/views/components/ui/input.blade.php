@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => '',
    'required' => false,
    'help' => null,
    'list' => null,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
    $resolvedValue = in_array($type, ['password', 'file'], true) ? '' : old($name, $value);
@endphp

<div>
    @if ($label)
        <label for="{{ $id }}" class="form-label fw-semibold">
            {{ $label }}
            @if ($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <input
        type="{{ $type }}"
        id="{{ $id }}"
        name="{{ $name }}"
        @if ($list) list="{{ $list }}" @endif
        @if ($type !== 'file' && $resolvedValue !== null && $resolvedValue !== '') value="{{ $resolvedValue }}" @endif
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @elseif ($help) aria-describedby="{{ $id }}-help" @endif
        {{ $attributes->merge(['class' => 'form-control' . ($hasError ? ' is-invalid' : '')]) }}
    >

    @if ($help)
        <div id="{{ $id }}-help" class="form-text text-muted">{{ $help }}</div>
    @endif

    @error($name)
        <div id="{{ $id }}-error" class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
