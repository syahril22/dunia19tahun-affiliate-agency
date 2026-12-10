@extends('layouts.admin')

@section('title', 'Report PDF')
@section('page-heading', 'Report PDF')
@section('page-subtitle', 'Cetak laporan data dalam format PDF (DomPDF).')

@section('content')
    <div class="mb-4">
        <h2 class="h4 fw-bold mb-1">Pilih Laporan</h2>
        <p class="muted mb-0">Atur filter (opsional), lalu klik <strong>Lihat PDF</strong> untuk membuka atau <strong>Download</strong> untuk menyimpan file.</p>
    </div>

    @php
        $meta = [
            'articles' => ['article', '#f0efff', '#635bff', 'Daftar artikel beserta kategori, penulis, status, dan tanggal publikasi.'],
            'services' => ['briefcase', '#ecfdf3', '#12a150', 'Daftar paket layanan agensi beserta harga dan status.'],
            'affiliate-accounts' => ['phone', '#eff6ff', '#2563eb', 'Portofolio akun affiliate, platform, penanggung jawab, dan target.'],
            'galleries' => ['image', '#fff7ed', '#d97706', 'Daftar dokumentasi foto galeri per kategori.'],
            'employees' => ['users', '#fdf2f8', '#db2777', 'Data anggota tim dan jumlah akun yang dikelola.'],
        ];
    @endphp

    <div class="row g-4">
        @foreach ($types as $type => $title)
            @php [$icon, $bg, $color, $desc] = $meta[$type]; @endphp
            <div class="col-12 col-lg-6">
                <form action="{{ route('admin.reports.generate', $type) }}" method="GET" target="_blank" class="card-clean p-4 h-100 d-flex flex-column">
                    <div class="d-flex gap-3 mb-3">
                        <div class="stat-icon" style="background:{{ $bg }};color:{{ $color }};"><x-icon :name="$icon" size="22" /></div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <h3 class="section-title mb-1">{{ $title }}</h3>
                                <span class="badge-soft badge-muted text-nowrap">{{ $counts[$type] }} data</span>
                            </div>
                            <p class="muted small mb-0">{{ $desc }}</p>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        @if ($type === 'articles')
                            <div class="col-6">
                                <select name="category" class="form-select form-select-sm">
                                    <option value="">Semua kategori</option>
                                    @foreach ($articleCategories as $c) <option value="{{ $c }}">{{ $c }}</option> @endforeach
                                </select>
                            </div>
                            <div class="col-6">
                                <select name="status" class="form-select form-select-sm">
                                    <option value="">Semua status</option>
                                    @foreach ($articleStatuses as $s) <option value="{{ $s }}">{{ $s }}</option> @endforeach
                                </select>
                            </div>
                            <div class="col-6"><input type="date" name="date_from" class="form-control form-control-sm" title="Dari tanggal"></div>
                            <div class="col-6"><input type="date" name="date_to" class="form-control form-control-sm" title="Sampai tanggal"></div>
                        @elseif ($type === 'services')
                            <div class="col-6">
                                <select name="category" class="form-select form-select-sm">
                                    <option value="">Semua kategori</option>
                                    @foreach ($serviceCategories as $c) <option value="{{ $c }}">{{ $c }}</option> @endforeach
                                </select>
                            </div>
                            <div class="col-6">
                                <select name="status" class="form-select form-select-sm">
                                    <option value="">Semua status</option>
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>
                            </div>
                        @elseif ($type === 'affiliate-accounts')
                            <div class="col-6">
                                <select name="platform" class="form-select form-select-sm">
                                    <option value="">Semua platform</option>
                                    @foreach ($platforms as $p) <option value="{{ $p }}">{{ $p }}</option> @endforeach
                                </select>
                            </div>
                            <div class="col-6">
                                <select name="status" class="form-select form-select-sm">
                                    <option value="">Semua status</option>
                                    @foreach ($accountStatuses as $s) <option value="{{ $s }}">{{ $s }}</option> @endforeach
                                </select>
                            </div>
                        @elseif ($type === 'galleries')
                            <div class="col-12">
                                <select name="category" class="form-select form-select-sm">
                                    <option value="">Semua kategori</option>
                                    @foreach ($galleryCategories as $c) <option value="{{ $c }}">{{ $c }}</option> @endforeach
                                </select>
                            </div>
                            <div class="col-6"><input type="date" name="date_from" class="form-control form-control-sm" title="Dari tanggal"></div>
                            <div class="col-6"><input type="date" name="date_to" class="form-control form-control-sm" title="Sampai tanggal"></div>
                        @elseif ($type === 'employees')
                            <div class="col-12">
                                <select name="status" class="form-select form-select-sm">
                                    <option value="">Semua status</option>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Nonaktif">Nonaktif</option>
                                </select>
                            </div>
                        @endif
                    </div>

                    <div class="d-flex gap-2 mt-auto">
                        <button type="submit" name="mode" value="stream" class="btn btn-primary flex-fill"><x-icon name="eye" size="15" /> Lihat PDF</button>
                        <button type="submit" name="mode" value="download" class="btn btn-soft flex-fill"><x-icon name="download" size="15" /> Download</button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
@endsection
