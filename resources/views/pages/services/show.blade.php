@extends('layouts.app')

@section('title', $service->name)
@section('page-heading', 'Detail Layanan')

@section('content')
<div class="container-fluid px-0">
    <a href="{{ route('services.index') }}" class="btn btn-light border mb-4"><x-icon name="arrow-left" size="16" /> Semua Layanan</a>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card-clean overflow-hidden">
                <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="cover" style="aspect-ratio:16/9;">
                <div class="p-4 p-md-5">
                    <span class="badge rounded-pill mb-3" style="background:#f0efff;color:#635bff;">{{ $service->category }}</span>
                    <h2 class="fw-bold mb-3">{{ $service->name }}</h2>
                    <div class="prose">
                        @foreach (preg_split('/\R{2,}/', $service->description) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card-clean p-4 mb-4" style="position:sticky;top:20px;">
                <div class="muted small">Mulai dari</div>
                <div class="fw-bold mb-1" style="font-size:30px;color:#635bff;letter-spacing:-1px;">{{ $service->price > 0 ? $service->formatted_price : 'Gratis' }}</div>
                <div class="muted small mb-4">{{ $service->price_unit }}</div>

                @if ($service->feature_list)
                    <h6 class="fw-bold mb-3">Yang Anda dapatkan</h6>
                    <ul class="list-unstyled mb-4">
                        @foreach ($service->feature_list as $feature)
                            <li class="d-flex gap-2 mb-2"><span class="text-success"><x-icon name="check-circle" size="17" /></span> <span>{{ $feature }}</span></li>
                        @endforeach
                    </ul>
                @endif

                @if ($profile?->phone)
                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $profile->phone)) }}?text={{ urlencode('Halo ' . $profile->company_name . ', saya tertarik dengan layanan ' . $service->name) }}"
                       target="_blank" class="btn btn-primary w-100 py-2">Konsultasi via WhatsApp</a>
                @endif
                @if ($profile?->email)
                    <a href="mailto:{{ $profile->email }}?subject={{ rawurlencode('Pertanyaan layanan ' . $service->name) }}" class="btn btn-light border w-100 mt-2">Kirim Email</a>
                @endif
            </div>
        </div>
    </div>

    @if ($others->isNotEmpty())
        <h5 class="fw-bold mb-3">Layanan lainnya</h5>
        <div class="row g-4">
            @foreach ($others as $other)
                <div class="col-md-4">
                    <a href="{{ route('services.show', $other->slug) }}" class="card-clean p-3 d-flex gap-3 align-items-center text-decoration-none text-reset hover-lift h-100">
                        <img src="{{ $other->image_url }}" alt="" style="width:72px;height:56px;object-fit:cover;border-radius:10px;">
                        <div class="min-w-0">
                            <div class="fw-bold small">{{ $other->name }}</div>
                            <div class="muted small">{{ $other->price > 0 ? $other->formatted_price : 'Gratis' }} · {{ $other->price_unit }}</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
