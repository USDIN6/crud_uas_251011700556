<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <title>Store Portal Login — Auralis Acoustics</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background:
                radial-gradient(650px circle at 50% 25%, rgba(139, 92, 246, 0.22), transparent 60%),
                var(--bg);
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.6);
        }
    </style>
</head>
<body>
    <main class="card login-card overflow-hidden">
        <div class="card-header p-4 text-center">
            <div class="section-label justify-content-center mb-2">
                <b>AURALIS /</b> STORE CONSOLE
            </div>
            <h1 class="h3 fw-bold mb-1">Portal Login</h1>
            <p class="small text-muted mb-0">Masuk untuk mengelola katalog produk &amp; pesanan</p>
        </div>

        <div class="card-body p-4">
            @if (session('success'))
                <x-ui.alert type="success" class="py-2 small">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                </x-ui.alert>
            @endif

            @if ($errors->any())
                <x-ui.alert type="danger" :dismissible="false" class="py-2 small">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
                </x-ui.alert>
            @endif

            <form action="{{ route('login.process') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label small fw-semibold">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person text-muted"></i></span>
                        <input
                            type="text"
                            class="form-control @error('username') is-invalid @enderror"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username"
                            autocomplete="username"
                            autocorrect="off"
                            autocapitalize="none"
                            spellcheck="false"
                            enterkeyhint="next"
                            @error('username') aria-invalid="true" aria-describedby="username-error" @enderror
                            autofocus
                            required
                        >
                    </div>
                    @error('username')
                        <div id="username-error" class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock text-muted"></i></span>
                        <input
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            enterkeyhint="done"
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                            required
                        >
                        <x-ui.button
                            variant="outline"
                            data-toggle-password="password"
                            aria-pressed="false"
                            aria-label="Tampilkan password"
                        >
                            <i class="bi bi-eye"></i>
                        </x-ui.button>
                    </div>
                    @error('password')
                        <div id="password-error" class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label small text-muted" for="remember">Ingat sesi saya</label>
                </div>

                <x-ui.button type="submit" class="w-100 py-2" arrow>
                    Sign In
                </x-ui.button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('home') }}" class="text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Storefront
                </a>
            </div>
        </div>

        <div class="card-footer text-center py-2">
            <small class="font-mono text-muted" style="font-size: 0.74rem;">AURALIS ACOUSTICS &middot; INTERNAL CONSOLE</small>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/artcraft.js') }}"></script>
</body>
</html>
