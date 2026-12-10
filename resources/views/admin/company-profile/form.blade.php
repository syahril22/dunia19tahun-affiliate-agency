@extends('layouts.admin')

@php $isEdit = $profile->exists; @endphp

@section('title', $isEdit ? 'Ubah Profil Perusahaan' : 'Buat Profil Perusahaan')
@section('page-heading', $isEdit ? 'Ubah Profil Perusahaan' : 'Buat Profil Perusahaan')
@section('page-subtitle', 'Data ini tampil di halaman Tentang Kami & kop laporan PDF.')

@section('content')
    <a href="{{ route('admin.company-profile.show') }}" class="btn btn-light border mb-4">
        <x-icon name="arrow-left" size="16" /> Kembali
    </a>

    <form action="{{ $isEdit ? route('admin.company-profile.update') : route('admin.company-profile.store') }}"
          method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="card-clean p-4 mb-4">
                    <h3 class="section-title mb-4">Identitas Perusahaan</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="company_name">Nama Perusahaan <span class="req">*</span></label>
                            <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $profile->company_name) }}"
                                   class="form-control @error('company_name') is-invalid @enderror">
                            @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="tagline">Tagline</label>
                            <input type="text" name="tagline" id="tagline" value="{{ old('tagline', $profile->tagline) }}"
                                   class="form-control @error('tagline') is-invalid @enderror">
                            @error('tagline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="about">Tentang Perusahaan <span class="req">*</span></label>
                            <textarea name="about" id="about" rows="5" class="form-control @error('about') is-invalid @enderror">{{ old('about', $profile->about) }}</textarea>
                            @error('about') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="vision">Visi <span class="req">*</span></label>
                            <textarea name="vision" id="vision" rows="2" class="form-control @error('vision') is-invalid @enderror">{{ old('vision', $profile->vision) }}</textarea>
                            @error('vision') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="mission">Misi <span class="req">*</span></label>
                            <textarea name="mission" id="mission" rows="5" class="form-control @error('mission') is-invalid @enderror"
                                      placeholder="Tulis satu misi per baris">{{ old('mission', $profile->mission) }}</textarea>
                            <div class="form-text">Satu baris = satu poin misi.</div>
                            @error('mission') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="card-clean p-4">
                    <h3 class="section-title mb-4">Kontak & Media Sosial</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="owner_name">Nama Pemilik</label>
                            <input type="text" name="owner_name" id="owner_name" value="{{ old('owner_name', $profile->owner_name) }}" class="form-control @error('owner_name') is-invalid @enderror">
                            @error('owner_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="founded_year">Tahun Berdiri</label>
                            <input type="number" name="founded_year" id="founded_year" min="2000" max="{{ date('Y') }}" value="{{ old('founded_year', $profile->founded_year) }}" class="form-control @error('founded_year') is-invalid @enderror">
                            @error('founded_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $profile->email) }}" class="form-control @error('email') is-invalid @enderror">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phone">Telepon / WhatsApp</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $profile->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="address">Alamat</label>
                            <input type="text" name="address" id="address" value="{{ old('address', $profile->address) }}" class="form-control @error('address') is-invalid @enderror">
                            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="instagram">Instagram</label>
                            <input type="text" name="instagram" id="instagram" value="{{ old('instagram', $profile->instagram) }}" class="form-control @error('instagram') is-invalid @enderror" placeholder="@dunia19tahun">
                            @error('instagram') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="tiktok">TikTok</label>
                            <input type="text" name="tiktok" id="tiktok" value="{{ old('tiktok', $profile->tiktok) }}" class="form-control @error('tiktok') is-invalid @enderror" placeholder="@dunia19tahun">
                            @error('tiktok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card-clean p-4 mb-4">
                    @include('admin.partials.image-upload', [
                        'name' => 'logo',
                        'label' => 'Logo Perusahaan',
                        'current' => $profile->logo_url,
                        'removable' => true,
                    ])
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary py-2">
                        <x-icon name="check" size="16" /> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Profil' }}
                    </button>
                    <a href="{{ route('admin.company-profile.show') }}" class="btn btn-light border">Batal</a>
                </div>
            </div>
        </div>
    </form>
@endsection
