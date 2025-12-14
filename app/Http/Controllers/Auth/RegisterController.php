<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Shelter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:user,shelter',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'shelter_name' => 'required_if:role,shelter|string|max:255',
            'shelter_address' => 'required_if:role,shelter|string',
            'shelter_phone' => 'required_if:role,shelter|string|max:20',
            'legal_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
        ]);

        if ($validated['role'] === 'shelter') {
            $legalDocPath = null;
            if ($request->hasFile('legal_document')) {
                $legalDocPath = $request->file('legal_document')->store('legal_documents', 'public');
            }

            Shelter::create([
                'user_id' => $user->id,
                'shelter_name' => $validated['shelter_name'],
                'shelter_address' => $validated['shelter_address'],
                'shelter_phone' => $validated['shelter_phone'],
                'legal_document' => $legalDocPath,
            ]);
        }

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil!');
    }
}