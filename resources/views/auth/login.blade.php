<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - NAKA HOME DEKOR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-900: #0b3b66;
            --brand-700: #123f6d;
            --brand-600: #1768b3;
            --brand-100: #eaf3fb;
        }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f4f7fb 0%, #e6f0fa 100%);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border: 1px solid #e5ebf3;
            border-radius: 1rem;
            box-shadow: 0 12px 32px rgba(11, 59, 102, 0.08);
            background: #fff;
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, var(--brand-900), var(--brand-700));
            color: #fff;
            padding: 1.75rem 1.5rem 1.5rem;
            text-align: center;
        }
        .login-header .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.15);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: .75rem;
        }
        .btn-primary {
            background-color: var(--brand-600);
            border-color: var(--brand-600);
            padding: .65rem 1rem;
            font-weight: 600;
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--brand-700);
            border-color: var(--brand-700);
        }
        .form-control:focus {
            border-color: var(--brand-600);
            box-shadow: 0 0 0 .2rem rgba(23, 104, 179, .15);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <div class="brand-icon">
                <i class="bi bi-hammer"></i>
            </div>
            <h1 class="h5 fw-bold mb-1">NAKA HOME DEKOR</h1>
            <p class="small mb-0 opacity-75">Masuk untuk memantau progres proyek atau mengelola pesanan</p>
        </div>

        <div class="p-4">
            @if (session('status'))
                <div class="alert alert-success small py-2 mb-3">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger small py-2 mb-3">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    Username atau password tidak sesuai. Silakan periksa kembali.
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label fw-medium small">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-person"></i></span>
                        <input
                            id="username"
                            type="text"
                            name="username"
                            value="{{ old('username') }}"
                            class="form-control @error('username') is-invalid @enderror"
                            placeholder="Masukkan username Anda"
                            required
                            autofocus
                            autocomplete="username"
                        >
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-medium small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-lock"></i></span>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password"
                            required
                            autocomplete="current-password"
                        >
                        <button type="button" class="btn btn-outline-secondary" id="togglePassword" aria-label="Tampilkan password">
                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                        <label class="form-check-label small text-muted" for="remember_me">
                            Ingat saya di perangkat ini
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-3">
                    Masuk <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </form>

            <div class="border-top pt-3 mt-2 text-center">
                <p class="small text-muted mb-2">Lupa password atau belum menerima akun?</p>
                <a
                    href="https://wa.me/6281234567890?text={{ urlencode('Halo Admin NAKA HOME DEKOR, saya butuh bantuan untuk masuk / reset password akun proyek saya.') }}"
                    target="_blank"
                    class="btn btn-outline-success btn-sm w-100 mb-3"
                >
                    <i class="bi bi-whatsapp me-1"></i> Hubungi Admin via WhatsApp
                </a>
                <a href="{{ route('home') }}" class="text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            const icon = document.getElementById('togglePasswordIcon');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>
</body>
</html>
