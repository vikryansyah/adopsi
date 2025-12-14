@extends('layouts.app')

@section('title', 'Detail Pengajuan Adopsi')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Status Banner -->
            <div class="alert 
                @if($adoption->status === 'pending') alert-warning 
                @elseif($adoption->status === 'approved') alert-success 
                @else alert-danger 
                @endif mb-4">
                <div class="d-flex align-items-center">
                    <i class="fas 
                        @if($adoption->status === 'pending') fa-clock 
                        @elseif($adoption->status === 'approved') fa-check-circle 
                        @else fa-times-circle 
                        @endif fa-2x me-3"></i>
                    <div>
                        <h5 class="mb-0">
                            Status: 
                            @if($adoption->status === 'pending')
                                Menunggu Review
                            @elseif($adoption->status === 'approved')
                                Pengajuan Disetujui
                            @else
                                Pengajuan Ditolak
                            @endif
                        </h5>
                        @if($adoption->status === 'rejected' && $adoption->rejection_reason)
                            <p class="mb-0 mt-2"><strong>Alasan:</strong> {{ $adoption->rejection_reason }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Pet Info -->
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="fas fa-paw"></i> Informasi Hewan</h5>
                        </div>
                        <div class="card-body">
                            @if($adoption->pet->photo)
                                <img src="{{ asset('storage/' . $adoption->pet->photo) }}" 
                                     alt="{{ $adoption->pet->name }}" class="img-fluid rounded mb-3">
                            @endif
                            
                            <h4 class="mb-3">{{ $adoption->pet->name }}</h4>
                            
                            <table class="table table-sm">
                                <tr>
                                    <td width="40%"><strong>Jenis</strong></td>
                                    <td>{{ ucfirst($adoption->pet->type) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Gender</strong></td>
                                    <td>{{ ucfirst($adoption->pet->gender) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Usia</strong></td>
                                    <td>{{ $adoption->pet->age }} bulan</td>
                                </tr>
                                @if($adoption->pet->breed)
                                <tr>
                                    <td><strong>Ras</strong></td>
                                    <td>{{ $adoption->pet->breed }}</td>
                                </tr>
                                @endif
                            </table>

                            <div class="mt-3">
                                <h6 class="fw-bold">Shelter:</h6>
                                <p class="mb-1">{{ $adoption->pet->shelter->shelter_name }}</p>
                                <p class="text-muted small mb-0">
                                    <i class="fas fa-phone"></i> {{ $adoption->pet->shelter->shelter_phone }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Adopter Info -->
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="fas fa-user"></i> Informasi Pengadopsi</h5>
                        </div>
                        <div class="card-body">
                            <h5>{{ $adoption->user->name }}</h5>
                            
                            <div class="mb-3">
                                <p class="mb-1">
                                    <i class="fas fa-envelope"></i> {{ $adoption->user->email }}
                                </p>
                                <p class="mb-1">
                                    <i class="fas fa-phone"></i> {{ $adoption->user->phone }}
                                </p>
                                @if($adoption->user->address)
                                <p class="mb-0">
                                    <i class="fas fa-map-marker-alt"></i> {{ $adoption->user->address }}
                                </p>
                                @endif
                            </div>

                            <hr>

                            <div class="mb-3">
                                <h6 class="fw-bold">Tanggal Pengajuan:</h6>
                                <p class="mb-0">{{ $adoption->created_at->format('d F Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Adoption Details -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-file-alt"></i> Detail Pengajuan</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="fw-bold">Alasan Mengadopsi:</h6>
                        <p class="text-muted">{{ $adoption->reason }}</p>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold">Pengalaman Merawat Hewan:</h6>
                        <p class="text-muted">{{ $adoption->experience }}</p>
                    </div>

                    <div class="mb-0">
                        <h6 class="fw-bold">Kondisi Rumah dan Lingkungan:</h6>
                        <p class="text-muted mb-0">{{ $adoption->home_condition }}</p>
                    </div>
                </div>
            </div>

            <!-- Actions for Shelter -->
            @if(Auth::user()->isShelter() && $adoption->status === 'pending')
                <div class="card shadow-sm mt-4">
                    <div class="card-body">
                        <h5 class="mb-3">Aksi</h5>
                        <div class="d-flex gap-2">
                            <form action="{{ route('adoptions.approve', $adoption) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success btn-lg" 
                                        onclick="return confirm('Apakah Anda yakin ingin menyetujui pengajuan ini?')">
                                    <i class="fas fa-check-circle"></i> Setujui Pengajuan
                                </button>
                            </form>

                            <button type="button" class="btn btn-danger btn-lg" 
                                    data-bs-toggle="modal" data-bs-target="#rejectModal">
                                <i class="fas fa-times-circle"></i> Tolak Pengajuan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Reject Modal -->
                <div class="modal fade" id="rejectModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title">Tolak Pengajuan Adopsi</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="{{ route('adoptions.reject', $adoption) }}" method="POST">
                                @csrf
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="rejection_reason" 
                                                  rows="4" required 
                                                  placeholder="Jelaskan alasan penolakan dengan sopan dan konstruktif..."></textarea>
                                        <small class="text-muted">Penjelasan yang baik membantu calon pengadopsi memahami dan memperbaiki untuk pengajuan di masa depan.</small>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-danger">Tolak Pengajuan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Back Button -->
            <div class="mt-4">
                @if(Auth::user()->isShelter())
                    <a href="{{ route('adoptions.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pengajuan
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection