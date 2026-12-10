@extends('layouts.admin')

@php $isEdit = $gallery->exists; @endphp

@section('title', $isEdit ? 'Ubah Foto Galeri' : 'Upload Foto Galeri')
@section('page-heading', $isEdit ? 'Ubah Foto Galeri' : 'Upload Foto Galeri')
@section('page-subtitle', 'Tambahkan dokumentasi kegiatan agensi.')

@section('content')
    <a href="{{ route('admin.galleries.index') }}" class="btn btn-light border mb-4">
        <x-icon name="arrow-left" size="16" /> Kembali ke galeri
    </a>

    <form action="{{ $isEdit ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}"
          method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card-clean p-4 h-100">
                    @include('admin.partials.image-upload', [
                        'name' => 'image',
                        'label' => 'File Foto',
                        'current' => $gallery->image ? $gallery->image_url : null,
                        'required' => ! $isEdit,
                    ])
                    @if ($isEdit)
                        <div class="form-text mt-2">Biarkan kosong jika tidak ingin mengganti foto.</div>
                    @endif
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card-clean p-4">
                    <h3 class="section-title mb-4">Detail Foto</h3>

                    <div class="mb-3">
                        <label class="form-label" for="title">Judul Foto <span class="req">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title', $gallery->title) }}"
                               class="form-control @error('title') is-invalid @enderror" placeholder="Contoh: Sesi Produksi Konten Fashion">
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="category">Kategori <span class="req">*</span></label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror">
                                <option value="">— Pilih kategori —</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}" @selected(old('category', $gallery->category) === $category)>{{ $category }}</option>
                                @endforeach
                            </select>
                            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="taken_at">Tanggal Foto</label>
                            <input type="date" name="taken_at" id="taken_at" max="{{ now()->toDateString() }}"
                                   value="{{ old('taken_at', optional($gallery->taken_at)->toDateString()) }}"
                                   class="form-control @error('taken_at') is-invalid @enderror">
                            @error('taken_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="description">Keterangan</label>
                        <textarea name="description" id="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Ceritakan singkat tentang foto ini">{{ old('description', $gallery->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('admin.galleries.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <x-icon name="check" size="16" /> {{ $isEdit ? 'Simpan Perubahan' : 'Upload Foto' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
