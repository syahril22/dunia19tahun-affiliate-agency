@extends('layouts.admin')

@php $isEdit = $account->exists; @endphp

@section('title', $isEdit ? 'Ubah Akun Affiliate' : 'Tambah Akun Affiliate')
@section('page-heading', $isEdit ? 'Ubah Akun Affiliate' : 'Tambah Akun Affiliate')
@section('page-subtitle', 'Lengkapi data akun affiliate dan penanggung jawabnya.')

@section('content')
    <a href="{{ route('admin.affiliate-accounts.index') }}" class="btn btn-light border mb-4">
        <x-icon name="arrow-left" size="16" /> Kembali ke daftar
    </a>

    <form action="{{ $isEdit ? route('admin.affiliate-accounts.update', $account) : route('admin.affiliate-accounts.store') }}"
          method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="card-clean p-4">
                    <h3 class="section-title mb-4">Data Akun</h3>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="account_name">Nama Akun <span class="req">*</span></label>
                            <input type="text" name="account_name" id="account_name" value="{{ old('account_name', $account->account_name) }}"
                                   class="form-control @error('account_name') is-invalid @enderror" placeholder="Contoh: Semuakitaspil">
                            @error('account_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="username">Username <span class="req">*</span></label>
                            <input type="text" name="username" id="username" value="{{ old('username', $account->username) }}"
                                   class="form-control @error('username') is-invalid @enderror" placeholder="@namaakun">
                            @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="platform">Platform <span class="req">*</span></label>
                            <select name="platform" id="platform" class="form-select @error('platform') is-invalid @enderror">
                                @foreach ($platforms as $platform)
                                    <option value="{{ $platform }}" @selected(old('platform', $account->platform) === $platform)>{{ $platform }}</option>
                                @endforeach
                            </select>
                            @error('platform') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="niche">Niche <span class="req">*</span></label>
                            <input type="text" name="niche" id="niche" value="{{ old('niche', $account->niche) }}"
                                   class="form-control @error('niche') is-invalid @enderror" placeholder="Contoh: Fashion Wanita">
                            @error('niche') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="target_audience">Target Audiens <span class="req">*</span></label>
                            <input type="text" name="target_audience" id="target_audience" value="{{ old('target_audience', $account->target_audience) }}"
                                   class="form-control @error('target_audience') is-invalid @enderror" placeholder="Contoh: Wanita usia 18-35 tahun">
                            @error('target_audience') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="employee_id">Penanggung Jawab <span class="req">*</span></label>
                            <select name="employee_id" id="employee_id" class="form-select @error('employee_id') is-invalid @enderror">
                                <option value="">— Pilih anggota tim —</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}" @selected((string) old('employee_id', $account->employee_id) === (string) $employee->id)>{{ $employee->name }} — {{ $employee->position }}</option>
                                @endforeach
                            </select>
                            @error('employee_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="monthly_target">Target/Bulan <span class="req">*</span></label>
                            <input type="number" name="monthly_target" id="monthly_target" min="0"
                                   value="{{ old('monthly_target', $account->monthly_target) }}"
                                   class="form-control @error('monthly_target') is-invalid @enderror" placeholder="600">
                            @error('monthly_target') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="status">Status <span class="req">*</span></label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected(old('status', $account->status) === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="description">Deskripsi Akun <span class="req">*</span></label>
                            <textarea name="description" id="description" rows="4"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Jenis konten yang dibuat di akun ini">{{ old('description', $account->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card-clean p-4 mb-4">
                    @include('admin.partials.image-upload', [
                        'name' => 'profile_image',
                        'label' => 'Foto Profil / Screenshot Akun',
                        'current' => $account->profile_image ? $account->image_url : null,
                        'required' => ! $isEdit,
                    ])
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary py-2">
                        <x-icon name="check" size="16" /> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Akun' }}
                    </button>
                    <a href="{{ route('admin.affiliate-accounts.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </div>
        </div>
    </form>
@endsection
