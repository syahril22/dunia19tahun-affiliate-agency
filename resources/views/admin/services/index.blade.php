@extends('layouts.admin')

@section('title', 'Kelola Produk/Layanan')
@section('page-heading', 'Produk / Layanan')
@section('page-subtitle', 'Kelola paket layanan yang ditawarkan agensi.')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Daftar Layanan</h2>
            <p class="muted mb-0">Total {{ $services->total() }} layanan ditemukan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.reports.generate', ['type' => 'services'] + request()->only('category', 'status')) }}" target="_blank" class="btn btn-light border">
                <x-icon name="printer" size="16" /> Cetak PDF
            </a>
            <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                <x-icon name="plus" size="16" /> Tambah Layanan
            </a>
        </div>
    </div>

    <div class="card-clean">
        <form method="GET" class="p-3 p-md-4 border-bottom row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-icon">
                    <x-icon name="search" />
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama layanan...">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button class="btn btn-soft flex-fill"><x-icon name="filter" size="15" /> Filter</button>
                @if (request()->hasAny(['q', 'category', 'status']))
                    <a href="{{ route('admin.services.index') }}" class="btn btn-light border btn-icon" title="Reset"><x-icon name="x" size="16" /></a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-clean">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Layanan</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td class="muted">{{ $services->firstItem() + $loop->index }}</td>
                            <td style="min-width:300px;">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $service->image_url }}" class="thumb" alt="">
                                    <div class="min-w-0">
                                        <div class="fw-semibold">{{ $service->name }}</div>
                                        <div class="muted small line-clamp-2">{{ $service->short_description }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge-soft badge-primary text-nowrap">{{ $service->category }}</span></td>
                            <td class="text-nowrap">
                                <div class="fw-semibold">{{ $service->formatted_price }}</div>
                                <div class="muted small">{{ $service->price_unit }}</div>
                            </td>
                            <td>
                                <span class="badge-soft {{ $service->is_active ? 'badge-success' : 'badge-muted' }}">{{ $service->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </td>
                            <td class="text-end text-nowrap">
                                @if ($service->is_active)
                                    <a href="{{ route('services.show', $service->slug) }}" target="_blank" class="btn btn-light border btn-icon btn-sm" title="Lihat di website"><x-icon name="eye" size="15" /></a>
                                @endif
                                <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-soft btn-icon btn-sm" title="Ubah"><x-icon name="pencil" size="15" /></a>
                                <button type="button" class="btn btn-soft-danger btn-icon btn-sm" title="Hapus"
                                        data-delete-url="{{ route('admin.services.destroy', $service) }}"
                                        data-delete-name="{{ $service->name }}"><x-icon name="trash" size="15" /></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <x-icon name="briefcase" size="42" />
                                    <div class="fw-semibold text-dark">Belum ada layanan</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($services->hasPages())
            <div class="p-3 p-md-4 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="muted small">Menampilkan {{ $services->firstItem() }}–{{ $services->lastItem() }} dari {{ $services->total() }}</div>
                {{ $services->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
