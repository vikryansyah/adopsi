<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Shelter; // Pastikan import model Shelter
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function showRegistrationForm() {
        return view('auth.register');
    }

    public function register(Request $request) {
        // 1. Validasi Gabungan (User + Shelter)
        $rules = [
            'role' => 'required|in:user,shelter',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:15',
            'address' => 'nullable|string',
        ];

        // Jika daftar sebagai shelter, tambahkan validasi ekstra
        if ($request->role === 'shelter') {
            $rules['shelter_name'] = 'required|string|max:255';
            $rules['shelter_address'] = 'required|string';
            $rules['shelter_phone'] = 'required|string|max:15';
        }

        $request->validate($rules);

        // 2. Transaksi Database (Simpan ke 2 tabel sekaligus)
        return DB::transaction(function () use ($request) {
            // Simpan ke tabel Users
            $user = User::create([
                'role' => $request->role,
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
                'address' => $request->address,
            ]);

            // Jika role shelter, simpan ke tabel Shelters
            if ($request->role === 'shelter') {
                Shelter::create([
                    'user_id' => $user->id,
                    'name' => $request->shelter_name,
                    'address' => $request->shelter_address,
                    'phone' => $request->shelter_phone,
                ]);
            }

            // Di bagian akhir fungsi register
            Auth::login($user);

            // PERUBAHAN DISINI: Arahkan ke halaman utama setelah daftar
            return redirect()->route('home');
        });
    }
}