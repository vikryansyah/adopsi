<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel shelters.
     */
    public function up(): void
    {
        Schema::create('shelters', function (Blueprint $table) {
            $table->id();
            // Menghubungkan shelter ke akun user (pemiliknya)
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->string('name'); // Nama Shelter
            $table->text('address'); // Alamat Shelter
            $table->string('phone'); // Nomor Telepon Shelter
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi (menghapus tabel).
     */
    public function down(): void
    {
        Schema::dropIfExists('shelters');
    }
};