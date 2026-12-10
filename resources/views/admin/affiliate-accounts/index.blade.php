@extends('layouts.admin')

@section('title', 'Kelola Akun Affiliate')
@section('page-heading', 'Akun Affiliate')
@section('page-subtitle', 'Kelola portofolio akun TikTok & Shopee milik agensi.')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Daftar Akun</h2>
            <p class="muted mb-0">Total {{ $accounts->total() }} akun ditemukan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.reports.generate', ['type' => 'affiliate-accounts'] + request()->only('platform', 'status')) }}" target="_blank" class="btn btn-light border">
                <x-icon name="printer" size="16" /> Cetak PDF
            </a>
            <a href="{{ route('admin.affiliate-accounts.create') }}" class="btn btn-primary">
                <x-icon name="plus" size="16" /> Tambah Akun
            </a>
        </div>
    </div>

    <div class="card-clean">
        <form method="GET" class="p-3 p-md-4 border-bottom row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-icon">
                    <x-icon name="search" />
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama akun, username, penanggung jawab...">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="platform" class="form-select">
                    <option value="">Semua Platform</option>
                    @foreach ($platforms as $platform)
                        <option value="{{ $platform }}" @selected(request('platform') === $platform)>{{ $platform }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button class="btn btn-soft flex-fill"><x-icon name="filter" size="15" /> Filter</button>
                @if (request()->hasAny(['q', 'platform', 'status']))
                    <a href="{{ route('admin.affiliate-accounts.index') }}" class="btn btn-light border btn-icon" title="Reset"><x-icon name="x" size="16" /></a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-clean">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Akun</th>
                        <th>Platform</th>
                        <th>Niche</th>
                        <th>Penanggung Jawab</th>
                        <th>Target/Bulan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($accounts as $account)
                        <tr>
                            <td class="muted">{{ $accounts->firstItem() + $loop->index }}</td>
                            <td style="min-width:220px;">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $account->image_url }}" class="thumb" alt="">
                                    <div>
                                        <div class="fw-semibold">{{ $account->account_name }}</div>
                                        <div class="muted small">{{ $account->username }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge-soft {{ $account->platform === 'TikTok' ? 'badge-dark' : 'badge-warning' }}">{{ $account->platform }}</span></td>
                            <td class="text-nowrap">{{ $account->niche }}</td>
                            <td class="text-nowrap">{{ $account->employee->name ?? $account->responsible_person }}</td>
                            <td>{{ number_format($account->monthly_target, 0, ',', '.') }}</td>
                            <td><span class="badge-soft {{ $account->status === 'Aktif' ? 'badge-success' : 'badge-warning' }}">{{ $account->status }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('affiliate-accounts.show', $account) }}" target="_blank" class="btn btn-light border btn-icon btn-sm" title="Lihat di website"><x-icon name="eye" size="15" /></a>
                                <a href="{{ route('admin.affiliate-accounts.edit', $account) }}" class="btn btn-soft btn-icon btn-sm" title="Ubah"><x-icon name="pencil" size="15" /></a>
                                <button type="button" class="btn btn-soft-danger btn-icon btn-sm" title="Hapus"
                                        data-delete-url="{{ route('admin.affiliate-accounts.destroy', $account) }}"
                                        data-delete-name="{{ $account->account_name }}"><x-icon name="trash" size="15" /></button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8"><div class="empty-state"><x-icon name="phone" size="42" /><div class="fw-semibold text-dark">Belum ada akun</div></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($accounts->hasPages())
            <div class="p-3 p-md-4 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="muted small">Menampilkan {{ $accounts->firstItem() }}–{{ $accounts->lastItem() }} dari {{ $accounts->total() }}</div>
                {{ $accounts->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
