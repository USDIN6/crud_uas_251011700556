@extends('layouts.public')

@section('title', 'Lacak Pesanan — Auralis Acoustics')

@section('content')
    <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <x-ui.section-header
                    class="mb-4 reveal"
                    number="TRACK /"
                    eyebrow="ORDER STATUS"
                    title="Lacak Pesanan Anda"
                    subtitle="Masukkan kode pesanan (contoh: AUR-20261213-XXXX) untuk memantau status pemrosesan dan pengiriman."
                    center
                    tag="h1"
                />

                <x-ui.card class="mb-4 reveal">
                    <search>
                        <form action="{{ route('orders.track') }}" method="GET" class="row g-2 align-items-center">
                            <div class="col-sm-9">
                                <label for="track-code-input" class="visually-hidden">Kode Pesanan</label>
                                <input
                                    type="text"
                                    id="track-code-input"
                                    name="code"
                                    class="form-control font-mono"
                                    placeholder="Masukkan Kode Pesanan (mis. AUR-20261213-ABCD)"
                                    autocorrect="off"
                                    autocapitalize="characters"
                                    spellcheck="false"
                                    value="{{ $code }}"
                                    required
                                >
                            </div>
                            <div class="col-sm-3 d-grid">
                                <x-ui.button type="submit" class="py-2">
                                    <i class="bi bi-search me-1"></i> Lacak
                                </x-ui.button>
                            </div>
                        </form>
                    </search>

                    <div id="recent-order-hint" class="mt-3 d-none">
                        <span class="small text-muted me-2">Pesanan terakhir dari browser ini:</span>
                        <a href="#" id="recent-order-link" class="font-mono small text-accent text-decoration-none"></a>
                    </div>
                </x-ui.card>

                @if ($searched && ! $order)
                    <x-ui.card class="text-center reveal">
                        <i class="bi bi-exclamation-circle fs-2 text-warning d-block mb-2"></i>
                        <h2 class="h5 fw-bold mb-1">Pesanan Tidak Ditemukan</h2>
                        <p class="text-muted small mb-0">
                            Kode <span class="font-mono text-white">{{ $code }}</span> tidak terdaftar. Pastikan penulisan kode sudah benar sesuai bukti checkout Anda.
                        </p>
                    </x-ui.card>
                @elseif ($order)
                    @php
                        $steps = [
                            'Pending' => 'Order Placed',
                            'Confirmed' => 'Confirmed & QC',
                            'Shipped' => 'In Transit',
                            'Completed' => 'Delivered',
                        ];
                    @endphp

                    <x-ui.card class="reveal">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 pb-3 mb-4 border-bottom" style="border-color: var(--border) !important;">
                            <div>
                                <div class="section-label mb-1">ORDER CODE</div>
                                <h2 class="h4 fw-bold font-mono text-accent mb-1">{{ $order->order_code }}</h2>
                                <div class="small text-muted">
                                    Dibuat pada {{ $order->created_at?->translatedFormat('d F Y, H:i') }} WIB
                                </div>
                            </div>
                            <x-ui.badge :badge-class="$order->statusBadgeClass()" class="px-3 py-2 fs-6">
                                {{ $order->status }}
                            </x-ui.badge>
                        </div>

                        @if ($order->status === 'Cancelled')
                            <x-ui.alert type="danger" :dismissible="false" class="mb-4">
                                <i class="bi bi-x-circle me-1"></i> Pesanan ini telah dibatalkan. Silakan hubungi tim Auralis jika membutuhkan bantuan.
                            </x-ui.alert>
                        @else
                            <x-ui.stepper :steps="$steps" :current-status="$order->status" class="mb-4" />
                        @endif

                        <div class="row g-4">
                            <div class="col-md-5">
                                <div class="section-label mb-2">PENERIMA</div>
                                <div class="p-3 rounded-3 small" style="background: var(--surface-2); border: 1px solid var(--border);">
                                    <div class="fw-semibold text-white mb-1">{{ $order->customer_name }}</div>
                                    <div class="text-muted mb-1">{{ $order->shipping_address }}</div>
                                    @if ($order->notes)
                                        <div class="text-accent mt-2">Catatan: {{ $order->notes }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="section-label mb-2">DETAIL ITEM</div>
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle small mb-0">
                                        <thead>
                                            <tr>
                                                <th>Produk</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-end">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($order->items ?? [] as $item)
                                                <tr>
                                                    <td>{{ $item['nama_alat'] ?? 'Audio Hardware' }}</td>
                                                    <td class="text-center font-mono">{{ $item['qty'] ?? 1 }}</td>
                                                    <td class="text-end font-mono">Rp {{ number_format($item['subtotal'] ?? 0, 0, ',', '.') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="2" class="text-end">Total</th>
                                                <th class="text-end font-mono text-accent">{{ $order->formattedTotal() }}</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </x-ui.card>
                @endif
            </div>
        </div>
    </section>
@endsection
