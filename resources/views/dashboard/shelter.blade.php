@extends('layouts.app')

@section('title', 'Dashboard Shelter')

@section('content')
<div class="container">
    <!-- Welcome Header -->
    <div class="mb-4">
        <h2 class="fw-bold"><i class="fas fa-tachometer-alt"></i> Dashboard Shelter</h2>
        <p class="text-muted">Selamat datang, {{ Auth::user()->shelter->shelter_name }}</p>
    </div>

    <!-- Statistics -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-2">Total Hewan</h6>
                            <h2 class="mb-0">{{ $totalPets }}</h2>
                        </div>
                        <i class="fas fa-paw fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-2">Tersedia</h6>
                            <h2 class="mb-0">{{ $availablePets }}</h2>
                        </div>
                        <i class="fas fa-check-circle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-2">Pending Adopsi</h6>
                            <h2 class="mb-0">{{ $pendingAdoptions }}</h2>
                        </div>
                        <i class="fas fa-clock fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-2">Berhasil Diadopsi</h6>
                            <h2 class="mb-0">{{ $approvedAdoptions }}</h2>
                        </div>
                        <i class="fas fa-heart fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-bolt"></i> Aksi Cepat</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="{{ route('pets.create') }}" class="btn btn-primary w-100 p-3">
                        <i class="fas fa-plus-circle fa-2x mb-2 d-block"></i>
                        <strong>Tambah Hewan Baru</strong>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('pets.manage') }}" class="btn btn-outline-primary w-100 p-3">
                        <i class="fas fa-list fa-2x mb-2 d-block"></i>
                        <strong>Kelola Hewan</strong>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('adoptions.index') }}" class="btn btn-outline-warning w-100 p-3">
                        <i class="fas fa-clipboard-list fa-2x mb-2 d-block"></i>
                        <strong>Review Adopsi</strong>
                        @if($pendingAdoptions > 0)
                            <span class="badge bg-danger ms-2">{{ $pendingAdoptions }}</span>
                        @endif
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('articles.create') }}" class="btn btn-outline-info w-100 p-3">
                        <i class="fas fa-newspaper fa-2x mb-2 d-block"></i>
                        <strong>Buat Artikel</strong>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tips -->
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-lightbulb"></i> Tips untuk Shelter</h5>
        </div>
        <div class="card-body">
            <ul class="mb-0">
                <li class="mb-2">Pastikan foto hewan jelas dan menarik untuk meningkatkan peluang adopsi</li>
                <li class="mb-2">Update status kesehatan hewan secara berkala</li>
                <li class="mb-2">Berikan deskripsi lengkap tentang kepribadian dan kebutuhan hewan</li>
                <li class="mb-2">Review pengajuan adopsi dengan cermat untuk memastikan kesejahteraan hewan</li>
                <li>Buat artikel edukatif untuk membantu calon adopter memahami tanggung jawab merawat hewan</li>
            </ul>
        </div>
    </div>
</div>
@endsection