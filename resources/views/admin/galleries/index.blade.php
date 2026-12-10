@extends('layouts.admin')

@section('title', 'Kelola Galeri')
@section('page-heading', 'Galeri')
@section('page-subtitle', 'Kelola foto kegiatan, produksi konten, dan pencapaian agensi.')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Foto Galeri</h2>
            <p class="muted mb-0">Total {{ $galleries->total() }} foto ditemukan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.reports.generate', ['type' => 'galleries'] + request()->only('category')) }}" target="_blank" class="btn btn-light border">
                <x-icon name="printer" size="16" /> Cetak PDF
            </a>
            <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">
                <x-icon name="upload" size="16" /> Upload Foto
            </a>
        </div>
    </div>

    <div class="card-clean p-3 p-md-4 mb-4">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-6">
                <div class="input-icon">
                    <x-icon name="search" />
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul foto...">
                </div>
            </div>
            <div class="col-8 col-md-4">
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-4 col-md-2 d-flex gap-2">
                <button class="btn btn-soft flex-fill"><x-icon name="filter" size="15" /> Filter</button>
                @if (request()->hasAny(['q', 'category']))
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-light border btn-icon" title="Reset"><x-icon name="x" size="16" /></a>
                @endif
            </div>
        </form>
    </div>

    <div class="row g-4">
        @forelse ($galleries as $gallery)
            <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                <div class="card-clean overflow-hidden h-100 d-flex flex-column hover-lift">
                    <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" class="cover">
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <span class="badge-soft badge-primary align-self-start mb-2">{{ $gallery->category }}</span>
                        <div class="fw-bold mb-1 line-clamp-2">{{ $gallery->title }}</div>
                        <div class="muted small d-flex align-items-center gap-1 mb-3">
                            <x-icon name="calendar" size="13" /> {{ optional($gallery->taken_at)->translatedFormat('d F Y') ?? '-' }}
                        </div>
                        <div class="d-flex gap-2 mt-auto">
                            <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-soft btn-sm flex-fill"><x-icon name="pencil" size="14" /> Ubah</a>
                            <button type="button" class="btn btn-soft-danger btn-sm flex-fill"
                                    data-delete-url="{{ route('admin.galleries.destroy', $gallery) }}"
                                    data-delete-name="{{ $gallery->title }}"><x-icon name="trash" size="14" /> Hapus</button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card-clean empty-state">
                    <x-icon name="image" size="42" />
                    <div class="fw-semibold text-dark">Belum ada foto</div>
                    <div class="small mb-3">Upload foto pertama ke galeri.</div>
                    <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary btn-sm"><x-icon name="upload" size="14" /> Upload Foto</a>
                </div>
            </div>
        @endforelse
    </div>

    @if ($galleries->hasPages())
        <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="muted small">Menampilkan {{ $galleries->firstItem() }}–{{ $galleries->lastItem() }} dari {{ $galleries->total() }}</div>
            {{ $galleries->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endsection
