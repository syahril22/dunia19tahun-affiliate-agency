@extends('layouts.admin')

@php $isEdit = $article->exists; @endphp

@section('title', $isEdit ? 'Ubah Artikel' : 'Tambah Artikel')
@section('page-heading', $isEdit ? 'Ubah Artikel' : 'Tambah Artikel')
@section('page-subtitle', $isEdit ? 'Perbarui isi artikel yang sudah ada.' : 'Tulis artikel baru untuk website.')

@section('content')
    <a href="{{ route('admin.articles.index') }}" class="btn btn-light border mb-4">
        <x-icon name="arrow-left" size="16" /> Kembali ke daftar
    </a>

    <form action="{{ $isEdit ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
          method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="card-clean p-4">
                    <h3 class="section-title mb-4">Konten Artikel</h3>

                    <div class="mb-3">
                        <label class="form-label" for="title">Judul Artikel <span class="req">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title', $article->title) }}"
                               class="form-control @error('title') is-invalid @enderror" placeholder="Contoh: 5 Tips Membuat Hook Video Affiliate">
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="excerpt">Ringkasan <span class="req">*</span></label>
                        <textarea name="excerpt" id="excerpt" rows="2" maxlength="300"
                                  class="form-control @error('excerpt') is-invalid @enderror"
                                  placeholder="Ringkasan singkat yang tampil di daftar artikel (20–300 karakter)">{{ old('excerpt', $article->excerpt) }}</textarea>
                        @error('excerpt') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="form-label" for="content">Isi Artikel <span class="req">*</span></label>
                        <textarea name="content" id="content" rows="16"
                                  class="form-control @error('content') is-invalid @enderror"
                                  placeholder="Tulis isi artikel di sini...">{{ old('content', $article->content) }}</textarea>
                        <div class="form-text">Pisahkan paragraf dengan satu baris kosong (Enter 2x).</div>
                        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card-clean p-4 mb-4">
                    <h3 class="section-title mb-4">Pengaturan</h3>

                    <div class="mb-3">
                        <label class="form-label" for="category">Kategori <span class="req">*</span></label>
                        <select name="category" id="category" class="form-select @error('category') is-invalid @enderror">
                            <option value="">— Pilih kategori —</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected(old('category', $article->category) === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="author">Penulis <span class="req">*</span></label>
                        <input type="text" name="author" id="author" value="{{ old('author', $article->author) }}"
                               class="form-control @error('author') is-invalid @enderror">
                        @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="status">Status <span class="req">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected(old('status', $article->status) === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="form-label" for="published_at">Tanggal Publikasi</label>
                        <input type="datetime-local" name="published_at" id="published_at"
                               value="{{ old('published_at', optional($article->published_at)->format('Y-m-d\TH:i')) }}"
                               class="form-control @error('published_at') is-invalid @enderror">
                        <div class="form-text">Kosongkan untuk memakai waktu sekarang.</div>
                        @error('published_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="card-clean p-4 mb-4">
                    @include('admin.partials.image-upload', [
                        'name' => 'thumbnail',
                        'label' => 'Gambar Thumbnail',
                        'current' => $article->thumbnail ? $article->thumbnail_url : null,
                        'removable' => true,
                    ])
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary py-2">
                        <x-icon name="check" size="16" /> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Artikel' }}
                    </button>
                    <a href="{{ route('admin.articles.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </div>
        </div>
    </form>
@endsection
