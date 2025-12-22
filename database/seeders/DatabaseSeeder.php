<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pet; // Pastikan model Pet diimport
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat atau Temukan Admin
        $user = User::firstOrCreate(
            ['email' => 'admin@adopsi.com'],
            [
                'name' => 'Admin Adopsi',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Isi Data Hewan (Manual) - Mochi, Bruno, Oyen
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

        // 3. Tambahan: Buat 10 Hewan Acak Menggunakan Factory
        // Ini akan membuat database terlihat lebih berisi
        Pet::factory(10)->create();

        // 4. Isi Data Artikel (Manual)
        DB::table('articles')->insert([
            [
                'user_id' => $user->id, 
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