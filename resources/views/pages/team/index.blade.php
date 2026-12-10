
@extends('layouts.app')

@section('title', 'Tim & Penanggung Jawab')
@section('page-heading', 'Tim & Penanggung Jawab')

@section('content')

    <div class="mb-4">
        <h2 class="h4 fw-bold mb-2">Kenali Tim Kami</h2>
        <p class="muted mb-0">
            Kelola informasi karyawan, akun affiliate, dan
            ringkasan absensi dalam satu halaman.
        </p>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card-clean p-4 h-100">
                <div class="muted small mb-2">Total Karyawan</div>
                <div class="h2 fw-bold mb-0">
                    {{ $totalEmployees }}
                </div>
                <div class="muted small mt-2">
                    Seluruh data karyawan
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card-clean p-4 h-100">
                <div class="muted small mb-2">Karyawan Aktif</div>
                <div class="h2 fw-bold mb-0">
                    {{ $activeEmployees }}
                </div>
                <div class="muted small mt-2">
                    Status aktif
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card-clean p-4 h-100">
                <div class="muted small mb-2">Total Akun Affiliate</div>
                <div class="h2 fw-bold mb-0">
                    {{ $totalAccounts }}
                </div>
                <div class="muted small mt-2">
                    Akun yang terhubung ke karyawan
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card-clean p-4 h-100">
                <div class="muted small mb-2">Catatan Absensi</div>
                <div class="h2 fw-bold mb-0">
                    {{ $totalAttendanceRecords }}
                </div>
                <div class="muted small mt-2">
                    Seluruh catatan absensi tersimpan
                </div>
            </div>
        </div>

    </div>

    {{-- Daftar Karyawan --}}
    <div class="d-flex justify-content-between align-items-center
                flex-wrap gap-2 mb-3">
        <div>
            <h2 class="h5 fw-bold mb-1">Daftar Karyawan</h2>
            <p class="muted small mb-0">
                Pilih karyawan untuk melihat profil dan riwayat absensinya.
            </p>
        </div>

        <span class="badge rounded-pill text-bg-light border">
            {{ $totalEmployees }} karyawan
        </span>
    </div>

    <div class="row g-4">

        @forelse ($employees as $employee)

            <div class="col-12 col-md-6 col-xl-4">
                <div class="card-clean p-4 h-100">

                    {{-- Profil --}}
                    <div class="d-flex align-items-center gap-3 mb-4">

                        @if ($employee->photo_url)

                            <img src="{{ $employee->photo_url }}" alt="{{ $employee->name }}" style="width:56px;height:56px;border-radius:12px;object-fit:cover;flex-shrink:0;">

                        @else

                        <div class="avatar"
                             style="width:56px;height:56px;
                                    font-size:20px;flex-shrink:0;">
                            {{ strtoupper(substr(trim($employee->name), 0, 1)) }}
                        </div>

                        @endif

                        <div class="flex-grow-1">
                            <h3 class="h6 fw-bold mb-1">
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

                    <div class="border-top pt-3">

                        {{-- Akun --}}
                        <div class="d-flex justify-content-between
                                    align-items-center mb-3">
                            <span class="muted small">
                                Akun Affiliate
                            </span>

                            <span class="fw-bold">
                                {{ $employee->affiliate_accounts_count }} akun
                            </span>
                        </div>

                        {{-- Absensi --}}
                        <div class="d-flex justify-content-between
                                    align-items-center mb-3">
                            <span class="muted small">
                                Catatan Absensi
                            </span>

                            <span class="fw-bold">
                                {{ $employee->attendances_count }} catatan
                            </span>
                        </div>

                        {{-- Tanggal Bergabung --}}
                        <div class="mb-4">
                            <div class="muted small mb-1">
                                Bergabung Sejak
                            </div>

                            <div class="fw-semibold">
                                @if ($employee->joined_at)
                                    {{ $employee->joined_at->format('d M Y') }}
                                @else
                                    Belum diisi
                                @endif
                            </div>
                        </div>

                        {{-- Detail --}}
                        <a href="{{ route('team.show', $employee) }}"
                           class="btn btn-outline-primary w-100">
                            Detail Karyawan
                        </a>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="card-clean p-5 text-center">
                    <h3 class="h5 fw-bold">Belum Ada Data Karyawan</h3>

                    <p class="muted mb-0">
                        Pastikan tabel employees sudah terisi.
                    </p>
                </div>
            </div>

        @endforelse

    </div>

    <div class="mt-4">
        <p class="muted small mb-0">
            Catatan: jumlah catatan absensi menunjukkan semua
            catatan yang tersimpan, bukan hanya jumlah kehadiran.
        </p>
    </div>

@endsection
