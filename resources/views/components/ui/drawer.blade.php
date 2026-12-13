@props([
    'id',
    'title',
    'number' => null,
    'eyebrow' => null,
    'width' => 'min(440px, 100vw)',
])

<div
    class="offcanvas offcanvas-end"
    tabindex="-1"
    id="{{ $id }}"
    aria-labelledby="{{ $id }}Label"
    style="width: {{ $width }}; border-left: 1px solid var(--border-strong);"
>
    <div class="offcanvas-header border-bottom py-3">
        <div>
            @if ($eyebrow || $number)
                <div class="section-label mb-1">
                    @if ($number)<b>{{ $number }}</b>@endif {{ $eyebrow }}
                </div>
            @endif
            <h2 class="h5 fw-bold mb-0" id="{{ $id }}Label">{{ $title }}</h2>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column">
        {{ $slot }}
    </div>
</div>
