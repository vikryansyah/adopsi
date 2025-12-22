<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // 1. Tambahkan ini
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    use HasFactory; // 2. Tambahkan ini di dalam class

    // Pastikan fillable sudah ada agar data bisa masuk
    protected $fillable = [
        'name', 
        'species', 
        'breed', 
        'age', 
        'description', 
        'image', 
        'status'
    ];
}