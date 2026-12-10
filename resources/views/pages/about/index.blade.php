
@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('page-heading', 'Tentang Kami')

@section('content')
<div class="container-fluid px-0">

    <div class="p-4 p-md-5 mb-4 rounded-4 text-white"
         style="background: linear-gradient(135deg, #635bff, #8b5cf6);">
        <span class="badge bg-white text-dark mb-3">COMPANY PROFILE</span>
        <h2 class="fw-bold mb-3">{{ $profile->tagline ?? 'Consistency. Discipline. Responsibility' }}</h2>
        <p class="mb-0" style="max-width: 650px;">
            {{ $profile?->company_name ?? 'Dunia19Tahun' }} merupakan agensi affiliate yang berfokus
            pada pengelolaan akun, produksi konten, dan evaluasi performa
            untuk membantu kegiatan pemasaran digital menjadi lebih terarah.
        </p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Profil Agensi</h5>
                    <p class="text-secondary" style="white-space: pre-line;">{{ $profile->about ?? 'Dunia19Tahun dirancang sebagai pusat pengelolaan akun affiliate di platform TikTok dan Shopee. Setiap akun memiliki penanggung jawab agar pekerjaan, target, dan evaluasi dapat dipantau dengan lebih mudah.' }}</p>

                    <h6 class="fw-bold mt-4">Visi</h6>
                    <p class="text-secondary">
                        {{ $profile->vision ?? 'Membangun sistem kerja affiliate yang terorganisir, produktif, dan berorientasi pada evaluasi kinerja.' }}
                    </p>

                    <h6 class="fw-bold mt-4">Misi</h6>
                    <ul class="text-secondary mb-0">
                        @forelse ($profile?->mission_list ?? [] as $mission)
                            <li>{{ $mission }}</li>
                        @empty
                            <li>Mengelola akun dan tanggung jawab tim secara jelas.</li>
                            <li>Mendorong produksi konten yang konsisten.</li>
                            <li>Memantau target dan mengevaluasi performa akun.</li>
                            <li>Menggunakan data sebagai dasar pengambilan keputusan.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Layanan Utama</h5>

                    @foreach ($services as $service)
                        <div class="d-flex gap-3 {{ $loop->last ? '' : 'mb-4' }}">
                            <div class="rounded-3 p-3 align-self-start"
                                 style="background:#eeecff; color:#635bff;">
                                <strong>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</strong>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">{{ $service->name }}</h6>
                                <p class="text-secondary small mb-0">{{ $service->short_description }}</p>
                            </div>
                        </div>
                    @endforeach

                    <a href="{{ route('services.index') }}" class="btn btn-outline-primary btn-sm mt-4">Lihat Semua Layanan</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Alur Kerja Affiliate</h5>

            <div class="row g-3">
                <div class="col-md-3">
                    <div class="p-3 rounded-3 h-100"
                         style="background:#f7f7fb;">
                        <span class="text-primary fw-bold">01</span>
                        <h6 class="fw-bold mt-2">Riset Produk</h6>
                        <p class="text-secondary small mb-0">
                            Memilih produk yang sesuai dengan niche akun.
                        </p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-3 rounded-3 h-100"
                         style="background:#f7f7fb;">
                        <span class="text-primary fw-bold">02</span>
                        <h6 class="fw-bold mt-2">Produksi Konten</h6>
                        <p class="text-secondary small mb-0">
                            Menyiapkan konsep, video, dan materi publikasi.
                        </p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-3 rounded-3 h-100"
                         style="background:#f7f7fb;">
                        <span class="text-primary fw-bold">03</span>
                        <h6 class="fw-bold mt-2">Publikasi</h6>
                        <p class="text-secondary small mb-0">
                            Mengunggah konten sesuai jadwal yang ditetapkan.
                        </p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-3 rounded-3 h-100"
                         style="background:#f7f7fb;">
                        <span class="text-primary fw-bold">04</span>
                        <h6 class="fw-bold mt-2">Evaluasi</h6>
                        <p class="text-secondary small mb-0">
                            Meninjau hasil dan menentukan strategi lanjutan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if ($profile)
        <div class="row g-4 mt-2">
            @php
                $contacts = array_filter([
                    ['mail', 'Email', $profile->email, $profile->email ? 'mailto:' . $profile->email : null],
                    ['phone', 'WhatsApp', $profile->phone, $profile->phone ? 'https://wa.me/' . preg_replace('/^0/', '62', preg_replace('/\D/', '', $profile->phone)) : null],
                    ['instagram', 'Instagram', $profile->instagram, $profile->instagram ? 'https://instagram.com/' . ltrim($profile->instagram, '@') : null],
                    ['music', 'TikTok', $profile->tiktok, $profile->tiktok ? 'https://www.tiktok.com/@' . ltrim($profile->tiktok, '@') : null],
                    ['map-pin', 'Alamat', $profile->address, null],
                ], fn ($c) => ! empty($c[2]));
            @endphp
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Hubungi Kami</h5>
                        <div class="row g-3">
                            @foreach ($contacts as [$icon, $label, $value, $link])
                                <div class="col-sm-6 col-xl">
                                    <div class="p-3 rounded-3 h-100 d-flex gap-3 align-items-start" style="background:#f7f7fb;">
                                        <span class="text-primary"><x-icon :name="$icon" size="20" /></span>
                                        <div class="min-w-0">
                                            <div class="small text-secondary">{{ $label }}</div>
                                            @if ($link)
                                                <a href="{{ $link }}" target="_blank" class="fw-semibold text-decoration-none text-break">{{ $value }}</a>
                                            @else
                                                <div class="fw-semibold">{{ $value }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
