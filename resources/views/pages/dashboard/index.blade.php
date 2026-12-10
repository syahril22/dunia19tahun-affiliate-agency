
@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-heading', 'Dashboard')

@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Ringkasan Agensi</h4>
        <p class="text-secondary mb-0">
            Pantau akun affiliate, anggota tim, dan target bulanan dalam satu halaman.
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-secondary small mb-2">Total Akun</div>
                    <h2 class="fw-bold mb-2">{{ $totalAccounts }}</h2>
                    <div class="small text-secondary">Seluruh akun terdaftar</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-secondary small mb-2">Anggota Tim</div>
                    <h2 class="fw-bold mb-2">{{ $totalMembers }}</h2>
                    <div class="small text-secondary">Penanggung jawab akun</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-secondary small mb-2">Akun Aktif</div>
                    <h2 class="fw-bold mb-2">{{ $totalActive }}</h2>
                    <div class="small text-secondary">Status akun aktif</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-secondary small mb-2">Target Produksi Konten Bulanan</div>
                    <h2 class="fw-bold mb-2">
                        {{ number_format($totalMonthlyTarget, 0, ',', '.') }}
                    </h2>
                    <div class="small text-secondary">Akumulasi target seluruh akun</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Distribusi Platform</h5>

                    <div class="d-flex justify-content-between mb-2">
                        <span>TikTok</span>
                        <strong>{{ $totalTikTok }} akun</strong>
                    </div>

                    <div class="progress mb-4" style="height: 10px;">
                        <div class="progress-bar"
                             role="progressbar"
                             style="width: {{ $totalAccounts > 0 ? ($totalTikTok / $totalAccounts) * 100 : 0 }}%; background:#635bff;">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Shopee</span>
                        <strong>{{ $totalShopee }} akun</strong>
                    </div>

                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-warning"
                             role="progressbar"
                             style="width: {{ $totalAccounts > 0 ? ($totalShopee / $totalAccounts) * 100 : 0 }}%;">
                        </div>
                    </div>

                    <p class="small text-secondary mt-3 mb-0">
                        Persentase dihitung otomatis berdasarkan jumlah akun di database.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Status Pengelolaan</h5>

                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-3"
                         style="background:#ecfdf3;">
                        <div>
                            <div class="fw-semibold">Aktif</div>
                            <div class="small text-secondary">Akun berstatus aktif</div>
                        </div>
                        <h4 class="fw-bold mb-0 text-success">{{ $totalActive }}</h4>
                    </div>

                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3"
                         style="background:#fff7ed;">
                        <div>
                            <div class="fw-semibold">Evaluasi</div>
                            <div class="small text-secondary">Akun yang perlu ditinjau</div>
                        </div>
                        <h4 class="fw-bold mb-0 text-warning">{{ $totalEvaluation }}</h4>
                    </div>

                    <a href="{{ route('affiliate-accounts.index') }}"
                       class="btn btn-outline-primary mt-4">
                        Lihat Semua Akun
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Akun</h5>
                    <p class="text-secondary small mb-0">
                        Lima akun terakhir yang ditambahkan.
                    </p>
                </div>

                <a href="{{ route('affiliate-accounts.index') }}"
                   class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr class="text-secondary small">
                            <th>Nama Akun</th>
                            <th>Platform</th>
                            <th>Penanggung Jawab</th>
                            <th>Target Bulanan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestAccounts as $account)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $account->account_name }}</div>
                                    <div class="small text-secondary">{{ $account->username }}</div>
                                </td>
                                <td>{{ $account->platform }}</td>
                                <td>{{ $account->responsible_person }}</td>
                                <td>{{ number_format($account->monthly_target, 0, ',', '.') }}</td>
                                <td>
                                    @if ($account->status === 'Aktif')
                                        <span class="badge rounded-pill text-bg-success">Aktif</span>
                                    @else
                                        <span class="badge rounded-pill text-bg-warning">Evaluasi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">
                                    Belum ada data akun. Periksa apakah seeder sudah dijalankan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
