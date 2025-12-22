<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // PERBAIKAN: Import ini yang wajib ada
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\LoginController;

// Rute Login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 1. Public Routes (Bisa diakses siapa saja tanpa login)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Articles - Bisa dibaca tanpa login
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

// 2. Authentication Routes
Auth::routes(['register' => false]); // Menonaktifkan registrasi bawaan Laravel agar pakai RegisterController custom

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// 3. Protected Routes (Hanya untuk user yang sudah LOGIN)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Manajemen Hewan (Pets)
    Route::get('/pets', [PetController::class, 'index'])->name('pets.index');
    Route::get('/pets/{pet}', [PetController::class, 'show'])->name('pets.show');
    
    // Akses Khusus Shelter - Manajemen Hewan
    Route::middleware(['can:manage,App\Models\Pet'])->group(function () {
        Route::get('/pets-manage', [PetController::class, 'manage'])->name('pets.manage');
        Route::get('/pets-create', [PetController::class, 'create'])->name('pets.create');
        Route::post('/pets-create', [PetController::class, 'store'])->name('pets.store');
        Route::get('/pets/{pet}/edit', [PetController::class, 'edit'])->name('pets.edit');
        Route::put('/pets/{pet}', [PetController::class, 'update'])->name('pets.update');
        Route::delete('/pets/{pet}', [PetController::class, 'destroy'])->name('pets.destroy');
    });
    
    // Fitur Adopsi (User Biasa)
    Route::get('/pets/{pet}/adopt', [AdoptionController::class, 'create'])->name('adoptions.create');
    Route::post('/pets/{pet}/adopt', [AdoptionController::class, 'store'])->name('adoptions.store');
    
    // Fitur Adopsi (Manajemen Shelter)
    Route::get('/adoptions', [AdoptionController::class, 'index'])->name('adoptions.index');
    Route::get('/adoptions/{adoption}', [AdoptionController::class, 'show'])->name('adoptions.show');
    Route::post('/adoptions/{adoption}/approve', [AdoptionController::class, 'approve'])->name('adoptions.approve');
    Route::post('/adoptions/{adoption}/reject', [AdoptionController::class, 'reject'])->name('adoptions.reject');
    
    // Manajemen Artikel (Shelter)
    Route::get('/articles-manage', [ArticleController::class, 'manage'])->name('articles.manage');
    Route::get('/articles-create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles-create', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
});