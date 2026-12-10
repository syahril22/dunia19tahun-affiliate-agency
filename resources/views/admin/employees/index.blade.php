@extends('layouts.admin')

@section('title', 'Kelola Anggota Tim')
@section('page-heading', 'Anggota Tim')
@section('page-subtitle', 'Kelola data karyawan dan penanggung jawab akun.')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Daftar Anggota Tim</h2>
            <p class="muted mb-0">Total {{ $employees->total() }} anggota ditemukan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.reports.generate', ['type' => 'employees'] + request()->only('status')) }}" target="_blank" class="btn btn-light border">
                <x-icon name="printer" size="16" /> Cetak PDF
            </a>
            <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">
                <x-icon name="plus" size="16" /> Tambah Anggota
            </a>
        </div>
    </div>

    <div class="card-clean">
        <form method="GET" class="p-3 p-md-4 border-bottom row g-2 align-items-center">
            <div class="col-12 col-md-7">
                <div class="input-icon">
                    <x-icon name="search" />
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau jabatan...">
                </div>
            </div>
            <div class="col-8 col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-4 col-md-2 d-flex gap-2">
                <button class="btn btn-soft flex-fill"><x-icon name="filter" size="15" /> Filter</button>
                @if (request()->hasAny(['q', 'status']))
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-light border btn-icon" title="Reset"><x-icon name="x" size="16" /></a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-clean">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Nama</th>
                        <th>Kontak</th>
                        <th>Bergabung</th>
                        <th>Akun Dikelola</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td class="muted">{{ $employees->firstItem() + $loop->index }}</td>
                            <td style="min-width:220px;">
                                <div class="d-flex align-items-center gap-3">
                                    @if ($employee->photo_url)
                                        <img src="{{ $employee->photo_url }}" class="thumb-round" alt="">
                                    @else
                                        <div class="avatar">{{ $employee->initial }}</div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $employee->name }}</div>
                                        <div class="muted small">{{ $employee->position }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="small">
                                <div>{{ $employee->email ?: '-' }}</div>
                                <div class="muted">{{ $employee->phone ?: '' }}</div>
                            </td>
                            <td class="text-nowrap small">{{ optional($employee->joined_at)->translatedFormat('d M Y') ?? '-' }}</td>
                            <td><span class="badge-soft badge-primary">{{ $employee->affiliate_accounts_count }} akun</span></td>
                            <td><span class="badge-soft {{ $employee->status === 'Aktif' ? 'badge-success' : 'badge-muted' }}">{{ $employee->status }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('team.show', $employee) }}" target="_blank" class="btn btn-light border btn-icon btn-sm" title="Lihat di website"><x-icon name="eye" size="15" /></a>
                                <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-soft btn-icon btn-sm" title="Ubah"><x-icon name="pencil" size="15" /></a>
                                <button type="button" class="btn btn-soft-danger btn-icon btn-sm" title="Hapus"
                                        data-delete-url="{{ route('admin.employees.destroy', $employee) }}"
                                        data-delete-name="{{ $employee->name }}"><x-icon name="trash" size="15" /></button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty-state"><x-icon name="users" size="42" /><div class="fw-semibold text-dark">Belum ada anggota tim</div></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($employees->hasPages())
            <div class="p-3 p-md-4 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="muted small">Menampilkan {{ $employees->firstItem() }}–{{ $employees->lastItem() }} dari {{ $employees->total() }}</div>
                {{ $employees->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
