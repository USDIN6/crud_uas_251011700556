@extends('layouts.admin')

@section('title', 'Customer Orders — Auralis Console')
@section('page-title', 'Customer Orders')

@section('content')
    <x-ui.card padding="p-0">
        <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
            <div>
                <div class="section-label mb-1"><b>DIRECT SALES /</b> INCOMING ORDERS</div>
                <h2 class="h6 fw-bold mb-0">Pesanan Pelanggan dari Storefront</h2>
            </div>
            <x-ui.badge class="font-mono">{{ $orders->count() }} Orders</x-ui.badge>
        </div>

        <div class="card-body p-4">
            @if ($orders->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-bag fs-1 d-block mb-2"></i>
                    <p class="mb-0 small">Belum ada pesanan pelanggan masuk dari Audio Bag.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table id="tabel-orders" class="table table-striped table-bordered align-middle w-100">
                        <thead>
                            <tr>
                                <th>Order Code</th>
                                <th>Pelanggan</th>
                                <th>Item Produk</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th width="180">Kelola</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td class="font-mono fw-semibold text-accent">{{ $order->order_code }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $order->customer_name }}</div>
                                        <div class="small text-muted">{{ $order->customer_email }} &middot; {{ $order->customer_phone }}</div>
                                        <div class="small text-muted">{{ $order->shipping_address }}</div>
                                    </td>
                                    <td>
                                        <ul class="list-unstyled mb-0 small">
                                            @foreach ($order->items ?? [] as $line)
                                                <li>
                                                    <span class="font-mono text-accent">{{ $line['qty'] ?? 1 }}x</span>
                                                    {{ $line['nama_alat'] ?? 'Audio Gear' }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td class="font-mono fw-semibold">{{ $order->formattedTotal() }}</td>
                                    <td>
                                        <x-ui.badge :badge-class="$order->statusBadgeClass()">{{ $order->status }}</x-ui.badge>
                                    </td>
                                    <td class="small text-muted">{{ $order->created_at?->translatedFormat('d M Y H:i') }}</td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="d-flex gap-1">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" class="form-select form-select-sm">
                                                    @foreach (\App\Models\Order::STATUS_OPTIONS as $st)
                                                        <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                                    @endforeach
                                                </select>
                                                <x-ui.button type="submit" variant="success" size="sm">Update</x-ui.button>
                                            </form>
                                            <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" data-confirm="Hapus pesanan {{ $order->order_code }}?">
                                                @csrf
                                                @method('DELETE')
                                                <x-ui.button type="submit" variant="danger" size="sm" class="w-100">Hapus</x-ui.button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </x-ui.card>
@endsection

@push('scripts')
    <script>
        $(function () {
            if ($('#tabel-orders').length) {
                $('#tabel-orders').DataTable({
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/2.0.8/i18n/id.json'
                    },
                    order: [[5, 'desc']],
                    columnDefs: [
                        { orderable: false, targets: [6] }
                    ]
                });
            }
        });
    </script>
@endpush
