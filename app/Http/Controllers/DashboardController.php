<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard berdasarkan role user.
     */
    public function index()
    {
        $user = auth()->user();

        // Memilih view berdasarkan folder yang kamu miliki
        if ($user->role === 'shelter') {
            return view('dashboard.shelter'); // resources/views/dashboard/shelter.blade.php
        }

        return view('dashboard.user'); // resources/views/dashboard/user.blade.php
    }
}