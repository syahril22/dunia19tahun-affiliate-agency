@extends('layouts.app')

@section('title', 'Layanan')
@section('page-heading', 'Layanan')

@section('content')
<div class="container-fluid px-0">

    <div class="p-4 p-md-5 mb-4 rounded-4 hero-gradient">
        <span class="badge bg-white text-dark mb-3">PRODUK & LAYANAN</span>
        <h2 class="fw-bold mb-3">Solusi affiliate dari riset produk sampai laporan performa</h2>
        <p class="mb-0" style="max-width: 680px; opacity:.92;">
            Pilih paket yang sesuai kebutuhan Anda — baik untuk brand yang ingin
            produknya dipromosikan, maupun kreator yang ingin akunnya dikelola secara profesional.
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('services.index') }}" class="chip {{ ! request('category') ? 'active' : '' }}">Semua</a>
        @foreach ($categories as $category)
            <a href="{{ route('services.index', ['category' => $category]) }}" class="chip {{ request('category') === $category ? 'active' : '' }}">{{ $category }}</a>
        @endforeach
    </div>

    <div class="row g-4 mb-4">
        @forelse ($services as $service)
            <div class="col-12 col-md-6 col-xl-4">
                <article class="card-clean overflow-hidden h-100 d-flex flex-column hover-lift">
                    <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="cover">
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <span class="badge rounded-pill align-self-start mb-2" style="background:#f0efff;color:#635bff;">{{ $service->category }}</span>
                        <h3 class="h5 fw-bold mb-2">{{ $service->name }}</h3>
                        <p class="muted small mb-3">{{ $service->short_description }}</p>

                        @if ($service->feature_list)
                            <ul class="list-unstyled small mb-3">
                                @foreach (array_slice($service->feature_list, 0, 3) as $feature)
                                    <li class="d-flex gap-2 mb-1"><span class="text-success"><x-icon name="check" size="15" /></span> {{ $feature }}</li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="border-top pt-3 mt-auto d-flex justify-content-between align-items-end gap-2">
                            <div>
                                <div class="muted" style="font-size:11px;">Mulai dari</div>
                                <div class="fw-bold fs-5" style="color:#635bff;">{{ $service->price > 0 ? $service->formatted_price : 'Gratis' }}</div>
                                <div class="muted" style="font-size:11px;">{{ $service->price_unit }}</div>
                            </div>
                            <a href="{{ route('services.show', $service->slug) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="card-clean empty-state">Belum ada layanan yang tersedia.</div></div>
        @endforelse
    </div>

    <div class="card-clean p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h5 class="fw-bold mb-1">Tertarik bekerja sama?</h5>
            <p class="muted mb-0">Konsultasikan kebutuhan Anda dengan tim kami — gratis.</p>
        </div>
        @if ($profile?->phone)
            <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $profile->phone)) }}" target="_blank" class="btn btn-primary">Hubungi via WhatsApp</a>
        @else
            <a href="{{ route('about.index') }}" class="btn btn-primary">Lihat Kontak</a>
        @endif
    </div>
</div>
@endsection
