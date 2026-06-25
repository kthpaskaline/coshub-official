<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller; // WAJIB ADA agar tidak Error 500
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            return ($user->role === 'admin') ? redirect('/admin/dashboard') : redirect('/home');
        }
        return back()->withErrors(['email' => 'Email atau Password salah.']);
    }

    // Buka App\Http\Controllers\Auth\AuthController.php
    public function logout(Request $request) 
    {
        \Illuminate\Support\Facades\Auth::logout(); // Log out user
        $request->session()->invalidate(); // Hapus sesi
        $request->session()->regenerateToken(); // Buat token baru

        // INI YANG KAMU MAU: Redirect ke Home Guest
        return redirect('/'); 
    }

    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer',
        ]);

        Auth::login($user);
        return redirect('/home');
    }
}