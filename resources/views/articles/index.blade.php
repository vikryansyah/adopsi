@extends('layouts.app')

@section('title', 'Artikel')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-4">
        <h2 class="fw-bold"><i class="fas fa-newspaper"></i> Artikel Hewan</h2>
        <p class="text-muted">Tips, fakta menarik, dan panduan merawat hewan peliharaan</p>
    </div>

    @auth
        @if(Auth::user()->isShelter())
            <div class="mb-4">
                <a href="{{ route('articles.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tulis Artikel Baru
                </a>
                <a href="{{ route('articles.manage') }}" class="btn btn-outline-primary">
                    <i class="fas fa-list"></i> Kelola Artikel Saya
                </a>
            </div>
        @endif
    @endauth

    @if($articles->isEmpty())
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                <h4>Belum Ada Artikel</h4>
                <p class="text-muted">Artikel akan muncul di sini</p>
            </div>
        </div>
    @else
        <!-- Articles Grid -->
        <div class="row g-4 mb-4">
            @foreach($articles as $article)
            <div class="col-md-4">
                <div class="card h-100">
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" 
                             class="card-img-top" alt="{{ $article->title }}" 
                             style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-secondary d-flex align-items-center justify-content-center" 
                             style="height: 200px;">
                            <i class="fas fa-image fa-3x text-white"></i>
                        </div>
                    @endif
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $article->title }}</h5>
                        
                        <p class="card-text text-muted small flex-grow-1">
                            {{ Str::limit(strip_tags($article->content), 120) }}
                        </p>
                        
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-user"></i> {{ $article->user->name }}
                                </small>
                                <small class="text-muted">
                                    <i class="fas fa-calendar"></i> {{ $article->created_at->format('d M Y') }}
                                </small>
                            </div>
                            
                            <a href="{{ route('articles.show', $article) }}" class="btn btn-primary btn-sm w-100">
                                <i class="fas fa-book-open"></i> Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection