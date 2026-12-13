@props([
    'name',
    'label' => null,
    'options' => [],
    'value' => '',
    'placeholder' => '-- Pilih --',
    'required' => false,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
    $selectedValue = (string) old($name, $value);
    $isList = array_is_list($options);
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

    <select
        id="{{ $id }}"
        name="{{ $name }}"
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
        {{ $attributes->merge(['class' => 'form-select' . ($hasError ? ' is-invalid' : '')]) }}
    >
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optKey => $optLabel)
            @php
                $optVal = $isList ? (string) $optLabel : (string) $optKey;
            @endphp
            <option value="{{ $optVal }}" {{ $selectedValue === $optVal ? 'selected' : '' }}>
                {{ $optLabel }}
            </option>
        @endforeach
    </select>

    @error($name)
        <div id="{{ $id }}-error" class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
