@extends('layouts.admin')

@section('title', 'Detail Produk — Auralis Console')
@section('page-title', 'Detail Produk Audio')

@section('content')
    <x-ui.card padding="p-0">
        <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
            <div>
                <div class="section-label mb-1"><b>SKU /</b> AU-{{ str_pad((string) $alatMusik->id, 3, '0', STR_PAD_LEFT) }}</div>
                <h2 class="h6 fw-bold mb-0">{{ $alatMusik->nama_alat }}</h2>
            </div>
            <div class="d-flex gap-2">
                <x-ui.button variant="success" size="sm" :href="route('admin.alat-musik.edit', $alatMusik)">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                </x-ui.button>
                <x-ui.button variant="outline" size="sm" :href="route('admin.alat-musik.index')">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </x-ui.button>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="row g-4 align-items-start">
                <div class="col-md-4">
                    <img
                        src="{{ $alatMusik->gambar_url }}"
                        alt="{{ $alatMusik->nama_alat }}"
                        class="img-fluid rounded border w-100"
                        style="max-height: 280px; object-fit: cover; background: #fff; border-color: var(--border) !important;"
                    >
                </div>
                <div class="col-md-8">
                    @php
                        $rows = [
                            'Model SKU' => 'AU-' . str_pad((string) $alatMusik->id, 3, '0', STR_PAD_LEFT),
                            'Model' => $alatMusik->nama_alat,
                            'Kategori' => $alatMusik->jenis,
                            'Brand' => $alatMusik->merk,
                            'Harga' => $alatMusik->formattedHarga(),
                        ];
                        if ($alatMusik->deskripsi) {
                            $rows['Deskripsi'] = $alatMusik->deskripsi;
                        }
                        $rows = array_merge($rows, $alatMusik->parsedSpecs());
                    @endphp

                    <x-ui.spec-table :rows="$rows" key-width="w-25">
                        <tr>
                            <th class="text-muted w-25" style="background-color: var(--surface-2);">Grade</th>
                            <td>
                                <x-ui.badge :badge-class="$alatMusik->kondisiBadgeClass()">{{ $alatMusik->commercialGradeLabel() }}</x-ui.badge>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted w-25" style="background-color: var(--surface-2);">Status</th>
                            <td>
                                <x-ui.badge :badge-class="$alatMusik->statusBadgeClass()">{{ $alatMusik->commercialStatusLabel() }}</x-ui.badge>
                            </td>
                        </tr>
                    </x-ui.spec-table>
                </div>
            </div>
        </div>
    </x-ui.card>
@endsection
