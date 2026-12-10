<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Dunia19Tahun</title>

    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    @include('partials.base-styles')
    @include('partials.ui-styles')

    <style>
        body { min-height: 100vh; }
        .login-wrap { min-height: 100vh; display: grid; grid-template-columns: 1.05fr 1fr; }
        .login-side { position: relative; overflow: hidden; padding: 48px; display: flex; flex-direction: column; justify-content: space-between; }
        .login-side::before, .login-side::after { content: ""; position: absolute; border-radius: 50%; background: rgba(255,255,255,.08); }
        .login-side::before { width: 420px; height: 420px; right: -140px; top: -120px; }
        .login-side::after { width: 300px; height: 300px; left: -100px; bottom: -110px; }
        .login-side > * { position: relative; z-index: 1; }
        .glass { background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.2); border-radius: 16px; padding: 16px 18px; backdrop-filter: blur(6px); }
        .login-form-area { display: grid; place-items: center; padding: 40px 24px; }
        .login-card { width: 100%; max-width: 410px; }
        .password-toggle { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); border: 0; background: transparent; color: #a1a5b5; padding: 6px; }
        .password-toggle:hover { color: var(--primary); }
        @media (max-width: 991px) {
            .login-wrap { grid-template-columns: 1fr; }
            .login-side { display: none; }
        }
    </style>
</head>
<body>
<div class="login-wrap">

    <section class="login-side hero-gradient">
        <div class="d-flex align-items-center gap-3">
            <div class="brand-logo" style="background:#fff;color:#635bff;">A</div>
            <div>
                <div class="brand-name">Dunia19Tahun</div>
                <div style="font-size:11px;opacity:.8;">AFFILIATE AGENCY</div>
            </div>
        </div>

        <div>
            <span class="badge bg-white text-dark mb-3">PANEL ADMINISTRATOR</span>
            <h1 class="fw-bold mb-3" style="font-size:36px;letter-spacing:-1px;line-height:1.15;">
                Kelola seluruh konten<br>agensi dalam satu tempat.
            </h1>
            <p style="max-width:440px;opacity:.88;" class="mb-4">
                Atur artikel, layanan, galeri, profil perusahaan, akun affiliate,
                hingga cetak laporan PDF dengan mudah.
            </p>

            <div class="row g-3" style="max-width:480px;">
                <div class="col-6">
                    <div class="glass">
                        <div class="fw-bold fs-5">CRUD</div>
                        <div class="small" style="opacity:.85;">Kelola semua data website</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="glass">
                        <div class="fw-bold fs-5">PDF</div>
                        <div class="small" style="opacity:.85;">Report siap cetak</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="small" style="opacity:.75;">Consistency. Discipline. Responsibility</div>
    </section>

    <section class="login-form-area">
        <div class="login-card">
            <div class="d-lg-none d-flex align-items-center gap-3 mb-4">
                <div class="brand-logo">A</div>
                <div>
                    <div class="brand-name">Dunia19Tahun</div>
                    <div class="brand-caption">AFFILIATE AGENCY</div>
                </div>
            </div>

            <h2 class="fw-bold mb-1" style="letter-spacing:-.6px;">Selamat datang 👋</h2>
            <p class="muted mb-4">Masuk ke panel admin untuk mengelola website.</p>

            @if (session('success'))
                <div class="alert alert-success rounded-4 border-0 d-flex gap-2 align-items-center small">
                    <x-icon name="check-circle" size="18" /> {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-warning rounded-4 border-0 d-flex gap-2 align-items-center small">
                    <x-icon name="alert" size="18" /> {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-icon">
                        <x-icon name="mail" />
                        <input type="email" name="email" id="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@dunia19tahun.com" autofocus autocomplete="username">
                    </div>
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-icon position-relative">
                        <x-icon name="lock" />
                        <input type="password" name="password" id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password" autocomplete="current-password" style="padding-right:44px;">
                        <button type="button" class="password-toggle" id="togglePassword" aria-label="Tampilkan password">
                            <span class="show-icon"><x-icon name="eye" /></span>
                            <span class="hide-icon d-none"><x-icon name="eye-off" /></span>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    Masuk ke Dashboard <x-icon name="arrow-right" size="16" />
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('dashboard') }}" class="small text-decoration-none d-inline-flex align-items-center gap-1">
                    <x-icon name="arrow-left" size="14" /> Kembali ke website
                </a>
            </div>
        </div>
    </section>
</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const input = document.getElementById('password');
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        this.querySelector('.show-icon').classList.toggle('d-none', show);
        this.querySelector('.hide-icon').classList.toggle('d-none', !show);
    });
</script>
</body>
</html>
