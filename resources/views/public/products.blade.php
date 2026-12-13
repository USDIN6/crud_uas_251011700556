@extends('layouts.public')

@section('title', 'Products — Auralis Acoustics')

@section('content')
    <section class="container py-5">
        <x-ui.section-header
            class="mb-4 reveal"
            number="CATALOG /"
            eyebrow="ALL HARDWARE"
            title="Auralis Audio Lineup"
            subtitle="Pilih kategori, cari model, atau telusuri halaman tanpa reload."
            tag="h1"
        >
            <x-slot:actions>
                <search>
                    <form id="lineup-search-form" action="{{ route('public.products') }}" method="GET" class="d-flex flex-wrap gap-2">
                        <input type="hidden" id="lineup-jenis-input" name="jenis" value="{{ request('jenis') }}">
                        <label for="search-q" class="visually-hidden">Cari model, seri, atau kategori</label>
                        <input
                            type="search"
                            id="search-q"
                            name="q"
                            class="form-control form-control-sm"
                            style="min-width: 210px;"
                            placeholder="Cari model atau kategori..."
                            autocorrect="off"
                            autocapitalize="none"
                            spellcheck="false"
                            value="{{ request('q') }}"
                        >
                        <label for="filter-status" class="visually-hidden">Filter ketersediaan</label>
                        <select id="filter-status" name="status" class="form-select form-select-sm" style="width: auto;">
                            <option value="">All Availability</option>
                            <option value="Tersedia" {{ request('status') === 'Tersedia' ? 'selected' : '' }}>In Stock</option>
                            <option value="Dipakai" {{ request('status') === 'Dipakai' ? 'selected' : '' }}>Limited Demo</option>
                            <option value="Perbaikan" {{ request('status') === 'Perbaikan' ? 'selected' : '' }}>Pre-Order</option>
                        </select>
                        <label for="sort-by" class="visually-hidden">Urutkan produk</label>
                        <select id="sort-by" name="sort" class="form-select form-select-sm" style="width: auto;">
                            <option value="featured" {{ request('sort', 'featured') === 'featured' ? 'selected' : '' }}>Featured</option>
                            <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Newest</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                        <x-ui.button type="submit" size="sm" class="px-3">
                            <i class="bi bi-search me-1"></i> Filter
                        </x-ui.button>
                        <x-ui.button
                            variant="outline"
                            size="sm"
                            :href="route('public.products')"
                            id="lineup-reset-btn"
                            class="js-lineup-link {{ (request()->filled('q') || request()->filled('status') || request()->filled('jenis') || request()->filled('sort')) ? '' : 'd-none' }}"
                        >
                            Reset
                        </x-ui.button>
                    </form>
                </search>
            </x-slot:actions>
        </x-ui.section-header>

        <div id="lineup-container" style="transition: opacity 0.22s ease;">
            @include('public._lineup', ['alatMusiks' => $alatMusiks, 'categories' => $categories])
        </div>
    </section>
@endsection
