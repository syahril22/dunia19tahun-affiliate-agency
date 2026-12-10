@extends('layouts.admin')

@section('title', 'Profil Perusahaan')
@section('page-heading', 'Profil Perusahaan')
@section('page-subtitle', 'Informasi perusahaan yang tampil di halaman Tentang Kami.')

@section('content')
    @if (! $profile)
        <div class="card-clean empty-state">
            <x-icon name="building" size="46" />
            <div class="fw-bold text-dark fs-5 mb-1">Profil perusahaan belum dibuat</div>
            <p class="small mb-3">Buat profil agar halaman Tentang Kami menampilkan informasi perusahaan.</p>
            <a href="{{ route('admin.company-profile.create') }}" class="btn btn-primary"><x-icon name="plus" size="16" /> Buat Profil Perusahaan</a>
        </div>
    @else
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1">{{ $profile->company_name }}</h2>
                <p class="muted mb-0">Terakhir diperbarui {{ $profile->updated_at->diffForHumans() }}.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('about.index') }}" target="_blank" class="btn btn-light border"><x-icon name="eye" size="16" /> Lihat di Website</a>
                <a href="{{ route('admin.company-profile.edit') }}" class="btn btn-primary"><x-icon name="pencil" size="16" /> Ubah Profil</a>
            </div>
        </div>

        <div class="hero-gradient rounded-4 p-4 p-md-5 mb-4 d-flex flex-wrap align-items-center gap-4">
            @if ($profile->logo_url)
                <img src="{{ $profile->logo_url }}" alt="Logo" style="width:86px;height:86px;border-radius:22px;object-fit:cover;background:#fff;">
            @else
                <div class="brand-logo" style="width:86px;height:86px;border-radius:22px;background:#fff;color:#635bff;font-size:40px;">A</div>
            @endif
            <div>
                <span class="badge bg-white text-dark mb-2">COMPANY PROFILE</span>
                <h3 class="fw-bold mb-1">{{ $profile->company_name }}</h3>
                <div style="opacity:.9;">{{ $profile->tagline }}</div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card-clean p-4 h-100">
                    <h3 class="section-title mb-3">Tentang Perusahaan</h3>
                    <p class="text-secondary" style="white-space:pre-line;">{{ $profile->about }}</p>

                    <h6 class="fw-bold mt-4">Visi</h6>
                    <p class="text-secondary">{{ $profile->vision }}</p>

                    <h6 class="fw-bold mt-4">Misi</h6>
                    <ul class="text-secondary mb-0">
                        @foreach ($profile->mission_list as $mission)
                            <li>{{ $mission }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card-clean p-4 mb-4">
                    <h3 class="section-title mb-3">Informasi & Kontak</h3>
                    @php
                        $rows = [
                            ['user', 'Pemilik', $profile->owner_name],
                            ['calendar', 'Tahun Berdiri', $profile->founded_year],
                            ['mail', 'Email', $profile->email],
                            ['phone', 'Telepon/WhatsApp', $profile->phone],
                            ['map-pin', 'Alamat', $profile->address],
                            ['instagram', 'Instagram', $profile->instagram],
                            ['music', 'TikTok', $profile->tiktok],
                        ];
                    @endphp
                    @foreach ($rows as [$icon, $label, $value])
                        <div class="d-flex gap-3 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}" style="border-color:#f1f2f7 !important;">
                            <span class="text-primary"><x-icon :name="$icon" size="17" /></span>
                            <div>
                                <div class="muted small">{{ $label }}</div>
                                <div class="fw-semibold">{{ $value ?: '-' }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="card-clean p-4" style="border-color:#ffe1e1;">
                    <h3 class="section-title mb-1 text-danger">Hapus Profil</h3>
                    <p class="muted small mb-3">Profil yang dihapus dapat dibuat ulang kembali.</p>
                    <button type="button" class="btn btn-soft-danger btn-sm"
                            data-delete-url="{{ route('admin.company-profile.destroy') }}"
                            data-delete-name="Profil {{ $profile->company_name }}"><x-icon name="trash" size="14" /> Hapus Profil Perusahaan</button>
                </div>
            </div>
        </div>
    @endif
@endsection
