@extends('layouts.admin')

@section('title', 'Pengaturan Akun')
@section('page-heading', 'Pengaturan Akun')
@section('page-subtitle', 'Ubah nama, email, dan password akun administrator.')

@section('content')
    <form action="{{ route('admin.account.update') }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card-clean p-4 h-100">
                    <h3 class="section-title mb-4">Profil Admin</h3>
                    <div class="mb-3">
                        <label class="form-label" for="name">Nama <span class="req">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="form-label" for="email">Email Login <span class="req">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card-clean p-4 h-100">
                    <h3 class="section-title mb-1">Ganti Password</h3>
                    <p class="muted small mb-4">Kosongkan jika tidak ingin mengganti password. Password disimpan dalam bentuk Hash (bcrypt).</p>
                    <div class="mb-3">
                        <label class="form-label" for="current_password">Password Saat Ini</label>
                        <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password">
                        @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="new_password">Password Baru</label>
                        <input type="password" name="new_password" id="new_password" class="form-control @error('new_password') is-invalid @enderror" autocomplete="new-password">
                        @error('new_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="form-label" for="new_password_confirmation">Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" autocomplete="new-password">
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
            <button type="submit" class="btn btn-primary"><x-icon name="check" size="16" /> Simpan Pengaturan</button>
        </div>
    </form>
@endsection
