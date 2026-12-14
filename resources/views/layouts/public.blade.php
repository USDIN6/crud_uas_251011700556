<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Auralis Acoustics — Precision Spatial & Studio Audio')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <div class="ambient-grid" aria-hidden="true"></div>
    <div class="art-nav-wrap px-2 px-md-3">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-dark art-navbar px-3 py-2">
                <a class="navbar-brand fw-bold d-flex align-items-center gap-2 font-display" href="{{ route('home') }}">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3" style="width: 32px; height: 32px; background: rgba(139,92,246,0.18); border: 1px solid rgba(139,92,246,0.45);">
                        <i class="bi bi-soundwave text-accent"></i>
                    </span>
                    <span style="letter-spacing: 0.04em;">AURALIS</span>
                </a>

                <div class="d-flex align-items-center gap-2 order-lg-3">
                    <x-ui.button
                        variant="outline"
                        size="sm"
                        class="position-relative px-3"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#audioBagDrawer"
                        aria-controls="audioBagDrawer"
                    >
                        <i class="bi bi-bag me-1"></i>
                        <span class="d-none d-sm-inline">Bag</span>
                        <span id="bag-count" class="badge rounded-pill ms-1 d-none" style="background: var(--accent); color: #fff;">0</span>
                    </x-ui.button>

                    <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigasi">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>

                <div class="collapse navbar-collapse order-lg-2" id="publicNavbar">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Overview</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.products', 'public.show', 'public.detail') ? 'active' : '' }}" href="{{ route('public.products') }}">Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}#acoustic-lab">Acoustics</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}#engineering">Engineering</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('orders.track') ? 'active' : '' }}" href="{{ route('orders.track') }}">
                                <i class="bi bi-truck me-1"></i> Lacak Pesanan
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <div id="scroll-blur-edge" class="scroll-blur-edge" aria-hidden="true"></div>

    {{-- Slide-over Audio Bag & Checkout Drawer --}}
    <x-ui.drawer id="audioBagDrawer" title="Audio Bag" number="AURALIS /" eyebrow="DIRECT ORDER">
        <div id="bag-feedback"></div>

        <div id="bag-empty" class="text-center py-5 my-auto">
            <i class="bi bi-bag fs-1 text-muted d-block mb-2"></i>
            <p class="fw-semibold mb-1">Audio Bag masih kosong</p>
            <p class="small text-muted mb-3">Pilih perangkat audio dari halaman Products untuk melakukan pemesanan.</p>
            <x-ui.button variant="accent" size="sm" :href="route('public.products')">Lihat Produk</x-ui.button>
        </div>

        <div id="bag-items" class="mb-3"></div>

        <div id="bag-checkout-wrap" class="mt-auto pt-3 border-top d-none" style="border-color: var(--border) !important;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted small">Estimasi Subtotal</span>
                <span id="bag-subtotal" class="fs-5 fw-bold font-display text-accent">Rp 0</span>
            </div>

            <form id="bag-checkout-form" action="{{ route('orders.store') }}" method="POST" class="d-grid gap-2">
                <div>
                    <label for="customer_name" class="form-label small mb-1">Nama Lengkap</label>
                    <input type="text" class="form-control form-control-sm" id="customer_name" name="customer_name" autocomplete="name" required placeholder="Nama penerima">
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label for="customer_email" class="form-label small mb-1">Email</label>
                        <input type="email" class="form-control form-control-sm" id="customer_email" name="customer_email" autocomplete="email" required placeholder="nama@email.com">
                    </div>
                    <div class="col-6">
                        <label for="customer_phone" class="form-label small mb-1">WhatsApp / Telp</label>
                        <input type="tel" class="form-control form-control-sm" id="customer_phone" name="customer_phone" autocomplete="tel" required placeholder="0812xxxx">
                    </div>
                </div>
                <div>
                    <label for="shipping_address" class="form-label small mb-1">Alamat Pengiriman</label>
                    <textarea class="form-control form-control-sm" id="shipping_address" name="shipping_address" rows="2" autocomplete="street-address" required placeholder="Alamat lengkap pengiriman atau studio"></textarea>
                </div>
                <div>
                    <label for="notes" class="form-label small mb-1">Catatan (Opsional)</label>
                    <input type="text" class="form-control form-control-sm" id="notes" name="notes" placeholder="Permintaan kalibrasi / instalasi">
                </div>
                <x-ui.button type="submit" id="bag-submit-btn" class="w-100 mt-2 py-2" arrow>
                    Place Order
                </x-ui.button>
            </form>
        </div>
    </x-ui.drawer>

    <x-ui.toast />

    <footer class="border-top mt-5 pt-5 pb-4" style="border-color: var(--border) !important; background-color: #080809;">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom" style="border-color: var(--border) !important;">
                <div class="col-md-4">
                    <div class="d-flex align-items-center gap-2 font-display fw-bold fs-5 mb-2">
                        <i class="bi bi-soundwave text-accent"></i>
                        <span style="letter-spacing: 0.04em;">AURALIS</span>
                    </div>
                    <p class="small text-muted mb-0" style="max-width: 34ch;">
                        Engineered acoustic systems, spatial cinema soundbars, and studio reference monitors crafted for uncolored precision.
                    </p>
                </div>
                <div class="col-6 col-md-2">
                    <div class="section-label mb-3">Products</div>
                    <ul class="list-unstyled small d-grid gap-2 mb-0">
                        <li><a href="{{ route('public.products', ['jenis' => 'Headphones']) }}" class="text-decoration-none text-muted">Headphones</a></li>
                        <li><a href="{{ route('public.products', ['jenis' => 'Soundbar']) }}" class="text-decoration-none text-muted">Spatial Soundbars</a></li>
                        <li><a href="{{ route('public.products', ['jenis' => 'Studio Monitor']) }}" class="text-decoration-none text-muted">Studio Monitors</a></li>
                        <li><a href="{{ route('public.products', ['jenis' => 'DAC & Amplifier']) }}" class="text-decoration-none text-muted">DAC &amp; Amps</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-3">
                    <div class="section-label mb-3">Customer Care</div>
                    <ul class="list-unstyled small d-grid gap-2 mb-0">
                        <li><a href="{{ route('orders.track') }}" class="text-decoration-none text-muted">Lacak Pesanan</a></li>
                        <li><a href="{{ route('home') }}#acoustic-lab" class="text-decoration-none text-muted">Spatial Engine 7.1.4</a></li>
                        <li><a href="{{ route('home') }}#engineering" class="text-decoration-none text-muted">Engineering Principles</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <div class="section-label mb-3">Listening Rooms</div>
                    <ul class="list-unstyled small text-muted d-grid gap-2 mb-0">
                        <li>Jakarta Flagship Acoustic Lounge</li>
                        <li>Bandung Reference Studio</li>
                        <li class="font-mono text-accent">hello@auralisaudio.com</li>
                    </ul>
                </div>
            </div>

            <div class="pt-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-muted">
                <span>&copy; {{ date('Y') }} Auralis Acoustics. All rights reserved.</span>
                <span class="font-mono" style="font-size: 0.76rem;">SPATIAL &middot; LOSSLESS &middot; REFERENCE AUDIO</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/artcraft.js') }}"></script>
</body>
</html>
