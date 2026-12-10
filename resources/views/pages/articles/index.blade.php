@extends('layouts.app')

@section('title', 'Artikel')
@section('page-heading', 'Artikel')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-2">Artikel & Berita</h2>
            <p class="muted mb-0">Tips affiliate, strategi konten, dan kabar terbaru dari Dunia19Tahun.</p>
        </div>
        <form method="GET" class="input-icon" style="min-width:260px;">
            @if (request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
            <x-icon name="search" />
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari artikel...">
        </form>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('articles.index') }}" class="chip {{ ! request('category') ? 'active' : '' }}">Semua</a>
        @foreach ($categories as $category)
            <a href="{{ route('articles.index', ['category' => $category]) }}" class="chip {{ request('category') === $category ? 'active' : '' }}">{{ $category }}</a>
        @endforeach
    </div>

    @php $featured = $articles->onFirstPage() && ! request()->hasAny(['q', 'category']) ? $articles->first() : null; @endphp

    @if ($featured)
        <a href="{{ route('articles.show', $featured->slug) }}" class="card-clean overflow-hidden d-block text-decoration-none text-reset mb-4 hover-lift">
            <div class="row g-0">
                <div class="col-lg-6"><img src="{{ $featured->thumbnail_url }}" alt="" class="cover h-100" style="min-height:260px;"></div>
                <div class="col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-center">
                    <div class="d-flex gap-2 mb-3">
                        <span class="badge rounded-pill" style="background:#635bff;">Terbaru</span>
                        <span class="badge rounded-pill" style="background:#f0efff;color:#635bff;">{{ $featured->category }}</span>
                    </div>
                    <h3 class="fw-bold mb-3" style="letter-spacing:-.5px;">{{ $featured->title }}</h3>
                    <p class="muted mb-3">{{ $featured->excerpt }}</p>
                    <div class="muted small">{{ $featured->author }} · {{ $featured->published_at?->translatedFormat('d F Y') }} · {{ $featured->reading_time }} menit baca</div>
                </div>
            </div>
        </a>
    @endif

    <div class="row g-4 mb-4">
        @forelse ($articles as $article)
            @continue($featured && $article->is($featured))
            <div class="col-12 col-md-6 col-xl-4">
                <a href="{{ route('articles.show', $article->slug) }}" class="card-clean overflow-hidden h-100 d-flex flex-column text-decoration-none text-reset hover-lift">
                    <img src="{{ $article->thumbnail_url }}" alt="" class="cover">
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <span class="badge rounded-pill align-self-start mb-2" style="background:#f0efff;color:#635bff;">{{ $article->category }}</span>
                        <h3 class="h6 fw-bold mb-2 line-clamp-2">{{ $article->title }}</h3>
                        <p class="muted small mb-3 line-clamp-3">{{ $article->excerpt }}</p>
                        <div class="muted small mt-auto border-top pt-3 d-flex justify-content-between">
                            <span>{{ $article->published_at?->translatedFormat('d M Y') }}</span>
                            <span>{{ $article->reading_time }} menit baca</span>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12"><div class="card-clean empty-state">Artikel tidak ditemukan.</div></div>
        @endforelse
    </div>

    @if ($articles->hasPages())
        <div class="d-flex justify-content-center">{{ $articles->onEachSide(1)->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
