@extends('layouts.admin')

@php $isEdit = $employee->exists; @endphp

@section('title', $isEdit ? 'Ubah Anggota Tim' : 'Tambah Anggota Tim')
@section('page-heading', $isEdit ? 'Ubah Anggota Tim' : 'Tambah Anggota Tim')
@section('page-subtitle', 'Lengkapi data anggota tim agensi.')

@section('content')
    <a href="{{ route('admin.employees.index') }}" class="btn btn-light border mb-4">
        <x-icon name="arrow-left" size="16" /> Kembali ke daftar
    </a>

    <form action="{{ $isEdit ? route('admin.employees.update', $employee) : route('admin.employees.store') }}"
          method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="card-clean p-4">
                    <h3 class="section-title mb-4">Data Anggota</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Nama Lengkap <span class="req">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $employee->name) }}"
                                   class="form-control @error('name') is-invalid @enderror">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="position">Jabatan <span class="req">*</span></label>
                            <input type="text" name="position" id="position" list="positions" value="{{ old('position', $employee->position) }}"
                                   class="form-control @error('position') is-invalid @enderror">
                            <datalist id="positions">
                                <option value="Agency Owner"><option value="Affiliate Content Creator"><option value="Video Editor"><option value="Host Live Streaming"><option value="Admin & Finance">
                            </datalist>
                            @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $employee->email) }}"
                                   class="form-control @error('email') is-invalid @enderror" placeholder="nama@dunia19tahun.com">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phone">Nomor Telepon</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $employee->phone) }}"
                                   class="form-control @error('phone') is-invalid @enderror" placeholder="0812-xxxx-xxxx">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="joined_at">Tanggal Bergabung</label>
                            <input type="date" name="joined_at" id="joined_at" max="{{ now()->toDateString() }}"
                                   value="{{ old('joined_at', optional($employee->joined_at)->toDateString()) }}"
                                   class="form-control @error('joined_at') is-invalid @enderror">
                            @error('joined_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="status">Status <span class="req">*</span></label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected(old('status', $employee->status) === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="notes">Catatan</label>
                            <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $employee->notes) }}</textarea>
                            @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card-clean p-4 mb-4">
                    @include('admin.partials.image-upload', [
                        'name' => 'photo',
                        'label' => 'Foto Anggota',
                        'current' => $employee->photo_url,
                        'removable' => true,
                    ])
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary py-2">
                        <x-icon name="check" size="16" /> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Anggota' }}
                    </button>
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </div>
        </div>
    </form>
@endsection
