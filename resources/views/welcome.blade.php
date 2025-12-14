@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<div class="bg-light py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Temukan Teman Berbulu Anda</h1>
                <p class="lead mb-4">Platform adopsi hewan terpercaya yang menghubungkan Anda dengan hewan yang membutuhkan rumah penuh kasih sayang.</p>
                <div class="d-flex gap-3">
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-user-plus"></i> Daftar Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    @else
                        <a href="{{ route('pets.index') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-search"></i> Cari Hewan
                        </a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1450778869180-41d0601e046e?w=800" alt="Happy Pets" class="img-fluid rounded shadow-lg">
            </div>
        </div>
    </div>
</div>

<!-- How It Works -->
<div class="container my-5 py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Cara Kerja Adopsi</h2>
        <p class="text-muted">Proses adopsi yang mudah dan transparan</p>
    </div>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 text-center p-4">
                <div class="text-primary mb-3">
                    <i class="fas fa-user-plus fa-4x"></i>
                </div>
                <h5 class="fw-bold">1. Daftar Akun</h5>
                <p class="text-muted">Buat akun sebagai User atau Shelter untuk memulai</p>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card h-100 text-center p-4">
                <div class="text-primary mb-3">
                    <i class="fas fa-search fa-4x"></i>
                </div>
                <h5 class="fw-bold">2. Temukan Hewan</h5>
                <p class="text-muted">Jelajahi hewan yang tersedia dan temukan yang cocok</p>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card h-100 text-center p-4">
                <div class="text-primary mb-3">
                    <i class="fas fa-heart fa-4x"></i>
                </div>
                <h5 class="fw-bold">3. Ajukan Adopsi</h5>
                <p class="text-muted">Isi formulir dan tunggu persetujuan dari shelter</p>
            </div>
        </div>
    </div>
</div>

<!-- Features -->
<div class="bg-light py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Mengapa Memilih Kami?</h2>
        </div>
        
        <div class="row g-4">
            <div class="col-md-3">
                <div class="text-center">
                    <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                    <h5>Terpercaya</h5>
                    <p class="text-muted">Shelter terverifikasi dengan proses yang transparan</p>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="text-center">
                    <i class="fas fa-check-circle fa-3x text-primary mb-3"></i>
                    <h5>Mudah</h5>
                    <p class="text-muted">Proses adopsi yang sederhana dan cepat</p>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="text-center">
                    <i class="fas fa-book-open fa-3x text-primary mb-3"></i>
                    <h5>Edukatif</h5>
                    <p class="text-muted">Artikel dan tips merawat hewan peliharaan</p>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="text-center">
                    <i class="fas fa-hands-helping fa-3x text-primary mb-3"></i>
                    <h5>Supportif</h5>
                    <p class="text-muted">Dukungan penuh dari shelter dan komunitas</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="container my-5 py-5">
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card bg-primary text-white h-100">
                <div class="card-body p-5">
                    <h3 class="fw-bold mb-3">Untuk Calon Adopter</h3>
                    <p class="mb-4">Siap memberikan rumah penuh kasih untuk hewan yang membutuhkan? Daftar sekarang dan temukan teman berbulu Anda!</p>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                            <i class="fas fa-user-plus"></i> Daftar Sebagai User
                        </a>
                    @else
                        <a href="{{ route('pets.index') }}" class="btn btn-light btn-lg">
                            <i class="fas fa-search"></i> Lihat Hewan Tersedia
                        </a>
                    @endguest
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 mb-4">
            <div class="card bg-secondary text-white h-100" style="background-color: #4ECDC4 !important;">
                <div class="card-body p-5">
                    <h3 class="fw-bold mb-3">Untuk Shelter</h3>
                    <p class="mb-4">Kelola shelter Anda dan temukan rumah terbaik untuk hewan-hewan yang Anda rawat dengan platform kami.</p>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                            <i class="fas fa-home"></i> Daftar Sebagai Shelter
                        </a>
                    @else
                        @if(Auth::user()->isShelter())
                            <a href="{{ route('pets.manage') }}" class="btn btn-light btn-lg">
                                <i class="fas fa-cog"></i> Kelola Hewan
                            </a>
                        @endif
                    @endguest
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Articles -->
<div class="container my-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Artikel Terbaru</h2>
        <p class="text-muted">Baca tips dan fakta menarik seputar hewan peliharaan</p>
    </div>
    
    <div class="text-center">
        <a href="{{ route('articles.index') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-book-reader"></i> Lihat Semua Artikel
        </a>
    </div>
</div>
@endsection