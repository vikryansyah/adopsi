@extends('layouts.app')

@section('title', 'Daftar Hewan')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-4">
        <h2 class="fw-bold"><i class="fas fa-paw"></i> Hewan Tersedia untuk Diadopsi</h2>
        <p class="text-muted">Temukan teman berbulu yang cocok untuk Anda</p>
    </div>

    @if($pets->isEmpty())
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-sad-tear fa-4x text-muted mb-3"></i>
                <h4>Belum Ada Hewan Tersedia</h4>
                <p class="text-muted">Silakan cek kembali nanti atau hubungi shelter terdekat</p>
            </div>
        </div>
    @else
        <!-- Pets Grid -->
        <div class="row g-4 mb-4">
            @foreach($pets as $pet)
            <div class="col-md-4">
                <div class="card pet-card h-100">
                    @if($pet->photo)
                        <img src="{{ asset('storage/' . $pet->photo) }}" class="card-img-top" alt="{{ $pet->name }}">
                    @else
                        <img src="https://via.placeholder.com/400x200?text={{ ucfirst($pet->type) }}" class="card-img-top" alt="{{ $pet->name }}">
                    @endif
                    
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">{{ $pet->name }}</h5>
                            <span class="badge bg-info">{{ ucfirst($pet->type) }}</span>
                        </div>
                        
                        <p class="card-text text-muted mb-2">
                            <small><i class="fas fa-map-marker-alt"></i> {{ $pet->shelter->shelter_name }}</small>
                        </p>
                        
                        <div class="mb-3">
                            <span class="badge bg-secondary me-1">
                                <i class="fas fa-venus-mars"></i> {{ ucfirst($pet->gender) }}
                            </span>
                            <span class="badge bg-secondary me-1">
                                <i class="fas fa-birthday-cake"></i> {{ $pet->age }} bulan
                            </span>
                            @if($pet->is_vaccinated)
                                <span class="badge bg-success me-1">
                                    <i class="fas fa-syringe"></i> Vaksin
                                </span>
                            @endif
                        </div>
                        
                        <p class="card-text small">
                            {{ Str::limit($pet->description, 100) }}
                        </p>
                        
                        <a href="{{ route('pets.show', $pet) }}" class="btn btn-primary w-100">
                            <i class="fas fa-info-circle"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $pets->links() }}
        </div>
    @endif
</div>
@endsection