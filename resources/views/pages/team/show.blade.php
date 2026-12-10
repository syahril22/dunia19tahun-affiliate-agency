
@extends('layouts.app')

@section('title', 'Detail Karyawan')
@section('page-heading', 'Detail Karyawan')

@section('content')

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between
                flex-wrap gap-3 mb-4">

        <div>
            <h2 class="h4 fw-bold mb-2">
                {{ $employee->name }}
            </h2>

            <p class="muted mb-0">
                Informasi profil, akun affiliate, dan riwayat absensi.
            </p>
        </div>

        <a href="{{ route('team.index') }}"
           class="btn btn-outline-secondary">
            Kembali ke Tim
        </a>

    </div>

    {{-- Informasi Karyawan --}}
    <div class="row g-4 mb-4">

        <div class="col-12 col-lg-5">
            <div class="card-clean p-4 h-100">

                <div class="d-flex align-items-center gap-3 mb-4">

                    @if ($employee->photo_url)

                        <img src="{{ $employee->photo_url }}" alt="{{ $employee->name }}" style="width:64px;height:64px;border-radius:12px;object-fit:cover;flex-shrink:0;">

                    @else

                    <div class="avatar"
                         style="width:64px;height:64px;
                                font-size:24px;flex-shrink:0;">
                        {{ strtoupper(substr(trim($employee->name), 0, 1)) }}
                    </div>

                    @endif

                    <div>
                        <h3 class="h5 fw-bold mb-1">
                            {{ $employee->name }}
                        </h3>

                        <div class="muted small">
                            {{ $employee->position }}
                        </div>

                        <div class="mt-2">
                            @if ($employee->status === 'Aktif')
                                <span class="badge rounded-pill
                                             bg-success-subtle text-success">
                                    Aktif
                                </span>
                            @else
                                <span class="badge rounded-pill
                                             bg-secondary-subtle text-secondary">
                                    {{ $employee->status }}
                                </span>
                            @endif
                        </div>
                    </div>

                </div>

                <hr>

                <div class="mb-3">
                    <div class="muted small mb-1">Email</div>
                    <div class="fw-semibold">
                        {{ $employee->email ?: 'Belum diisi' }}
                    </div>
                </div>

                <div class="mb-3">
                    <div class="muted small mb-1">Nomor Telepon</div>
                    <div class="fw-semibold">
                        {{ $employee->phone ?: 'Belum diisi' }}
                    </div>
                </div>

                <div class="mb-3">
                    <div class="muted small mb-1">Tanggal Bergabung</div>
                    <div class="fw-semibold">
                        @if ($employee->joined_at)
                            {{ $employee->joined_at->format('d M Y') }}
                        @else
                            Belum diisi
                        @endif
                    </div>
                </div>

                <div>
                    <div class="muted small mb-1">Catatan</div>
                    <div class="fw-semibold">
                        {{ $employee->notes ?: 'Tidak ada catatan.' }}
                    </div>
                </div>

            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="col-12 col-lg-7">
            <div class="row g-3 h-100">

                <div class="col-12 col-md-6">
                    <div class="card-clean p-4 h-100">
                        <div class="muted small mb-2">
                            Akun Affiliate
                        </div>

                        <div class="h2 fw-bold mb-0">
                            {{ $employee->affiliateAccounts->count() }}
                        </div>

                        <div class="muted small mt-2">
                            Akun yang ditugaskan
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card-clean p-4 h-100">
                        <div class="muted small mb-2">
                            Catatan Absensi
                        </div>

                        <div class="h2 fw-bold mb-0">
                            {{ $employee->attendances()->count() }}
                        </div>

                        <div class="muted small mt-2">
                            Total catatan tersimpan
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card-clean p-4 h-100">
                        <h3 class="h6 fw-bold mb-3">
                            Akun Affiliate yang Dikelola
                        </h3>

                        @forelse ($employee->affiliateAccounts as $account)

                            <div class="border rounded-3 p-3 mb-2">
                                <div class="d-flex justify-content-between
                                            align-items-start gap-3">

                                    <div>
                                        <div class="fw-bold mb-1">
                                            {{ $account->account_name }}
                                        </div>

                                        <div class="muted small">
                                            {{ $account->username }}
                                        </div>

                                        <div class="muted small mt-1">
                                            Niche: {{ $account->niche }}
                                        </div>
                                    </div>

                                    <span class="badge rounded-pill
                                                 text-bg-light border">
                                        {{ $account->platform }}
                                    </span>

                                </div>

                                <div class="muted small mt-2">
                                    Target:
                                    {{ number_format($account->monthly_target) }}
                                    konten/bulan
                                </div>
                            </div>

                        @empty

                            <p class="muted mb-0">
                                Belum ada akun affiliate yang terhubung
                                dengan karyawan ini.
                            </p>

                        @endforelse

                    </div>
                </div>

            </div>
        </div>

    </div>

    {{-- Riwayat Absensi --}}
    <div class="card-clean p-4">

        <div class="mb-3">
            <h3 class="h5 fw-bold mb-1">Riwayat Absensi</h3>

            <p class="muted small mb-0">
                Menampilkan maksimal 30 catatan absensi terbaru.
            </p>
        </div>

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Status</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($attendances as $attendance)

                        <tr>
                            <td class="fw-semibold">
                                {{ $attendance->attendance_date->format('d M Y') }}
                            </td>

                            <td>
                                {{ $attendance->check_in
                                    ? substr($attendance->check_in, 0, 5)
                                    : '-' }}
                            </td>

                            <td>
                                {{ $attendance->check_out
                                    ? substr($attendance->check_out, 0, 5)
                                    : '-' }}
                            </td>

                            <td>
                                @php
                                    $statusClass = match ($attendance->status) {
                                        'Hadir' => 'bg-success-subtle text-success',
                                        'Izin' => 'bg-info-subtle text-info-emphasis',
                                        'Sakit' => 'bg-warning-subtle text-warning-emphasis',
                                        'Alpa' => 'bg-danger-subtle text-danger',
                                        'Libur' => 'bg-secondary-subtle text-secondary',
                                        default => 'bg-light text-dark',
                                    };
                                @endphp

                                <span class="badge rounded-pill {{ $statusClass }}">
                                    {{ $attendance->status }}
                                </span>
                            </td>

                            <td>
                                {{ $attendance->notes ?: '-' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center py-4 muted">
                                Belum ada catatan absensi untuk karyawan ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p class="muted small mt-3 mb-0">
            Data absensi yang dibuat melalui seeder merupakan
            data simulasi untuk pengembangan aplikasi.
        </p>

    </div>

@endsection
