
@extends('layouts.app')

@section('title', 'Akun Affiliate')
@section('page-heading', 'Akun Affiliate')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-2">Portofolio Akun</h2>
            <p class="muted mb-0">
                Pantau akun, platform, niche, dan penanggung jawab dalam satu tempat.
            </p>
        </div>

        <span class="badge rounded-pill px-3 py-2"
              style="background:#eeedff;color:#635bff;">
            {{ $accounts->count() }} akun terdaftar
        </span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card-clean p-3">
                <div class="muted small mb-2">Total Akun</div>
                <div class="h3 fw-bold mb-0">
                    {{ $accounts->count() }}
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card-clean p-3">
                <div class="muted small mb-2">Akun TikTok</div>
                <div class="h3 fw-bold mb-0">
                    {{ $accounts->filter(fn ($account) => strtolower($account->platform) === 'tiktok')->count() }}
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card-clean p-3">
                <div class="muted small mb-2">Akun Shopee</div>
                <div class="h3 fw-bold mb-0">
                    {{ $accounts->filter(fn ($account) => strtolower($account->platform) === 'shopee')->count() }}
                </div>
            </div>
        </div>
    </div>

    <div class="card-clean p-3 p-md-4">
        <div class="mb-4">
            <h3 class="section-title mb-1">Semua Akun</h3>
            <p class="muted small mb-0">
                Pilih akun untuk melihat informasi lengkap dan monitoringnya.
            </p>
        </div>

        <div class="row g-4">
            @forelse ($accounts as $account)
                <div class="col-12 col-md-6 col-xl-4">
                    <article class="h-100 border rounded-4 overflow-hidden d-flex flex-column"
                             style="border-color:#eceef5 !important;">

                        <div style="height:190px;background:#f8f9fc;overflow:hidden;">
                            <img
                                src="{{ $account->image_url }}"
                                alt="Foto {{ $account->account_name }}"
                                style="width:100%;height:100%;object-fit:contain;object-position:center;display:block;"
                            >
                        </div>

                        <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <h3 class="h6 fw-bold mb-1">
                                        {{ $account->account_name }}
                                    </h3>
                                    <div class="muted small">
                                        {{ $account->username }}
                                    </div>
                                </div>

                                <span class="badge rounded-pill
                                    {{ strtolower($account->platform) === 'tiktok'
                                        ? 'text-bg-dark'
                                        : 'text-bg-warning' }}">
                                    {{ $account->platform }}
                                </span>
                            </div>

                            <div class="mb-3">
                                <span class="badge rounded-pill"
                                      style="background:#f0efff;color:#635bff;">
                                    {{ $account->niche }}
                                </span>
                            </div>

                            <p class="muted small mb-3">
                                {{ $account->description }}
                            </p>

                            <div class="border-top pt-3 mt-auto">
                                <div class="d-flex justify-content-between gap-2 mb-2">
                                    <span class="muted small">Penanggung jawab</span>
                                    <span class="fw-semibold small text-end">
                                        {{ $account->responsible_person }}
                                    </span>
                                </div>

                                <div class="d-flex justify-content-between gap-2 mb-2">
                                    <span class="muted small">Target bulanan</span>
                                    <span class="fw-semibold small text-end">
                                        {{ number_format($account->monthly_target, 0, ',', '.') }}
                                        video
                                    </span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                    <span class="muted small">Status</span>
                                    <span class="badge rounded-pill
                                        {{ $account->status === 'Aktif'
                                            ? 'text-bg-success'
                                            : 'text-bg-warning' }}">
                                        {{ $account->status }}
                                    </span>
                                </div>

                                <a
                                    href="{{ route('affiliate-accounts.show', $account->id) }}"
                                    class="btn btn-primary w-100 rounded-3"
                                    style="background:#635bff;border-color:#635bff;"
                                >
                                    <i class="bi bi-eye me-1"></i>
                                    Detail Akun
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h3 class="h5 fw-bold">Belum ada akun</h3>
                    <p class="muted mb-0">
                        Jalankan seeder untuk mengisi data akun affiliate.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

@endsection
