@props([
    'product',
    'index' => 0,
    'bentoHero' => false,
    'compact' => false,
    'showIndexLabel' => false,
    'revealIn' => false,
])

@php
    $delay = $index * ($showIndexLabel ? 80 : 45);
    $revealClass = $revealIn ? 'reveal in' : 'reveal';
    $sku = 'AU-' . str_pad((string) $product->id, 3, '0', STR_PAD_LEFT);
@endphp

<article {{ $attributes->merge(['class' => "art-card h-100 p-3 {$revealClass}"]) }} style="transition-delay: {{ $delay }}ms;">
    <div class="art-card-inner">
        @if (! $compact)
            <div class="d-flex justify-content-between align-items-center {{ $showIndexLabel ? 'mb-3' : 'mb-2' }}">
                @if ($showIndexLabel)
                    <span class="font-mono small text-muted">0{{ $index + 1 }} &middot; {{ strtoupper($product->jenis) }}</span>
                @else
                    <span class="font-mono small text-muted">{{ $sku }}</span>
                @endif

                <x-ui.badge :badge-class="$product->statusBadgeClass()" dot>
                    {{ $product->commercialStatusLabel() }}
                </x-ui.badge>
            </div>
        @endif

        <a href="{{ route('public.show', $product->id) }}" class="art-card-stage {{ $bentoHero ? 'bento-card-stage' : '' }} mb-3 d-block">
            <img
                src="{{ $product->gambar_url }}"
                alt="{{ $product->nama_alat }}"
                class="art-card-img"
                loading="lazy"
            >
        </a>

        @if (! $showIndexLabel)
            <div class="font-mono text-accent mb-1" style="font-size: 0.7rem; letter-spacing: 0.08em;">
                {{ strtoupper($product->jenis) }}
            </div>
        @endif

        <h3 class="{{ $showIndexLabel ? 'h5' : 'h6' }} fw-bold mb-1">
            <a href="{{ route('public.show', $product->id) }}" class="text-decoration-none text-white stretched-link">
                {{ $product->nama_alat }}
            </a>
        </h3>

        @if ($compact)
            <div class="font-mono small text-muted mt-auto">{{ $product->formattedHarga() }}</div>
        @else
            <p class="text-muted small mb-3" @if (! $showIndexLabel) style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.5em;" @endif>
                {{ $product->tagline ?? ($product->merk . ' ' . $product->jenis) }}
            </p>

            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center position-relative" style="border-color: var(--border) !important; z-index: 4;">
                @if ($showIndexLabel)
                    <span class="font-mono fw-semibold text-white">{{ $product->formattedHarga() }}</span>
                    <x-ui.button
                        variant="accent"
                        size="sm"
                        class="px-3"
                        data-add-to-bag
                        :data-id="$product->id"
                        :data-nama="$product->nama_alat"
                        :data-harga="$product->harga"
                        :data-gambar="$product->gambar_url"
                    >
                        <i class="bi bi-bag-plus me-1"></i> Add
                    </x-ui.button>
                @else
                    <div>
                        <div class="font-mono fw-semibold text-white small">{{ $product->formattedHarga() }}</div>
                        <div class="text-muted" style="font-size: 0.7rem;">{{ $product->commercialGradeLabel() }}</div>
                    </div>
                    <div class="d-flex gap-1">
                        <x-ui.button
                            variant="accent"
                            size="sm"
                            class="px-2"
                            title="Tambah ke Audio Bag"
                            aria-label="Tambah {{ $product->nama_alat }} ke Audio Bag"
                            data-add-to-bag
                            :data-id="$product->id"
                            :data-nama="$product->nama_alat"
                            :data-harga="$product->harga"
                            :data-gambar="$product->gambar_url"
                        >
                            <i class="bi bi-bag-plus"></i>
                        </x-ui.button>
                        <x-ui.button
                            variant="outline"
                            size="sm"
                            :href="route('public.show', $product->id)"
                            class="px-2"
                            arrow
                            aria-label="Spesifikasi {{ $product->nama_alat }}"
                        />
                    </div>
                @endif
            </div>
        @endif
    </div>
</article>
