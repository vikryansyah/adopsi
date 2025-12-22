<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents; // Tidak perlu dipakai dulu
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Wajib ada untuk insert manual

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat User (Penting agar tabel articles punya pemilik/author)
        // Kita simpan user ke variabel agar bisa ambil ID-nya
        $user = User::factory()->create([
            'name' => 'Admin Adopsi',
            'email' => 'admin@adopsi.com',
            'password' => bcrypt('password'), // passwordnya: password
        ]);

        // 2. Isi Data Hewan (Pets) - Saya buat 3 contoh
        DB::table('pets')->insert([
            [
                'name' => 'Mochi',
                'species' => 'Kucing',
                'breed' => 'Persia',
                'age' => 2,
                'description' => 'Kucing manja, bulu tebal, sudah vaksin.',
                'image' => 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=500',
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bruno',
                'species' => 'Anjing',
                'breed' => 'Golden Retriever',
                'age' => 4,
                'description' => 'Sangat ramah anak kecil dan penurut.',
                'image' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?w=500',
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Oyen',
                'species' => 'Kucing',
                'breed' => 'Domestik',
                'age' => 1,
                'description' => 'Kucing oren barbar tapi lucu.',
                'image' => 'https://images.unsplash.com/photo-1574158622682-e40e69881006?w=500',
                'status' => 'adopted',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 3. Isi Data Artikel (Articles) - Sesuai screenshot kamu
        DB::table('articles')->insert([
            [
                'user_id' => $user->id, // Pakai ID user yang baru dibuat di atas
                'title' => 'Tips Merawat Kucing Baru',
                'content' => 'Pastikan menyediakan litter box dan makanan yang sesuai umur...',
                'image' => 'https://images.unsplash.com/photo-1513245543132-31f507417b26?w=800',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $user->id,
                'title' => 'Manfaat Mengadopsi Hewan',
                'content' => 'Mengadopsi hewan bisa mengurangi stres dan memberikan teman hidup...',
                'image' => 'https://images.unsplash.com/photo-1450778869180-41d0601e046e?w=800',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}