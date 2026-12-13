@props([
    'number' => null,
    'eyebrow' => '',
    'title' => '',
    'subtitle' => null,
    'center' => false,
    'tag' => 'h2',
])

<div {{ $attributes->merge(['class' => $center ? 'text-center' : 'd-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2']) }}>
    <div>
        <div class="section-label {{ $center ? 'justify-content-center' : '' }} mb-2">
            @if ($number)<b>{{ $number }}</b>@endif {{ $eyebrow }}
        </div>
        <{{ $tag }} class="{{ $tag === 'h1' ? 'h2' : 'h3' }} fw-bold {{ $subtitle ? 'mb-1' : 'mb-0' }}">{{ $title }}</{{ $tag }}>
        @if ($subtitle)
            <p class="text-muted small mb-0">{{ $subtitle }}</p>
        @endif
    </div>

    @isset($actions)
        <div>
            {{ $actions }}
        </div>
    @endisset
</div>
