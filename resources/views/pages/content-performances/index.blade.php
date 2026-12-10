
@extends('layouts.app')

@section('title', 'Performa Konten')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Performa Konten</h3>
            <p class="text-muted mb-0">
                Pantau hasil video, produk, dan akun affiliate.
            </p>
        </div>

        <a href="{{ route('affiliate-accounts.index') }}"
           class="btn btn-outline-secondary">
            Kembali ke Akun Affiliate
        </a>
    </div>

    <div class="alert alert-warning">
        <strong>Perhatian:</strong>
        Data performa saat ini masih berisi data simulasi.
        Jangan gunakan angka ini sebagai hasil bisnis aktual.
    </div>

    @php
        $money = fn ($value) => 'Rp' . number_format(
            (float) $value,
            0,
            ',',
            '.'
        );
    @endphp

    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-clean h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Konten</p>
                    <h3 class="fw-bold mb-0">
                        {{ number_format($totals->total_contents) }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-clean h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Views</p>
                    <h3 class="fw-bold mb-0">
                        {{ number_format($totals->total_views) }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-clean h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Order</p>
                    <h3 class="fw-bold mb-0">
                        {{ number_format($totals->total_orders) }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-clean h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Komisi</p>
                    <h3 class="fw-bold mb-0">
                        {{ $money($totals->total_commission) }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-clean h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Klik</p>
                    <h4 class="fw-bold mb-0">
                        {{ number_format($totals->total_clicks) }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-clean h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">CTR</p>
                    <h4 class="fw-bold mb-0">
                        {{ number_format($totals->ctr, 2) }}%
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-clean h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Conversion Rate</p>
                    <h4 class="fw-bold mb-0">
                        {{ number_format($totals->conversion_rate, 2) }}%
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-clean h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Komisi per 100 Konten</p>
                    <h4 class="fw-bold mb-0">
                        {{ $money($totals->commission_per_100_contents) }}
                    </h4>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-12 col-lg-4">
            <div class="card card-clean h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Omzet</p>
                    <h4 class="fw-bold">
                        {{ $money($totals->total_revenue) }}
                    </h4>
                    <small class="text-muted">
                        Nilai penjualan yang tercatat.
                    </small>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card card-clean h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Biaya Produksi Konten</p>
                    <h4 class="fw-bold">
                        {{ $money($totals->total_cost) }}
                    </h4>
                    <small class="text-muted">
                        Total biaya produksi yang diinput.
                    </small>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card card-clean h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Estimasi Profit Konten</p>
                    <h4 class="fw-bold {{ $totals->profit < 0 ? 'text-danger' : 'text-success' }}">
                        {{ $money($totals->profit) }}
                    </h4>
                    <small class="text-muted">
                        Komisi dikurangi biaya produksi, belum termasuk biaya operasional lain.
                    </small>
                </div>
            </div>
        </div>

    </div>

    <div class="card card-clean mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Performa per Akun</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Akun</th>
                            <th>Konten</th>
                            <th>Views</th>
                            <th>Klik</th>
                            <th>Order</th>
                            <th>Komisi</th>
                            <th>Biaya</th>
                            <th>Profit Konten</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($accounts as $account)
                            @php
                                $commission = (float) ($account->content_performances_sum_commission ?? 0);
                                $cost = (float) ($account->content_performances_sum_production_cost ?? 0);
                                $profit = $commission - $cost;
                            @endphp

                            <tr>
                                <td class="fw-semibold">
                                    {{ $account->account_name }}
                                    <div class="small text-muted">
                                        {{ $account->username }}
                                    </div>
                                </td>
                                <td>{{ number_format($account->content_performances_count) }}</td>
                                <td>{{ number_format($account->content_performances_sum_views ?? 0) }}</td>
                                <td>{{ number_format($account->content_performances_sum_clicks ?? 0) }}</td>
                                <td>{{ number_format($account->content_performances_sum_orders ?? 0) }}</td>
                                <td>{{ $money($commission) }}</td>
                                <td>{{ $money($cost) }}</td>
                                <td class="{{ $profit < 0 ? 'text-danger' : 'text-success' }} fw-semibold">
                                    {{ $money($profit) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada akun affiliate.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card card-clean mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">10 Produk dengan Komisi Tertinggi</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Jumlah Konten</th>
                            <th>Views</th>
                            <th>Klik</th>
                            <th>Order</th>
                            <th>Total Komisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $product->product_name }}
                                </td>
                                <td>{{ number_format($product->total_contents) }}</td>
                                <td>{{ number_format($product->total_views) }}</td>
                                <td>{{ number_format($product->total_clicks) }}</td>
                                <td>{{ number_format($product->total_orders) }}</td>
                                <td>{{ $money($product->total_commission) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data performa produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card card-clean">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Data Performa Konten</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Akun</th>
                            <th>Produk & Hook</th>
                            <th>Views</th>
                            <th>Klik</th>
                            <th>Order</th>
                            <th>Omzet</th>
                            <th>Komisi</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($contents as $content)
                            <tr>
                                <td class="text-nowrap">
                                    {{ $content->content_code }}
                                </td>
                                <td>
                                    {{ $content->affiliateAccount?->account_name ?? '-' }}
                                </td>
                                <td style="min-width: 220px;">
                                    <div class="fw-semibold">
                                        {{ $content->product_name }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $content->hook ?: 'Belum ada hook' }}
                                    </small>

                                    @if ($content->notes && str_contains($content->notes, 'DATA SIMULASI'))
                                        <div class="small text-warning">
                                            Data simulasi
                                        </div>
                                    @endif
                                </td>
                                <td>{{ number_format($content->views) }}</td>
                                <td>{{ number_format($content->clicks) }}</td>
                                <td>{{ number_format($content->orders) }}</td>
                                <td>{{ $money($content->revenue) }}</td>
                                <td>{{ $money($content->commission) }}</td>
                                <td>{{ $content->production_minutes }} menit</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Belum ada data konten.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $contents->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
