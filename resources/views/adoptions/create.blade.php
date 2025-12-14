@extends('layouts.app')

@section('title', 'Ajukan Adopsi')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Pet Info -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            @if($pet->photo)
                                <img src="{{ asset('storage/' . $pet->photo) }}" alt="{{ $pet->name }}" 
                                     class="img-fluid rounded">
                            @else
                                <div class="bg-secondary rounded d-flex align-items-center justify-content-center" 
                                     style="height: 100px;">
                                    <i class="fas fa-paw fa-3x text-white"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-9">
                            <h4 class="mb-1">{{ $pet->name }}</h4>
                            <p class="text-muted mb-2">
                                {{ ucfirst($pet->type) }} • {{ ucfirst($pet->gender) }} • {{ $pet->age }} bulan
                            </p>
                            <p class="text-muted mb-0">
                                <i class="fas fa-home"></i> {{ $pet->shelter->shelter_name }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Adoption Form -->
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-heart"></i> Formulir Pengajuan Adopsi</h4>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Penting!</strong> Isi formulir ini dengan jujur dan lengkap. Shelter akan meninjau pengajuan Anda untuk memastikan kesejahteraan hewan.
                    </div>

                    <form action="{{ route('adoptions.store', $pet) }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="reason" class="form-label fw-bold">
                                Mengapa Anda ingin mengadopsi {{ $pet->name }}? <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('reason') is-invalid @enderror" 
                                      id="reason" name="reason" rows="4" required 
                                      placeholder="Ceritakan alasan dan motivasi Anda ingin mengadopsi hewan ini...">{{ old('reason') }}</textarea>
                            <small class="text-muted">Min. 50 karakter</small>
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="experience" class="form-label fw-bold">
                                Pengalaman Anda Merawat Hewan <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('experience') is-invalid @enderror" 
                                      id="experience" name="experience" rows="4" required 
                                      placeholder="Ceritakan pengalaman Anda dalam merawat hewan (jika ada). Jika belum pernah, jelaskan persiapan yang telah Anda lakukan...">{{ old('experience') }}</textarea>
                            @error('experience')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="home_condition" class="form-label fw-bold">
                                Kondisi Rumah dan Lingkungan <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('home_condition') is-invalid @enderror" 
                                      id="home_condition" name="home_condition" rows="4" required 
                                      placeholder="Jelaskan kondisi rumah Anda (ukuran, halaman, lingkungan sekitar) dan kesiapan untuk merawat hewan...">{{ old('home_condition') }}</textarea>
                            <small class="text-muted">Berikan detail seperti apakah ada halaman, ukuran ruangan, dll.</small>
                            @error('home_condition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> 
                            <strong>Perhatian:</strong> Dengan mengajukan adopsi, Anda berkomitmen untuk memberikan perawatan terbaik dan rumah yang penuh kasih untuk {{ $pet->name }}.
                        </div>

                        <hr class="my-4">

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane"></i> Kirim Pengajuan
                            </button>
                            <a href="{{ route('pets.show', $pet) }}" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection