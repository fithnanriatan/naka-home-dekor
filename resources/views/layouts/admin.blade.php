<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - NAKA HOME DEKOR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --brand-900: #0b3b66;
            --brand-700: #123f6d;
            --brand-600: #1768b3;
            --brand-500: #2e86d6;
            --brand-100: #eaf3fb;
            --ink: #1f2937;
            --muted: #6b7280;
            --bg: #f4f7fb;
        }

        body {
            background-color: var(--bg);
            color: var(--ink);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        a { color: var(--brand-600); }
        a:hover { color: var(--brand-700); }

        .btn-primary {
            background-color: var(--brand-600);
            border-color: var(--brand-600);
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--brand-700);
            border-color: var(--brand-700);
        }
        .btn-outline-primary {
            color: var(--brand-600);
            border-color: var(--brand-600);
        }
        .btn-outline-primary:hover {
            background-color: var(--brand-600);
            border-color: var(--brand-600);
        }
        .btn-check:checked + .btn-outline-primary,
        .btn-check:active + .btn-outline-primary {
            background-color: var(--brand-600);
            border-color: var(--brand-600);
            color: #fff;
        }
        .text-primary { color: var(--brand-600) !important; }
        .bg-primary { background-color: var(--brand-600) !important; }
        .border-primary { border-color: var(--brand-600) !important; }
        .badge.text-bg-primary { background-color: var(--brand-600) !important; }

        .form-control:focus, .form-select:focus {
            border-color: var(--brand-500);
            box-shadow: 0 0 0 .2rem rgba(46, 134, 214, .15);
        }

        .pagination .page-link { color: var(--brand-600); }
        .pagination .page-item.active .page-link {
            background-color: var(--brand-600);
            border-color: var(--brand-600);
        }

        /* Sidebar */
        .sidebar {
            width: 256px;
            min-height: 100vh;
            background: linear-gradient(180deg, var(--brand-900), var(--brand-700));
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 1040;
            transition: transform .2s ease;
            overflow-y: auto;
        }
        .sidebar-brand {
            color: #fff;
            font-weight: 700;
            font-size: 1.02rem;
            padding: 1.2rem 1.25rem 1rem;
            display: flex;
            align-items: center;
            gap: .6rem;
            border-bottom: 1px solid rgba(255,255,255,.12);
            text-decoration: none;
        }
        .sidebar-brand:hover { color: #fff; }
        .sidebar-brand .bi { font-size: 1.25rem; }
        .sidebar-section-label {
            color: rgba(255,255,255,.45);
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            padding: 1rem .9rem .35rem;
        }
        .sidebar-nav { padding: .5rem .75rem 1.25rem; list-style: none; margin: 0; }
        .sidebar-nav .nav-link {
            color: rgba(255,255,255,.8);
            padding: .62rem .9rem;
            border-radius: .55rem;
            display: flex;
            align-items: center;
            gap: .65rem;
            font-size: .92rem;
            margin-bottom: .15rem;
            transition: background-color .15s ease, color .15s ease;
        }
        .sidebar-nav .nav-link:hover { background-color: rgba(255,255,255,.1); color: #fff; }
        .sidebar-nav .nav-link.active {
            background-color: var(--brand-100);
            color: var(--brand-700);
            font-weight: 600;
        }
        .sidebar-nav .nav-badge {
            font-size: .7rem;
            margin-left: auto;
            padding: .2rem .5rem;
            border-radius: 999px;
        }

        .main-wrapper { margin-left: 256px; min-height: 100vh; display: flex; flex-direction: column; }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e5e9f0;
            padding: .75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        .topbar .page-title { font-weight: 600; font-size: 1.05rem; color: var(--ink); margin: 0; }

        .content { padding: 1.5rem; flex: 1; }

        .card { border: 1px solid #e9edf3; border-radius: .75rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
        .card-header { background-color: #fff; border-bottom: 1px solid #eef1f6; font-weight: 600; padding: .85rem 1.1rem; }

        .avatar-circle {
            width: 36px; height: 36px; border-radius: 50%;
            background-color: var(--brand-100); color: var(--brand-700);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .85rem; flex-shrink: 0;
        }

        .credential-box {
            background-color: #fff;
            border: 1px dashed #b6d4ef;
            border-radius: .5rem;
            padding: .6rem .9rem;
            font-size: .9rem;
        }

        .sidebar-toggle { display: none; }

        /* Mobile Bottom Navigation */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            background: #fff;
            border-top: 1px solid #e5e9f0;
            box-shadow: 0 -4px 16px rgba(15, 23, 42, .06);
            z-index: 1030;
            display: flex;
            justify-content: space-around;
            padding: .4rem .25rem calc(.4rem + env(safe-area-inset-bottom, 0px));
        }
        .mobile-bottom-nav a,
        .mobile-bottom-nav button {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: .15rem;
            color: var(--muted);
            text-decoration: none;
            font-size: .72rem;
            font-weight: 500;
            background: transparent;
            border: 0;
            padding: .25rem 0;
        }
        .mobile-bottom-nav a.active {
            color: var(--brand-600);
            font-weight: 600;
        }
        .mobile-bottom-nav .bi { font-size: 1.2rem; line-height: 1; }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .sidebar-toggle { display: inline-flex; }
            .topbar { padding: .65rem 1rem; }
            .content { padding: 1rem 1rem 5.5rem; }
        }

        .sidebar-backdrop {
            display: none;
            position: fixed; inset: 0; background: rgba(0,0,0,.35); z-index: 1035;
        }
        .sidebar-backdrop.show { display: block; }
    </style>

    @stack('styles')
</head>
<body>
    @php
        $navActiveProjectsCount = \App\Models\Project::where('status', \App\Models\Project::STATUS_IN_PROGRESS)->count();
        $navHiddenReviewsCount = \App\Models\Review::where('is_approved', false)->count();
    @endphp

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <aside class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <i class="bi bi-hammer"></i>
            <span>NAKA HOME DEKOR</span>
        </a>
        <ul class="sidebar-nav">
            <li class="sidebar-section-label">Operasional</li>
            <li>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.projects.index') }}" class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                    <i class="bi bi-kanban"></i> Proyek
                    @if ($navActiveProjectsCount > 0)
                        <span class="nav-badge {{ request()->routeIs('admin.projects.*') ? 'bg-primary text-white' : 'bg-white bg-opacity-25 text-white' }}">
                            {{ $navActiveProjectsCount }}
                        </span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('admin.customers.index') }}" class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Pelanggan
                </a>
            </li>

            <li class="sidebar-section-label">Website & Konten</li>
            <li>
                <a href="{{ route('admin.portfolios.index') }}" class="nav-link {{ request()->routeIs('admin.portfolios.*') ? 'active' : '' }}">
                    <i class="bi bi-images"></i> Portofolio
                </a>
            </li>
            <li>
                <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <i class="bi bi-tools"></i> Layanan
                </a>
            </li>
            <li>
                <a href="{{ route('admin.reviews.index') }}" class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                    <i class="bi bi-star"></i> Ulasan
                    @if ($navHiddenReviewsCount > 0)
                        <span class="nav-badge bg-warning text-dark">{{ $navHiddenReviewsCount }}</span>
                    @endif
                </a>
            </li>

            <li class="sidebar-section-label">Tautan</li>
            <li>
                <a href="{{ route('home') }}" target="_blank" class="nav-link">
                    <i class="bi bi-box-arrow-up-right"></i> Lihat Website
                </a>
            </li>
        </ul>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="d-flex align-items-center gap-2 min-w-0">
                <button class="btn btn-sm btn-outline-secondary sidebar-toggle" id="sidebarToggle" type="button" aria-label="Buka Menu">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="page-title text-truncate">@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                @yield('page-actions')
                <div class="dropdown">
                    <button class="btn btn-link text-decoration-none d-flex align-items-center gap-2 p-1" type="button" data-bs-toggle="dropdown">
                        <span class="avatar-circle">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                        <span class="d-none d-sm-inline text-dark small fw-medium">{{ auth()->user()->name ?? 'Admin' }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                        <li><a class="dropdown-item" href="{{ route('home') }}" target="_blank"><i class="bi bi-globe me-2"></i>Lihat Website</a></li>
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
        </header>

        <main class="content">
            @include('partials.alerts')
            @yield('content')
        </main>
    </div>

    {{-- Bottom Navigation khusus Mobile --}}
    <nav class="mobile-bottom-nav d-lg-none" aria-label="Navigasi Mobile Admin">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span>Beranda</span>
        </a>
        <a href="{{ route('admin.projects.index') }}" class="{{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
            <i class="bi bi-kanban"></i>
            <span>Proyek</span>
        </a>
        <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Pelanggan</span>
        </a>
        <button type="button" id="mobileMenuBtn">
            <i class="bi bi-grid"></i>
            <span>Lainnya</span>
        </button>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const toggleBtn = document.getElementById('sidebarToggle');
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');

        function toggleSidebar() {
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        }

        toggleBtn?.addEventListener('click', toggleSidebar);
        mobileMenuBtn?.addEventListener('click', toggleSidebar);
        backdrop?.addEventListener('click', toggleSidebar);
    </script>
    @stack('scripts')
</body>
</html>
