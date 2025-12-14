@extends('layouts.app')

@section('title', 'Registrasi')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-user-plus"></i> Registrasi Akun Baru</h4>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" id="registerForm">
                        @csrf

                        <!-- Pilih Tipe Akun -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Tipe Akun <span class="text-danger">*</span></label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check p-3 border rounded">
                                        <input class="form-check-input" type="radio" name="role" id="roleUser" value="user" checked required>
                                        <label class="form-check-label w-100" for="roleUser">
                                            <strong><i class="fas fa-user"></i> User / Calon Adopter</strong>
                                            <p class="text-muted small mb-0">Untuk yang ingin mengadopsi hewan</p>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check p-3 border rounded">
                                        <input class="form-check-input" type="radio" name="role" id="roleShelter" value="shelter" required>
                                        <label class="form-check-label w-100" for="roleShelter">
                                            <strong><i class="fas fa-home"></i> Shelter</strong>
                                            <p class="text-muted small mb-0">Untuk pengelola shelter hewan</p>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('role')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <!-- Data Pribadi -->
                        <h5 class="mb-3"><i class="fas fa-user"></i> Data Pribadi</h5>

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" 
                                       id="password_confirmation" name="password_confirmation" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">No. Telepon <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone') }}" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" name="address" rows="2">{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Data Shelter (Hidden by default) -->
                        <div id="shelterFields" style="display: none;">
                            <hr>
                            <h5 class="mb-3"><i class="fas fa-home"></i> Data Shelter</h5>

                            <div class="mb-3">
                                <label for="shelter_name" class="form-label">Nama Shelter <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('shelter_name') is-invalid @enderror" 
                                       id="shelter_name" name="shelter_name" value="{{ old('shelter_name') }}">
                                @error('shelter_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="shelter_address" class="form-label">Alamat Shelter <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('shelter_address') is-invalid @enderror" 
                                          id="shelter_address" name="shelter_address" rows="2">{{ old('shelter_address') }}</textarea>
                                @error('shelter_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="shelter_phone" class="form-label">Telepon Shelter <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('shelter_phone') is-invalid @enderror" 
                                       id="shelter_phone" name="shelter_phone" value="{{ old('shelter_phone') }}">
                                @error('shelter_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="legal_document" class="form-label">Dokumen Legal (Opsional)</label>
                                <input type="file" class="form-control @error('legal_document') is-invalid @enderror" 
                                       id="legal_document" name="legal_document" accept=".pdf,.jpg,.jpeg,.png">
                                <small class="text-muted">Format: PDF, JPG, PNG. Max: 2MB</small>
                                @error('legal_document')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-plus"></i> Daftar
                            </button>
                        </div>

                        <div class="text-center mt-3">
                            <p class="mb-0">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const roleUser = document.getElementById('roleUser');
        const roleShelter = document.getElementById('roleShelter');
        const shelterFields = document.getElementById('shelterFields');

        function toggleShelterFields() {
            if (roleShelter.checked) {
                shelterFields.style.display = 'block';
                // Make shelter fields required
                document.getElementById('shelter_name').required = true;
                document.getElementById('shelter_address').required = true;
                document.getElementById('shelter_phone').required = true;
            } else {
                shelterFields.style.display = 'none';
                // Make shelter fields not required
                document.getElementById('shelter_name').required = false;
                document.getElementById('shelter_address').required = false;
                document.getElementById('shelter_phone').required = false;
            }
        }

        roleUser.addEventListener('change', toggleShelterFields);
        roleShelter.addEventListener('change', toggleShelterFields);

        // Check on page load
        toggleShelterFields();
    });
</script>
@endsection