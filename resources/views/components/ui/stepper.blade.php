@props([
    'steps' => [],
    'currentStatus' => 'Pending',
])

@php
    $keys = array_keys($steps);
    $currentIndex = array_search($currentStatus, $keys, true);
@endphp

<div {{ $attributes->merge(['class' => 'row g-2']) }}>
    @foreach ($steps as $stepKey => $stepLabel)
        @php
            $idx = array_search($stepKey, $keys, true);
            $done = $currentIndex !== false && $idx <= $currentIndex;
        @endphp
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 h-100" style="background: {{ $done ? 'rgba(139,92,246,0.14)' : 'var(--surface-2)' }}; border: 1px solid {{ $done ? 'var(--accent)' : 'var(--border)' }};">
                <div class="font-mono small {{ $done ? 'text-accent' : 'text-muted' }}">STEP 0{{ $loop->iteration }}</div>
                <div class="fw-semibold small mt-1 {{ $done ? 'text-white' : 'text-muted' }}">{{ $stepLabel }}</div>
            </div>
        </div>
    @endforeach
</div>
