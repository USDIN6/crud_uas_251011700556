{{-- Category Filter Pills --}}
<div class="d-flex flex-wrap gap-2 mb-4">
    <x-ui.filter-pill :href="route('public.products', request()->except(['jenis', 'page', 'partial']))" :active="! request()->filled('jenis')">
        All Hardware
    </x-ui.filter-pill>
    @foreach ($categories as $cat)
        <x-ui.filter-pill
            :href="route('public.products', array_merge(request()->except(['page', 'partial']), ['jenis' => $cat]))"
            :active="request('jenis') === $cat"
        >
            {{ $cat }}
        </x-ui.filter-pill>
    @endforeach
</div>

<div class="d-flex justify-content-between align-items-center mb-3 small text-muted">
    <span>Menampilkan <strong class="text-white">{{ $alatMusiks->count() }}</strong> dari <strong class="text-white">{{ $alatMusiks->total() }}</strong> perangkat audio</span>
    @if ($alatMusiks->hasPages())
        <span class="font-mono">Page {{ $alatMusiks->currentPage() }} / {{ $alatMusiks->lastPage() }}</span>
    @endif
</div>

@if ($alatMusiks->isEmpty())
    <x-ui.card class="text-center py-5" padding="p-4">
        <i class="bi bi-soundwave fs-1 text-muted d-block mb-2"></i>
        <h3 class="h5 fw-semibold">Belum ada data</h3>
        <p class="text-muted small mb-3">Tidak ada produk yang cocok dengan filter pencarian Anda.</p>
        <x-ui.button variant="outline" size="sm" :href="route('public.products')" class="js-lineup-link">
            Tampilkan Semua Produk
        </x-ui.button>
    </x-ui.card>
@else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        @foreach ($alatMusiks as $alat)
            <div class="col">
                <x-ui.product-card :product="$alat" :index="$loop->index" reveal-in />
            </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center js-lineup-pagination">
        {{ $alatMusiks->links('pagination::bootstrap-5') }}
    </div>
@endif
