<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shelter extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara massal.
     * Harus sinkron dengan input di RegisterController.
     */
    protected $fillable = [
        'user_id',
        'name',
        'address',
        'phone',
    ];

    /**
     * Relasi: Satu shelter dimiliki oleh satu User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}