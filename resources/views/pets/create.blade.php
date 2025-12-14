@extends('layouts.app')

@section('title', 'Tambah Hewan Baru')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-plus-circle"></i> Tambah Hewan Baru</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('pets.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Hewan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label">Jenis Hewan <span class="text-danger">*</span></label>
                                <select class="form-select @error('type') is-invalid @enderror" 
                                        id="type" name="type" required>
                                    <option value="">Pilih Jenis</option>
                                    <option value="kucing" {{ old('type') === 'kucing' ? 'selected' : '' }}>Kucing</option>
                                    <option value="anjing" {{ old('type') === 'anjing' ? 'selected' : '' }}>Anjing</option>
                                    <option value="kelinci" {{ old('type') === 'kelinci' ? 'selected' : '' }}>Kelinci</option>
                                    <option value="burung" {{ old('type') === 'burung' ? 'selected' : '' }}>Burung</option>
                                    <option value="lainnya" {{ old('type') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="gender" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select @error('gender') is-invalid @enderror" 
                                        id="gender" name="gender" required>
                                    <option value="">Pilih Gender</option>
                                    <option value="jantan" {{ old('gender') === 'jantan' ? 'selected' : '' }}>Jantan</option>
                                    <option value="betina" {{ old('gender') === 'betina' ? 'selected' : '' }}>Betina</option>
                                </select>
                                @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="age" class="form-label">Usia (dalam bulan) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('age') is-invalid @enderror" 
                                       id="age" name="age" value="{{ old('age') }}" min="0" required>
                                @error('age')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="breed" class="form-label">Ras (Opsional)</label>
                            <input type="text" class="form-control @error('breed') is-invalid @enderror" 
                                   id="breed" name="breed" value="{{ old('breed') }}">
                            @error('breed')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="health_condition" class="form-label">Kondisi Kesehatan <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('health_condition') is-invalid @enderror" 
                                      id="health_condition" name="health_condition" rows="2" required>{{ old('health_condition') }}</textarea>
                            @error('health_condition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status Kesehatan</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_vaccinated" 
                                       name="is_vaccinated" value="1" {{ old('is_vaccinated') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_vaccinated">
                                    Sudah Divaksin
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_sterilized" 
                                       name="is_sterilized" value="1" {{ old('is_sterilized') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_sterilized">
                                    Sudah Disterilkan
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                            <small class="text-muted">Ceritakan tentang kepribadian, kebiasaan, dan hal menarik tentang hewan ini</small>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="photo" class="form-label">Foto Hewan</label>
                            <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                                   id="photo" name="photo" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG. Max: 2MB</small>
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <a href="{{ route('pets.manage') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection