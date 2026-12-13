@extends('layouts.public')

@section('title', $alat->nama_alat . ' — Auralis Acoustics')

@section('content')
    <div class="container py-5">
        <div class="mb-4 reveal">
            <x-ui.button variant="outline" size="sm" :href="route('public.products')">
                <i class="bi bi-arrow-left me-1"></i> Back to Products
            </x-ui.button>
        </div>

        <x-ui.card class="overflow-hidden reveal mb-5" padding="p-0">
            <div class="row g-0">
                <div class="col-lg-6 d-flex align-items-center justify-content-center p-4" style="background: #FFFFFF; border-right: 1px solid var(--border);">
                    <img
                        src="{{ $alat->gambar_url }}"
                        alt="{{ $alat->nama_alat }}"
                        class="img-fluid rounded-3"
                        style="max-height: 430px; width: 100%; object-fit: cover;"
                    >
                </div>

                <div class="col-lg-6">
                    <div class="card-body p-4 p-lg-5 d-flex flex-column h-100">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <span class="section-label"><b>{{ strtoupper($alat->merk) }} /</b> {{ strtoupper($alat->jenis) }}</span>
                            <x-ui.badge :badge-class="$alat->statusBadgeClass()" dot>
                                {{ $alat->commercialStatusLabel() }}
                            </x-ui.badge>
                        </div>

                        <h1 class="h2 fw-bold mb-2">{{ $alat->nama_alat }}</h1>

                        @if ($alat->tagline)
                            <p class="text-accent fw-medium mb-3">{{ $alat->tagline }}</p>
                        @endif

                        <div class="fs-3 fw-bold font-display mb-3">{{ $alat->formattedHarga() }}</div>

                        <p class="text-muted mb-4">
                            {{ $alat->deskripsi ?: 'Perangkat audio presisi tinggi dari Auralis Acoustics yang dikalibrasi untuk performa studio dan home cinema.' }}
                        </p>

                        <div class="d-flex flex-wrap align-items-center gap-3 mb-4 pb-4 border-bottom" style="border-color: var(--border) !important;">
                            <div class="d-flex align-items-center gap-2">
                                <label for="detail-qty" class="small text-muted mb-0">Qty</label>
                                <input
                                    type="number"
                                    id="detail-qty"
                                    value="1"
                                    min="1"
                                    max="50"
                                    class="form-control form-control-sm text-center font-mono"
                                    style="width: 72px;"
                                >
                            </div>

                            <x-ui.button
                                class="px-4 py-2 flex-grow-1 flex-sm-grow-0"
                                data-add-to-bag
                                :data-id="$alat->id"
                                :data-nama="$alat->nama_alat"
                                :data-harga="$alat->harga"
                                :data-gambar="$alat->gambar_url"
                            >
                                <i class="bi bi-bag-plus me-1"></i> Add to Audio Bag
                            </x-ui.button>

                            <x-ui.button
                                variant="outline"
                                class="px-3 py-2"
                                data-bs-toggle="offcanvas"
                                data-bs-target="#audioBagDrawer"
                            >
                                Checkout
                            </x-ui.button>
                        </div>

                        <div class="section-label mb-3"><b>SPEC /</b> TECHNICAL DATA</div>

                        @php
                            $baseRows = [
                                'Model SKU' => 'AU-' . str_pad((string) $alat->id, 3, '0', STR_PAD_LEFT),
                                'Brand Series' => $alat->merk,
                                'Category' => $alat->jenis,
                            ];
                            $specRows = array_merge($baseRows, $alat->parsedSpecs());
                        @endphp

                        <x-ui.spec-table :rows="$specRows">
                            <tr>
                                <th class="text-muted w-40" style="background-color: var(--surface-2);">Condition Grade</th>
                                <td>
                                    <x-ui.badge :badge-class="$alat->kondisiBadgeClass()">
                                        {{ $alat->commercialGradeLabel() }}
                                    </x-ui.badge>
                                </td>
                            </tr>
                        </x-ui.spec-table>
                    </div>
                </div>
            </div>
        </x-ui.card>

        @if ($relatedProducts->isNotEmpty())
            <div class="pt-3 reveal">
                <x-ui.section-header
                    class="mb-4"
                    number="PAIR WITH /"
                    eyebrow="COMPATIBLE GEAR"
                    title="Perangkat pendukung yang direkomendasikan"
                />
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                    @foreach ($relatedProducts as $rel)
                        <div class="col">
                            <x-ui.product-card :product="$rel" :index="$loop->index" compact reveal-in />
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
