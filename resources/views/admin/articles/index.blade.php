@extends('layouts.admin')

@section('title', 'Kelola Artikel')
@section('page-heading', 'Artikel')
@section('page-subtitle', 'Kelola artikel & berita yang tampil di website.')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Daftar Artikel</h2>
            <p class="muted mb-0">Total {{ $articles->total() }} artikel ditemukan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.reports.generate', ['type' => 'articles'] + request()->only('category', 'status')) }}" target="_blank" class="btn btn-light border">
                <x-icon name="printer" size="16" /> Cetak PDF
            </a>
            <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">
                <x-icon name="plus" size="16" /> Tambah Artikel
            </a>
        </div>
    </div>

    <div class="card-clean">
        <form method="GET" class="p-3 p-md-4 border-bottom row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-icon">
                    <x-icon name="search" />
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul atau penulis...">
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
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button class="btn btn-soft flex-fill"><x-icon name="filter" size="15" /> Filter</button>
                @if (request()->hasAny(['q', 'category', 'status']))
                    <a href="{{ route('admin.articles.index') }}" class="btn btn-light border btn-icon" title="Reset"><x-icon name="x" size="16" /></a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-clean">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Artikel</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Status</th>
                        <th>Tanggal Publikasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($articles as $article)
                        <tr>
                            <td class="muted">{{ $articles->firstItem() + $loop->index }}</td>
                            <td style="min-width:300px;">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $article->thumbnail_url }}" class="thumb" alt="">
                                    <div class="min-w-0">
                                        <div class="fw-semibold line-clamp-2">{{ $article->title }}</div>
                                        <div class="muted small">{{ $article->reading_time }} menit baca</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge-soft badge-primary text-nowrap">{{ $article->category }}</span></td>
                            <td class="text-nowrap">{{ $article->author }}</td>
                            <td>
                                <span class="badge-soft {{ $article->status === 'Publish' ? 'badge-success' : 'badge-muted' }}">{{ $article->status }}</span>
                            </td>
                            <td class="muted small text-nowrap">{{ optional($article->published_at)->translatedFormat('d M Y, H:i') ?? '-' }}</td>
                            <td class="text-end text-nowrap">
                                @if ($article->status === 'Publish')
                                    <a href="{{ route('articles.show', $article->slug) }}" target="_blank" class="btn btn-light border btn-icon btn-sm" title="Lihat di website"><x-icon name="eye" size="15" /></a>
                                @endif
                                <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-soft btn-icon btn-sm" title="Ubah"><x-icon name="pencil" size="15" /></a>
                                <button type="button" class="btn btn-soft-danger btn-icon btn-sm" title="Hapus"
                                        data-delete-url="{{ route('admin.articles.destroy', $article) }}"
                                        data-delete-name="{{ $article->title }}"><x-icon name="trash" size="15" /></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <x-icon name="article" size="42" />
                                    <div class="fw-semibold text-dark">Belum ada artikel</div>
                                    <div class="small">Mulai tulis artikel pertama Anda.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($articles->hasPages())
            <div class="p-3 p-md-4 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="muted small">Menampilkan {{ $articles->firstItem() }}–{{ $articles->lastItem() }} dari {{ $articles->total() }}</div>
                {{ $articles->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
