@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard Admin')
@section('page-subtitle', 'Ringkasan data dan menu pengelolaan website Dunia19Tahun.')

@section('content')
    {{-- Sambutan --}}
    <div class="hero-gradient rounded-4 p-4 p-md-5 mb-4 position-relative overflow-hidden">
        <div class="row align-items-center g-4 position-relative" style="z-index:1;">
            <div class="col-lg-8">
                <span class="badge bg-white text-dark mb-3">PANEL ADMINISTRATOR</span>
                <h2 class="fw-bold mb-2" style="letter-spacing:-.6px;">Halo, {{ session('admin_name') }}!</h2>
                <p class="mb-0" style="opacity:.9;max-width:560px;">
                    Kelola konten website, data agensi, dan cetak laporan PDF dari satu halaman.
                    Hari ini {{ now()->translatedFormat('l, d F Y') }}.
                </p>
            </div>
            <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="{{ route('admin.articles.create') }}" class="btn btn-light">
                    <x-icon name="plus" size="16" /> Tulis Artikel
                </a>
                <a href="{{ route('admin.reports.index') }}" class="btn" style="background:rgba(255,255,255,.16);color:#fff;border:1px solid rgba(255,255,255,.3);">
                    <x-icon name="printer" size="16" /> Cetak Laporan
                </a>
            </div>
        </div>
        <div style="position:absolute;width:320px;height:320px;border-radius:50%;background:rgba(255,255,255,.08);right:-90px;top:-130px;"></div>
    </div>

    {{-- Ringkasan jumlah data --}}
    @php
        $cards = [
            ['label' => 'Artikel', 'value' => $stats['articles'], 'note' => $stats['articles_published'] . ' publish · ' . $stats['articles_draft'] . ' draft', 'icon' => 'article', 'bg' => '#f0efff', 'color' => '#635bff', 'route' => 'admin.articles.index'],
            ['label' => 'Produk / Layanan', 'value' => $stats['services'], 'note' => $stats['services_active'] . ' layanan aktif', 'icon' => 'briefcase', 'bg' => '#ecfdf3', 'color' => '#12a150', 'route' => 'admin.services.index'],
            ['label' => 'Foto Galeri', 'value' => $stats['galleries'], 'note' => 'Dokumentasi kegiatan', 'icon' => 'image', 'bg' => '#fff7ed', 'color' => '#d97706', 'route' => 'admin.galleries.index'],
            ['label' => 'Akun Affiliate', 'value' => $stats['accounts'], 'note' => $stats['accounts_active'] . ' akun aktif', 'icon' => 'phone', 'bg' => '#eff6ff', 'color' => '#2563eb', 'route' => 'admin.affiliate-accounts.index'],
            ['label' => 'Anggota Tim', 'value' => $stats['employees'], 'note' => 'Penanggung jawab akun', 'icon' => 'users', 'bg' => '#fdf2f8', 'color' => '#db2777', 'route' => 'admin.employees.index'],
            ['label' => 'Target Konten/Bulan', 'value' => number_format($stats['monthly_target'], 0, ',', '.'), 'note' => 'Akumulasi seluruh akun', 'icon' => 'target', 'bg' => '#f2f3f7', 'color' => '#20243a', 'route' => 'admin.affiliate-accounts.index'],
        ];
    @endphp

    <div class="row g-3 mb-4">
        @foreach ($cards as $card)
            <div class="col-12 col-sm-6 col-xl-4">
                <a href="{{ route($card['route']) }}" class="text-decoration-none text-reset">
                    <div class="card-clean stat-card hover-lift">
                        <div class="stat-icon" style="background:{{ $card['bg'] }};color:{{ $card['color'] }};">
                            <x-icon :name="$card['icon']" size="22" />
                        </div>
                        <div class="min-w-0">
                            <div class="stat-label">{{ $card['label'] }}</div>
                            <div class="stat-value">{{ $card['value'] }}</div>
                            <div class="muted" style="font-size:11.5px;">{{ $card['note'] }}</div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- Menu pengelolaan sistem --}}
    <div class="card-clean p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="section-title mb-1">Menu Pengelolaan Sistem</h3>
                <p class="muted small mb-0">Akses cepat ke seluruh fitur pengelolaan.</p>
            </div>
        </div>

        @php
            $menus = [
                ['Artikel', 'Tulis & kelola artikel/berita', 'article', 'admin.articles.index'],
                ['Produk / Layanan', 'Paket layanan agensi', 'briefcase', 'admin.services.index'],
                ['Galeri', 'Foto kegiatan & produksi', 'image', 'admin.galleries.index'],
                ['Profil Perusahaan', 'Visi, misi & kontak', 'building', 'admin.company-profile.show'],
                ['Akun Affiliate', 'Portofolio akun TikTok/Shopee', 'phone', 'admin.affiliate-accounts.index'],
                ['Anggota Tim', 'Data karyawan agensi', 'users', 'admin.employees.index'],
                ['Report PDF', 'Cetak laporan data', 'printer', 'admin.reports.index'],
                ['Pengaturan Akun', 'Ubah nama & password', 'user', 'admin.account.edit'],
            ];
        @endphp

        <div class="row g-3">
            @foreach ($menus as [$name, $desc, $icon, $route])
                <div class="col-6 col-md-4 col-xl-3">
                    <a href="{{ route($route) }}" class="d-flex align-items-center gap-3 p-3 rounded-4 text-decoration-none text-reset hover-lift h-100"
                       style="background:#f7f8fc;border:1px solid #eef0f6;">
                        <span class="stat-icon" style="background:#fff;color:#635bff;width:42px;height:42px;border-radius:12px;border:1px solid #eceef5;">
                            <x-icon :name="$icon" size="19" />
                        </span>
                        <span class="min-w-0">
                            <span class="d-block fw-bold small">{{ $name }}</span>
                            <span class="d-block muted text-truncate" style="font-size:11.5px;">{{ $desc }}</span>
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <div class="row g-4">
        {{-- Artikel terbaru --}}
        <div class="col-xl-8">
            <div class="card-clean h-100">
                <div class="d-flex justify-content-between align-items-center p-4 pb-3">
                    <div>
                        <h3 class="section-title mb-1">Artikel Terbaru</h3>
                        <p class="muted small mb-0">5 artikel yang terakhir ditambahkan.</p>
                    </div>
                    <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-soft">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-clean">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestArticles as $article)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ $article->thumbnail_url }}" class="thumb" alt="">
                                            <a href="{{ route('admin.articles.edit', $article) }}" class="fw-semibold text-reset text-decoration-none line-clamp-2">{{ $article->title }}</a>
                                        </div>
                                    </td>
                                    <td><span class="badge-soft badge-primary">{{ $article->category }}</span></td>
                                    <td>
                                        <span class="badge-soft {{ $article->status === 'Publish' ? 'badge-success' : 'badge-muted' }}">{{ $article->status }}</span>
                                    </td>
                                    <td class="muted small text-nowrap">{{ optional($article->published_at)->translatedFormat('d M Y') ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="empty-state">Belum ada artikel.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Artikel per kategori --}}
        <div class="col-xl-4">
            <div class="card-clean p-4 h-100">
                <h3 class="section-title mb-1">Artikel per Kategori</h3>
                <p class="muted small mb-4">Distribusi jumlah artikel.</p>

                @php $max = max(1, $articlesByCategory->max() ?? 1); @endphp
                @forelse ($articlesByCategory as $category => $total)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold">{{ $category }}</span>
                            <span class="muted">{{ $total }} artikel</span>
                        </div>
                        <div class="progress" style="height:8px;border-radius:99px;background:#f0f1f6;">
                            <div class="progress-bar" style="width:{{ ($total / $max) * 100 }}%;background:#635bff;border-radius:99px;"></div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">Belum ada data.</div>
                @endforelse

                <hr class="my-4">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="section-title mb-0">Galeri Terbaru</h3>
                    <a href="{{ route('admin.galleries.index') }}" class="small text-decoration-none">Kelola</a>
                </div>
                <div class="row g-2">
                    @forelse ($latestGalleries as $gallery)
                        <div class="col-4">
                            <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" title="{{ $gallery->title }}"
                                 class="w-100 rounded-3" style="aspect-ratio:1;object-fit:cover;background:#f3f4f8;">
                        </div>
                    @empty
                        <div class="col-12 muted small">Belum ada foto.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
