<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser; // 1. Tambahkan ini
use Filament\Panel; // 2. Tambahkan ini
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser // 3. Tambahkan implements
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * 4. Method untuk Izin Akses Filament
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // Untuk saat ini kita izinkan semua user (admin, user, shelter) masuk ke panel admin.
        // Jika nanti ingin dibatasi hanya role tertentu, ubah jadi: return $this->role === 'admin';
        return true; 
    }

    // --- Relasi yang sudah ada tetap dipertahankan ---

    public function shelter()
    {
        return $this->hasOne(Shelter::class);
    }

    public function adoptions()
    {
        return $this->hasMany(Adoption::class);
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function isShelter()
    {
        return $this->role === 'shelter';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }
}