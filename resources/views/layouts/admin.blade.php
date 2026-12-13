<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <title>@yield('title', 'Console — Auralis Acoustics')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <style>
        .admin-wrapper {
            min-height: 100vh;
            display: flex;
        }
        .main-content {
            flex-grow: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        {{-- Sidebar Desktop --}}
        <aside class="admin-sidebar d-none d-lg-flex flex-column p-3">
            <a href="{{ route('admin.alat-musik.index') }}" class="text-decoration-none text-white d-flex align-items-center gap-2 mb-4 px-2 pt-1">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3" style="width: 34px; height: 34px; background: rgba(139,92,246,0.18); border: 1px solid rgba(139,92,246,0.45);">
                    <i class="bi bi-soundwave text-accent"></i>
                </span>
                <div>
                    <div class="fw-bold font-display lh-sm">AURALIS</div>
                    <small class="font-mono text-muted" style="font-size: 0.68rem;">STORE CONSOLE</small>
                </div>
            </a>

            <ul class="nav flex-column mb-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.alat-musik.index') }}" class="nav-link {{ request()->routeIs('admin.alat-musik.*') ? 'active' : '' }}">
                        <i class="bi bi-speaker"></i>
                        <span>Audio Catalog</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="bi bi-bag-check"></i>
                        <span>Customer Orders</span>
                    </a>
                </li>
                <li class="nav-item mt-3 pt-3 border-top" style="border-color: var(--border) !important;">
                    <a href="{{ route('home') }}" class="nav-link">
                        <i class="bi bi-globe"></i>
                        <span>Live Storefront</span>
                    </a>
                </li>
            </ul>

            <div class="pt-3 border-top" style="border-color: var(--border) !important;">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <x-ui.button type="submit" variant="danger" size="sm" class="w-100">
                        <i class="bi bi-box-arrow-left me-1"></i> Logout
                    </x-ui.button>
                </form>
            </div>
        </aside>

        {{-- Sidebar Mobile Offcanvas --}}
        <div class="offcanvas offcanvas-start text-light" style="background-color: #0B0B0C; border-right: 1px solid var(--border);" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
            <div class="offcanvas-header border-bottom" style="border-color: var(--border) !important;">
                <h5 class="offcanvas-title fw-bold font-display" id="mobileSidebarLabel">
                    <i class="bi bi-soundwave text-accent me-1"></i> AURALIS CONSOLE
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column">
                <ul class="nav flex-column mb-auto gap-1">
                    <li class="nav-item">
                        <a href="{{ route('admin.alat-musik.index') }}" class="nav-link text-light">
                            <i class="bi bi-speaker me-2"></i> Audio Catalog
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.orders.index') }}" class="nav-link text-light">
                            <i class="bi bi-bag-check me-2"></i> Customer Orders
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link text-light">
                            <i class="bi bi-globe me-2"></i> Live Storefront
                        </a>
                    </li>
                </ul>
                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <x-ui.button type="submit" variant="danger" size="sm" class="w-100">
                        <i class="bi bi-box-arrow-left me-1"></i> Logout
                    </x-ui.button>
                </form>
            </div>
        </div>

        <div class="main-content">
            <header class="admin-topbar px-3 px-lg-4 py-3 d-flex justify-content-between align-items-center sticky-top">
                <div class="d-flex align-items-center gap-2">
                    <x-ui.button variant="outline" size="sm" class="d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Buka menu">
                        <i class="bi bi-list"></i>
                    </x-ui.button>
                    <h1 class="h5 fw-bold mb-0">@yield('page-title', 'Audio Catalog')</h1>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="small text-muted d-none d-sm-inline">
                        <i class="bi bi-person-circle me-1 text-accent"></i>
                        <strong class="text-white">{{ Auth::user()->name }}</strong>
                        <span class="font-mono">({{ Auth::user()->username }})</span>
                    </span>
                </div>
            </header>

            <main class="p-3 p-lg-4 flex-grow-1">
                @if (session('success'))
                    <x-ui.alert type="success">
                        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    </x-ui.alert>
                @endif

                @if ($errors->any())
                    <x-ui.alert type="danger">
                        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Terdapat kesalahan input:</div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </x-ui.alert>
                @endif

                @yield('content')
            </main>

            <footer class="border-top px-4 py-2 text-center small text-muted" style="border-color: var(--border) !important;">
                <span class="font-mono" style="font-size: 0.74rem;">&copy; {{ date('Y') }} AURALIS ACOUSTICS &middot; STORE MANAGEMENT SYSTEM</span>
            </footer>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('js/artcraft.js') }}"></script>
    @stack('scripts')
</body>
</html>
