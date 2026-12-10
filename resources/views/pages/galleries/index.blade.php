@extends('layouts.app')

@section('title', 'Galeri')
@section('page-heading', 'Galeri')

@push('styles')
<style>
    .gallery-item { position: relative; display: block; border-radius: 16px; overflow: hidden; cursor: zoom-in; border: 1px solid #eceef5; background: #fff; }
    .gallery-item img { width: 100%; aspect-ratio: 16 / 10; object-fit: cover; transition: transform .4s; display: block; }
    .gallery-item:hover img { transform: scale(1.05); }
    .gallery-caption { position: absolute; inset: auto 0 0 0; padding: 40px 16px 14px; color: #fff; background: linear-gradient(transparent, rgba(20, 22, 40, .78)); }
    .gallery-zoom { position: absolute; top: 12px; right: 12px; width: 34px; height: 34px; border-radius: 10px; background: rgba(255,255,255,.9); color: #635bff; display: grid; place-items: center; opacity: 0; transition: .2s; }
    .gallery-item:hover .gallery-zoom { opacity: 1; }
</style>
@endpush

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <h2 class="h4 fw-bold mb-2">Galeri Kegiatan</h2>
        <p class="muted mb-0">Dokumentasi produksi konten, live streaming, dan aktivitas tim Dunia19Tahun.</p>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('galleries.index') }}" class="chip {{ ! request('category') ? 'active' : '' }}">Semua</a>
        @foreach ($categories as $category)
            <a href="{{ route('galleries.index', ['category' => $category]) }}" class="chip {{ request('category') === $category ? 'active' : '' }}">{{ $category }}</a>
        @endforeach
    </div>

    <div class="row g-4 mb-4">
        @forelse ($galleries as $gallery)
            <div class="col-12 col-sm-6 col-xl-4">
                <a class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal"
                   data-image="{{ $gallery->image_url }}" data-title="{{ $gallery->title }}"
                   data-desc="{{ $gallery->description }}" data-meta="{{ $gallery->category }} · {{ $gallery->taken_at?->translatedFormat('d F Y') }}">
                    <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" loading="lazy">
                    <span class="gallery-zoom"><x-icon name="zoom" size="17" /></span>
                    <div class="gallery-caption">
                        <div class="small" style="opacity:.85;">{{ $gallery->category }}</div>
                        <div class="fw-bold">{{ $gallery->title }}</div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12"><div class="card-clean empty-state">Belum ada foto.</div></div>
        @endforelse
    </div>

    @if ($galleries->hasPages())
        <div class="d-flex justify-content-center">{{ $galleries->onEachSide(1)->links('pagination::bootstrap-5') }}</div>
    @endif
</div>

<div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <img id="galleryModalImage" src="" alt="" style="width:100%;max-height:70vh;object-fit:contain;background:#14162a;">
            <div class="p-4">
                <div class="d-flex justify-content-between gap-3">
                    <div>
                        <div class="muted small" id="galleryModalMeta"></div>
                        <h5 class="fw-bold mb-2" id="galleryModalTitle"></h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <p class="muted mb-0" id="galleryModalDesc"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('galleryModal').addEventListener('show.bs.modal', function (event) {
        const d = event.relatedTarget.dataset;
        document.getElementById('galleryModalImage').src = d.image;
        document.getElementById('galleryModalTitle').textContent = d.title;
        document.getElementById('galleryModalMeta').textContent = d.meta;
        document.getElementById('galleryModalDesc').textContent = d.desc;
    });
</script>
@endpush
