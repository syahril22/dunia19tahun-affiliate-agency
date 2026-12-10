
@extends('layouts.app')

@section('title', 'Detail Akun - ' . $account->account_name)
@section('page-heading', 'Detail Akun Affiliate')

@section('content')

    <div class="mb-4">
        <a href="{{ route('affiliate-accounts.index') }}"
           class="text-decoration-none muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Daftar Akun
        </a>
    </div>

    <div class="card-clean p-3 p-md-4 mb-4">
        <div class="row g-4 align-items-center">

            <div class="col-12 col-md-4 col-lg-3 text-center">
                <div class="rounded-4 overflow-hidden mx-auto"
                     style="max-width:260px;background:#f8f9fc;">
                    <img
                        src="{{ $account->image_url }}"
                        alt="Foto {{ $account->account_name }}"
                        class="img-fluid"
                        style="width:100%;height:240px;object-fit:contain;"
                    >
                </div>
            </div>

            <div class="col-12 col-md-8 col-lg-9">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge rounded-pill
                        {{ strtolower($account->platform) === 'tiktok'
                            ? 'text-bg-dark'
                            : 'text-bg-warning' }}">
                        {{ $account->platform }}
                    </span>

                    <span class="badge rounded-pill"
                          style="background:#f0efff;color:#635bff;">
                        {{ $account->niche }}
                    </span>

                    <span class="badge rounded-pill
                        {{ $account->status === 'Aktif'
                            ? 'text-bg-success'
                            : 'text-bg-warning' }}">
                        {{ $account->status }}
                    </span>
                </div>

                <h2 class="h3 fw-bold mb-2">
                    {{ $account->account_name }}
                </h2>

                <p class="muted mb-3">
                    {{ $account->username }}
                </p>

                <p class="mb-4">
                    {{ $account->description ?: 'Belum ada deskripsi akun.' }}
                </p>

                <div class="d-flex flex-wrap gap-2">
                    <span class="badge rounded-pill border text-dark bg-white px-3 py-2">
                        <i class="bi bi-people me-1"></i>
                        {{ $account->responsible_person }}
                    </span>

                    <span class="badge rounded-pill border text-dark bg-white px-3 py-2">
                        <i class="bi bi-camera-video me-1"></i>
                        Target {{ number_format($account->monthly_target, 0, ',', '.') }}
                        video/bulan
                    </span>
                </div>
            </div>

        </div>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card-clean p-3 h-100">
                <div class="muted small mb-2">
                    <i class="bi bi-globe me-1"></i>
                    Platform
                </div>
                <div class="h5 fw-bold mb-0">
                    {{ $account->platform }}
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card-clean p-3 h-100">
                <div class="muted small mb-2">
                    <i class="bi bi-tags me-1"></i>
                    Niche
                </div>
                <div class="h5 fw-bold mb-0">
                    {{ $account->niche }}
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card-clean p-3 h-100">
                <div class="muted small mb-2">
                    <i class="bi bi-camera-video me-1"></i>
                    Target Bulanan
                </div>
                <div class="h5 fw-bold mb-0">
                    {{ number_format($account->monthly_target, 0, ',', '.') }}
                    <span class="muted small fw-normal">video</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card-clean p-3 h-100">
                <div class="muted small mb-2">
                    <i class="bi bi-person-check me-1"></i>
                    Status Akun
                </div>
                <div class="h5 fw-bold mb-0">
                    {{ $account->status }}
                </div>
            </div>
        </div>

    </div>

    <div class="card-clean p-3 p-md-4 mb-4">
        <div class="mb-4">
            <h3 class="section-title mb-1">
                Informasi Lengkap Akun
            </h3>
            <p class="muted small mb-0">
                Informasi identitas dan pengelolaan akun affiliate.
            </p>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <tbody>
                    <tr>
                        <th class="muted fw-normal py-3" style="width:38%;">
                            Nama Akun
                        </th>
                        <td class="fw-semibold py-3">
                            {{ $account->account_name }}
                        </td>
                    </tr>

                    <tr>
                        <th class="muted fw-normal py-3">
                            Username
                        </th>
                        <td class="py-3">
                            {{ $account->username }}
                        </td>
                    </tr>

                    <tr>
                        <th class="muted fw-normal py-3">
                            Platform
                        </th>
                        <td class="py-3">
                            {{ $account->platform }}
                        </td>
                    </tr>

                    <tr>
                        <th class="muted fw-normal py-3">
                            Niche
                        </th>
                        <td class="py-3">
                            {{ $account->niche }}
                        </td>
                    </tr>

                    <tr>
                        <th class="muted fw-normal py-3">
                            Target Audiens
                        </th>
                        <td class="py-3">
                            {{ $account->target_audience }}
                        </td>
                    </tr>

                    <tr>
                        <th class="muted fw-normal py-3">
                            Penanggung Jawab
                        </th>
                        <td class="py-3">
                            {{ trim($account->responsible_person) }}
                        </td>
                    </tr>

                    <tr>
                        <th class="muted fw-normal py-3">
                            Target Konten Bulanan
                        </th>
                        <td class="py-3">
                            {{ number_format($account->monthly_target, 0, ',', '.') }}
                            video per bulan
                        </td>
                    </tr>

                    <tr>
                        <th class="muted fw-normal py-3">
                            Status
                        </th>
                        <td class="py-3">
                            {{ $account->status }}
                        </td>
                    </tr>

                    <tr>
                        <th class="muted fw-normal py-3">
                            Deskripsi
                        </th>
                        <td class="py-3">
                            {{ $account->description ?: 'Belum ada deskripsi.' }}
                        </td>
                    </tr>


                </tbody>
            </table>
        </div>
    </div>

    <div class="card-clean p-3 p-md-4 mb-4">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="rounded-3 p-3"
                 style="background:#f0efff;color:#635bff;">
                <i class="bi bi-person-badge fs-4"></i>
            </div>

            <div>
                <h3 class="section-title mb-1">
                    Penanggung Jawab
                </h3>
                <p class="muted small mb-0">
                    Anggota tim yang tercatat mengelola akun ini.
                </p>
            </div>
        </div>

        <div class="border rounded-3 p-3">
            <div class="muted small mb-1">Nama</div>
            <div class="fw-bold">
                {{ trim($account->responsible_person) }}
            </div>
        </div>

        <p class="muted small mt-3 mb-0">
            Profil anggota, jadwal kerja, dan evaluasi individu
            akan dihubungkan melalui modul Tim pada tahap berikutnya.
        </p>
    </div>

    <div class="card-clean p-3 p-md-4 mb-4">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="rounded-3 p-3"
                 style="background:#e8f7ee;color:#198754;">
                <i class="bi bi-calendar-check fs-4"></i>
            </div>

            <div>
                <h3 class="section-title mb-1">
                    Monitoring Absensi
                </h3>
                <p class="muted small mb-0">
                    Rekap kehadiran penanggung jawab akun.
                </p>
            </div>
        </div>

        <div class="text-center py-4">
            <i class="bi bi-calendar2-week fs-1 muted"></i>
            <h4 class="h6 fw-bold mt-3">
                Data absensi belum tersedia
            </h4>
            <p class="muted small mb-0">
                Data akan ditampilkan setelah tabel absensi
                dan relasi anggota tim selesai dibuat.
            </p>
        </div>
    </div>

    <div class="card-clean p-3 p-md-4 mb-4">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="rounded-3 p-3"
                 style="background:#fff3df;color:#b7791f;">
                <i class="bi bi-bar-chart-line fs-4"></i>
            </div>

            <div>
                <h3 class="section-title mb-1">
                    Performa Akun
                </h3>
                <p class="muted small mb-0">
                    Monitoring aktivitas konten dan hasil affiliate.
                </p>
            </div>
        </div>

        <div class="text-center py-4">
            <i class="bi bi-graph-up-arrow fs-1 muted"></i>
            <h4 class="h6 fw-bold mt-3">
                Monitoring performa sedang disiapkan
            </h4>
            <p class="muted small mb-0">
                Rekap video, views, klik produk, pesanan, dan komisi
                akan ditambahkan pada modul performa.
            </p>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('affiliate-accounts.index') }}"
           class="btn btn-outline-secondary rounded-3">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Daftar Akun
        </a>
    </div>

@endsection
