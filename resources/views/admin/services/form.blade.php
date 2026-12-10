@extends('layouts.admin')

@php $isEdit = $service->exists; @endphp

@section('title', $isEdit ? 'Ubah Layanan' : 'Tambah Layanan')
@section('page-heading', $isEdit ? 'Ubah Layanan' : 'Tambah Layanan')
@section('page-subtitle', 'Lengkapi informasi paket layanan agensi.')

@section('content')
    <a href="{{ route('admin.services.index') }}" class="btn btn-light border mb-4">
        <x-icon name="arrow-left" size="16" /> Kembali ke daftar
    </a>

    <form action="{{ $isEdit ? route('admin.services.update', $service) : route('admin.services.store') }}"
          method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="card-clean p-4">
                    <h3 class="section-title mb-4">Informasi Layanan</h3>

                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label" for="name">Nama Layanan <span class="req">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $service->name) }}"
                                   class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Paket Kelola Akun TikTok">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-5">
                            <label class="form-label" for="category">Kategori <span class="req">*</span></label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror">
                                <option value="">— Pilih kategori —</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}" @selected(old('category', $service->category) === $category)>{{ $category }}</option>
                                @endforeach
                            </select>
                            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="short_description">Deskripsi Singkat <span class="req">*</span></label>
                            <input type="text" name="short_description" id="short_description" maxlength="255"
                                   value="{{ old('short_description', $service->short_description) }}"
                                   class="form-control @error('short_description') is-invalid @enderror" placeholder="Satu kalimat yang menjelaskan layanan">
                            @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="description">Deskripsi Lengkap <span class="req">*</span></label>
                            <textarea name="description" id="description" rows="6"
                                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="features">Fitur / Yang Didapat</label>
                            <textarea name="features" id="features" rows="5"
                                      class="form-control @error('features') is-invalid @enderror"
                                      placeholder="Tulis satu fitur per baris">{{ old('features', $service->features) }}</textarea>
                            <div class="form-text">Satu baris = satu poin fitur.</div>
                            @error('features') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card-clean p-4 mb-4">
                    <h3 class="section-title mb-4">Harga & Status</h3>

                    <div class="mb-3">
                        <label class="form-label" for="price">Harga (Rp) <span class="req">*</span></label>
                        <input type="number" name="price" id="price" min="0" step="1000"
                               value="{{ old('price', $service->price !== null ? (int) $service->price : '') }}"
                               class="form-control @error('price') is-invalid @enderror" placeholder="1500000">
                        <div class="form-text">Isi 0 jika harga menyesuaikan / gratis konsultasi.</div>
                        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="price_unit">Satuan Harga <span class="req">*</span></label>
                        <input type="text" name="price_unit" id="price_unit" list="price_units"
                               value="{{ old('price_unit', $service->price_unit) }}"
                               class="form-control @error('price_unit') is-invalid @enderror">
                        <datalist id="price_units">
                            <option value="per bulan"><option value="per video"><option value="per sesi"><option value="per kampanye"><option value="per orang">
                        </datalist>
                        @error('price_unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-check form-switch">
                        <input type="hidden" name="is_active" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="is_active"
                               @checked(old('is_active', $service->is_active))>
                        <label class="form-check-label fw-semibold" for="is_active">Tampilkan di website (Aktif)</label>
                    </div>
                </div>

                <div class="card-clean p-4 mb-4">
                    @include('admin.partials.image-upload', [
                        'name' => 'image',
                        'label' => 'Gambar Layanan',
                        'current' => $service->image ? $service->image_url : null,
                        'removable' => true,
                    ])
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary py-2">
                        <x-icon name="check" size="16" /> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Layanan' }}
                    </button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </div>
        </div>
    </form>
@endsection
