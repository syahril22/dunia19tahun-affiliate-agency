<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Admin Dunia19Tahun</title>

    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">

    @include('partials.base-styles')
    @include('partials.ui-styles')

    <style>
        /* Sidebar admin: menu lebih banyak sehingga dibuat fleksibel & bisa discroll */
        .sidebar { display: flex; flex-direction: column; padding-bottom: 18px; }
        .sidebar .brand { margin-bottom: 26px; }
        .admin-nav { overflow-y: auto; flex: 1 1 auto; margin: 0 -6px; padding: 0 6px; flex-wrap: nowrap; }
        .admin-nav .nav-label { margin-top: 14px; }
        .admin-nav .nav-label:first-child { margin-top: 0; }
        .sidebar .nav-link { padding: 10px 14px; margin-bottom: 3px; }
        .sidebar-bottom { position: static; margin-top: 14px; }
        .brand-admin-tag { font-size: 9.5px; font-weight: 800; background: var(--primary-soft); color: var(--primary); padding: 2px 7px; border-radius: 6px; letter-spacing: .6px; }
    </style>

    @stack('styles')
</head>
<body>

    <aside class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="brand text-decoration-none text-reset">
            <div class="brand-logo">A</div>
            <div>
                <div class="brand-name">Dunia19Tahun</div>
                <div class="brand-caption d-flex align-items-center gap-2">
                    <span class="brand-admin-tag">ADMIN PANEL</span>
                </div>
            </div>
        </a>

        <nav class="nav flex-column admin-nav">
            <div class="nav-label">UTAMA</div>
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="grid" /></span> Dashboard
            </a>

            <div class="nav-label">KELOLA KONTEN</div>
            <a href="{{ route('admin.articles.index') }}"
               class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="article" /></span> Artikel
            </a>
            <a href="{{ route('admin.services.index') }}"
               class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="briefcase" /></span> Produk / Layanan
            </a>
            <a href="{{ route('admin.galleries.index') }}"
               class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="image" /></span> Galeri
            </a>

            <div class="nav-label">KELOLA AGENSI</div>
            <a href="{{ route('admin.company-profile.show') }}"
               class="nav-link {{ request()->routeIs('admin.company-profile.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="building" /></span> Profil Perusahaan
            </a>
            <a href="{{ route('admin.affiliate-accounts.index') }}"
               class="nav-link {{ request()->routeIs('admin.affiliate-accounts.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="phone" /></span> Akun Affiliate
            </a>
            <a href="{{ route('admin.employees.index') }}"
               class="nav-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="users" /></span> Anggota Tim
            </a>

            <div class="nav-label">LAPORAN & AKUN</div>
            <a href="{{ route('admin.reports.index') }}"
               class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="printer" /></span> Report PDF
            </a>
            <a href="{{ route('admin.account.edit') }}"
               class="nav-link {{ request()->routeIs('admin.account.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="user" /></span> Pengaturan Akun
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="avatar">{{ strtoupper(substr(session('admin_name', 'AD'), 0, 2)) }}</div>
                <div class="text-truncate">
                    <div class="fw-bold text-truncate">{{ session('admin_name') }}</div>
                    <div class="muted small text-truncate">{{ session('admin_email') }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-soft-danger w-100">
                    <x-icon name="logout" size="16" /> Logout
                </button>
            </form>
        </div>
    </aside>
    <div class="sidebar-backdrop"></div>

    <div class="workspace">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light border menu-toggle btn-icon"
                        id="menuToggle" type="button"
                        aria-label="Buka menu"><x-icon name="menu" /></button>

                <div>
                    <div class="page-title">@yield('page-heading', 'Dashboard')</div>
                    <div class="page-subtitle">@yield('page-subtitle', 'Panel pengelolaan website Dunia19Tahun.')</div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <a href="{{ route('dashboard') }}" target="_blank" class="btn btn-light border d-none d-md-inline-flex">
                    <x-icon name="external" size="16" /> Lihat Website
                </a>

                <div class="dropdown">
                    <button class="btn p-0 border-0 d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="text-end d-none d-sm-block">
                            <div class="fw-semibold">{{ session('admin_name') }}</div>
                            <div class="muted small">Administrator</div>
                        </div>
                        <div class="avatar">{{ strtoupper(substr(session('admin_name', 'AD'), 0, 2)) }}</div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 p-2 mt-2" style="min-width: 210px;">
                        <li>
                            <a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2" href="{{ route('admin.account.edit') }}">
                                <x-icon name="user" size="16" /> Pengaturan Akun
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2" href="{{ route('dashboard') }}" target="_blank">
                                <x-icon name="globe" size="16" /> Lihat Website
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2 text-danger">
                                    <x-icon name="logout" size="16" /> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="main-content">
            @yield('content')

            <div class="mt-4 muted small">
                Dunia19Tahun &copy; {{ date('Y') }} · Panel Administrator
            </div>
        </main>
    </div>

    {{-- Notifikasi (flash message) --}}
    @foreach (['success' => ['alert-success', 'check-circle'], 'error' => ['alert-danger', 'alert']] as $key => [$class, $icon])
        @if (session($key))
            <div class="alert {{ $class }} alert-float alert-dismissible fade show" role="alert">
                <x-icon :name="$icon" size="20" />
                <div class="flex-grow-1 pe-3">{{ session($key) }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
    @endforeach

    @if ($errors->any())
        <div class="alert alert-danger alert-float alert-dismissible fade show" role="alert">
            <x-icon name="alert" size="20" />
            <div class="flex-grow-1 pe-3">
                <strong>Data belum valid.</strong> {{ $errors->count() > 1 ? 'Periksa kembali isian yang ditandai merah.' : $errors->first() }}
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Modal konfirmasi hapus (dipakai semua menu) --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 p-2">
                <div class="modal-body text-center p-4">
                    <div class="stat-icon mx-auto mb-3" style="background:#fff1f1;color:#e5484d;width:60px;height:60px;border-radius:18px;">
                        <x-icon name="trash" size="26" />
                    </div>
                    <h5 class="fw-bold mb-2">Hapus data ini?</h5>
                    <p class="muted mb-0">
                        Data <strong id="deleteItemName" class="text-dark"></strong> akan dihapus permanen
                        dan tidak dapat dikembalikan.
                    </p>
                </div>
                <div class="d-flex gap-2 px-4 pb-4">
                    <button type="button" class="btn btn-light border flex-fill" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteForm" method="POST" class="flex-fill">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        // Sidebar mobile
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');

        if (menuToggle && sidebar) {
            menuToggle.addEventListener('click', () => sidebar.classList.toggle('show'));
            document.querySelector('.sidebar-backdrop').addEventListener('click', () => sidebar.classList.remove('show'));
        }

        // Modal konfirmasi hapus
        document.querySelectorAll('[data-delete-url]').forEach((button) => {
            button.addEventListener('click', () => {
                document.getElementById('deleteForm').action = button.dataset.deleteUrl;
                document.getElementById('deleteItemName').textContent = button.dataset.deleteName || 'ini';
                bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteModal')).show();
            });
        });

        // Preview gambar sebelum upload
        document.querySelectorAll('input[type=file][data-preview]').forEach((input) => {
            input.addEventListener('change', () => {
                const preview = document.querySelector(input.dataset.preview);
                const label = document.querySelector(input.dataset.label);
                const file = input.files[0];

                if (!file) return;

                if (label) label.textContent = file.name + ' (' + Math.round(file.size / 1024) + ' KB)';

                if (preview && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => { preview.src = e.target.result; preview.classList.add('show'); };
                    reader.readAsDataURL(file);
                }
            });
        });

        // Notifikasi hilang otomatis
        setTimeout(() => {
            document.querySelectorAll('.alert-float').forEach((el) => bootstrap.Alert.getOrCreateInstance(el).close());
        }, 5000);
    </script>

    @stack('scripts')
</body>
</html>
