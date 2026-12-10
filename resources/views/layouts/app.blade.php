
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Dunia19Tahun</title>

    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">

    @include('partials.base-styles')
    @include('partials.ui-styles')

    @stack('styles')
</head>
<body>

    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-logo">A</div>
            <div>
                <div class="brand-name">Dunia19Tahun</div>
                <div class="brand-caption">AFFILIATE AGENCY</div>
            </div>
        </div>

        <div class="nav-label">MENU UTAMA</div>

        <nav class="nav flex-column sidebar-scroll">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">▦</span> Dashboard
            </a>
            <a href="{{ route('affiliate-accounts.index') }}"
                class="nav-link {{ request()->routeIs('affiliate-accounts.*') ? 'active' : '' }}">
                <span class="nav-icon">▣</span> Akun Affiliate
            </a>
            <a href="{{ route('team.index') }}"
                class="nav-link {{ request()->routeIs('team.*') ? 'active' : '' }}">
                <span class="nav-icon">♧</span> Tim & Penanggung Jawab
            </a>
            <a href="{{ route('services.index') }}"
                class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">
                <span class="nav-icon">◈</span> Layanan
            </a>
            <a href="{{ route('articles.index') }}"
                class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">
                <span class="nav-icon">✎</span> Artikel
            </a>
            <a href="{{ route('galleries.index') }}"
                class="nav-link {{ request()->routeIs('galleries.*') ? 'active' : '' }}">
                <span class="nav-icon">▤</span> Galeri
            </a>
            <a href="{{ route('about.index') }}"
                class="nav-link {{ request()->routeIs('about.*') ? 'active' : '' }}">
                <span class="nav-icon">ⓘ</span> Tentang Kami
            </a>
        </nav>

        <div class="sidebar-bottom">
            @if (session('admin_logged_in'))
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="avatar">{{ strtoupper(substr(session('admin_name'), 0, 2)) }}</div>
                    <div class="text-truncate">
                        <div class="fw-bold text-truncate">{{ session('admin_name') }}</div>
                        <div class="muted small">Administrator</div>
                    </div>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary w-100">
                    <x-icon name="grid" size="16" /> Buka Panel Admin
                </a>
            @else
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="avatar">D19</div>
                    <div>
                        <div class="fw-bold">Dunia19Tahun</div>
                        <div class="muted small">Affiliate Agency</div>
                    </div>
                </div>
                <a href="{{ route('login') }}" class="btn btn-soft w-100">
                    <x-icon name="lock" size="16" /> Login Admin
                </a>
            @endif
        </div>
    </aside>

    <div class="workspace">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light border menu-toggle"
                        id="menuToggle" type="button"
                        aria-label="Buka menu">☰</button>

                <div>
                    <div class="page-title">@yield('page-heading', 'Dashboard')</div>
                    <div class="page-subtitle">
                        Selamat datang di pusat operasional Dunia19Tahun.
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                @if (session('admin_logged_in'))
                    <div class="text-end d-none d-sm-block">
                        <div class="fw-semibold">{{ session('admin_name') }}</div>
                        <div class="muted small">Administrator</div>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="avatar text-decoration-none" title="Panel Admin">
                        {{ strtoupper(substr(session('admin_name'), 0, 2)) }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm d-none d-sm-inline-flex">
                        <x-icon name="lock" size="15" /> Login Admin
                    </a>
                    <div class="avatar">D19</div>
                @endif
            </div>
        </header>

        <main class="main-content">
            @yield('content')
             @include('partials.footer')
        </main>

    </div>

    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');

        if (menuToggle && sidebar) {
            menuToggle.addEventListener('click', function () {
                sidebar.classList.toggle('show');
            });

            document.addEventListener('click', function (event) {
                if (
                    window.innerWidth <= 991 &&
                    !sidebar.contains(event.target) &&
                    !menuToggle.contains(event.target)
                ) {
                    sidebar.classList.remove('show');
                }
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
