@props([
    'spotlight' => false,
    'padding' => 'p-4',
])

@if ($spotlight)
    <div {{ $attributes->merge(['class' => "art-card {$padding}"]) }}>
        <div class="art-card-inner">
            {{ $slot }}
        </div>
    </div>
@else
    <div {{ $attributes->merge(['class' => "card {$padding}"]) }}>
        {{ $slot }}
    </div>
@endif
