<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Customer') - NAKA HOME DEKOR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --brand-900: #0b3b66;
            --brand-700: #123f6d;
            --brand-600: #1768b3;
            --brand-100: #eaf3fb;
            --ink: #1f2937;
            --bg: #f4f7fb;
        }

        body {
            background-color: var(--bg);
            color: var(--ink);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        a { color: var(--brand-600); }
        a:hover { color: var(--brand-700); }

        .btn-primary { background-color: var(--brand-600); border-color: var(--brand-600); }
        .btn-primary:hover, .btn-primary:focus { background-color: var(--brand-700); border-color: var(--brand-700); }
        .text-primary { color: var(--brand-600) !important; }

        .navbar-customer { background: linear-gradient(90deg, var(--brand-900), var(--brand-700)); }
        .navbar-customer .navbar-brand { color: #fff; font-weight: 700; display: flex; align-items: center; gap: .5rem; }
        .navbar-customer .nav-link { color: rgba(255,255,255,.85); }
        .navbar-customer .nav-link:hover, .navbar-customer .nav-link.active { color: #fff; }

        .avatar-circle {
            width: 36px; height: 36px; border-radius: 50%;
            background-color: var(--brand-100); color: var(--brand-700);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .85rem;
        }

        .card { border: 1px solid #e9edf3; border-radius: .65rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
        .card-header { background-color: #fff; border-bottom: 1px solid #eef1f6; font-weight: 600; }

        .content { padding: 1.5rem; }
    </style>

    @stack('styles')
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-customer">
        <div class="container">
            <a class="navbar-brand" href="{{ route('customer.dashboard') }}">
                <i class="bi bi-hammer"></i> NAKA HOME DEKOR
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#customerNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="customerNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}">
                            Proyek Saya
                        </a>
                    </li>
                </ul>
                <div class="dropdown">
                    <button class="gap-2 btn btn-link text-decoration-none d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                        <span class="avatar-circle">{{ strtoupper(substr(auth()->user()->name ?? 'C', 0, 1)) }}</span>
                        <span class="text-white d-none d-sm-inline">{{ auth()->user()->name ?? 'Customer' }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <main class="container content">
        @include('partials.alerts')
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>