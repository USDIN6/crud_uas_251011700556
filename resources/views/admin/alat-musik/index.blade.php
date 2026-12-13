@extends('layouts.admin')

@section('title', 'Audio Catalog — Auralis Console')
@section('page-title', 'Audio Product Catalog')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <x-ui.stat-card label="Total Models" :value="$stats['total']" :spotlight="false" />
        </div>
        <div class="col-6 col-md-3">
            <x-ui.stat-card label="In Stock" :value="$stats['tersedia']" color="success" :spotlight="false" />
        </div>
        <div class="col-6 col-md-3">
            <x-ui.stat-card label="Pending Orders" :value="$stats['orders_pending']" color="warning" :spotlight="false" />
        </div>
        <div class="col-6 col-md-3">
            <x-ui.stat-card
                label="Catalog Value"
                :value="'Rp ' . number_format($stats['catalog_value'], 0, ',', '.')"
                color="accent"
                mono
                :animate="false"
                :spotlight="false"
            />
        </div>
    </div>

    <x-ui.card padding="p-0">
        <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <div class="section-label mb-1"><b>CATALOG /</b> HARDWARE LINEUP</div>
                <h2 class="h6 fw-bold mb-0">Daftar Produk Audio</h2>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <x-ui.button size="sm" :href="route('admin.alat-musik.create')">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Produk
                </x-ui.button>
                <x-ui.button variant="accent" size="sm" :href="route('admin.alat-musik.pdf')">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </x-ui.button>
            </div>
        </div>

        <div class="card-body p-4">
            <div class="table-responsive">
                <table id="tabel-data" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th width="42">No</th>
                            <th width="72">SKU</th>
                            <th width="80">Preview</th>
                            <th>Model</th>
                            <th>Kategori</th>
                            <th>Brand</th>
                            <th>Harga</th>
                            <th>Grade</th>
                            <th>Status</th>
                            <th width="175">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($alatMusiks as $item)
                            <tr>
                                <td class="font-mono text-muted">{{ $loop->iteration }}</td>
                                <td class="font-mono">AU-{{ str_pad((string) $item->id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td class="text-center">
                                    <img
                                        src="{{ $item->gambar_url }}"
                                        alt="{{ $item->nama_alat }}"
                                        class="rounded border"
                                        style="width: 64px; height: 44px; object-fit: cover; background: #fff; border-color: var(--border) !important;"
                                    >
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $item->nama_alat }}</div>
                                    @if ($item->is_featured)
                                        <x-ui.badge style="font-size: 0.65rem;">Flagship</x-ui.badge>
                                    @endif
                                </td>
                                <td>{{ $item->jenis }}</td>
                                <td>{{ $item->merk }}</td>
                                <td class="font-mono small">{{ $item->formattedHarga() }}</td>
                                <td>
                                    <x-ui.badge :badge-class="$item->kondisiBadgeClass()">{{ $item->commercialGradeLabel() }}</x-ui.badge>
                                </td>
                                <td>
                                    <x-ui.badge :badge-class="$item->statusBadgeClass()">{{ $item->commercialStatusLabel() }}</x-ui.badge>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <x-ui.button variant="outline" size="sm" :href="route('admin.alat-musik.show', $item)" title="Detail" aria-label="Detail {{ $item->nama_alat }}">
                                            <i class="bi bi-eye"></i>
                                        </x-ui.button>
                                        <x-ui.button variant="success" size="sm" :href="route('admin.alat-musik.edit', $item)" title="Edit">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </x-ui.button>
                                        <form action="{{ route('admin.alat-musik.destroy', $item) }}" method="POST" class="d-inline" data-confirm="Yakin ingin menghapus {{ $item->nama_alat }}?">
                                            @csrf
                                            @method('DELETE')
                                            <x-ui.button type="submit" variant="danger" size="sm" title="Hapus">
                                                <i class="bi bi-trash"></i> Hapus
                                            </x-ui.button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </x-ui.card>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('#tabel-data').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/2.0.8/i18n/id.json'
                },
                columnDefs: [
                    { orderable: false, targets: [2, 9] }
                ]
            });
        });
    </script>
@endpush
