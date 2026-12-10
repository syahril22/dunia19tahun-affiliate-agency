@extends('layouts.app')

@section('title', $article->title)
@section('page-heading', 'Artikel')

@section('content')
<div class="container-fluid px-0">
    <a href="{{ route('articles.index') }}" class="btn btn-light border mb-4"><x-icon name="arrow-left" size="16" /> Semua Artikel</a>

    <div class="row g-4">
        <div class="col-xl-8">
            <article class="card-clean overflow-hidden">
                <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="cover">
                <div class="p-4 p-md-5">
                    <span class="badge rounded-pill mb-3" style="background:#f0efff;color:#635bff;">{{ $article->category }}</span>
                    <h1 class="fw-bold mb-3" style="font-size:clamp(24px,3vw,32px);letter-spacing:-.8px;">{{ $article->title }}</h1>
                    <div class="d-flex flex-wrap gap-3 muted small mb-4 pb-4 border-bottom">
                        <span class="d-flex align-items-center gap-1"><x-icon name="user" size="14" /> {{ $article->author }}</span>
                        <span class="d-flex align-items-center gap-1"><x-icon name="calendar" size="14" /> {{ $article->published_at?->translatedFormat('d F Y') }}</span>
                        <span class="d-flex align-items-center gap-1"><x-icon name="clock" size="14" /> {{ $article->reading_time }} menit baca</span>
                    </div>
                    <p class="fw-semibold mb-4" style="font-size:16px;color:#20243a;">{{ $article->excerpt }}</p>
                    <div class="prose">
                        @foreach ($article->paragraphs as $paragraph)
                            <p>{!! nl2br(e($paragraph)) !!}</p>
                        @endforeach
                    </div>
                </div>
            </article>
        </div>

        <div class="col-xl-4">
            <div class="card-clean p-4 mb-4">
                <h5 class="fw-bold mb-3">Artikel Terkait</h5>
                @forelse ($related as $item)
                    <a href="{{ route('articles.show', $item->slug) }}" class="d-flex gap-3 text-decoration-none text-reset py-2 {{ ! $loop->last ? 'border-bottom' : '' }}" style="border-color:#f1f2f7 !important;">
                        <img src="{{ $item->thumbnail_url }}" alt="" style="width:76px;height:58px;object-fit:cover;border-radius:10px;flex-shrink:0;">
                        <div class="min-w-0">
                            <div class="fw-semibold small line-clamp-2">{{ $item->title }}</div>
                            <div class="muted" style="font-size:11.5px;">{{ $item->published_at?->translatedFormat('d M Y') }}</div>
                        </div>
                    </a>
                @empty
                    <div class="muted small">Belum ada artikel lain.</div>
                @endforelse
            </div>

            <div class="hero-gradient rounded-4 p-4">
                <h5 class="fw-bold mb-2">Butuh bantuan affiliate?</h5>
                <p class="small mb-3" style="opacity:.9;">Lihat paket layanan kami untuk brand maupun kreator.</p>
                <a href="{{ route('services.index') }}" class="btn btn-light btn-sm">Lihat Layanan</a>
            </div>
        </div>
    </div>
</div>
@endsection
