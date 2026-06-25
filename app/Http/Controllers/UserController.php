<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // 1. Menampilkan profil user
    public function profile()
    {
        $user = Auth::user(); // Ambil data user yang lagi login
        return view('profile', compact('user'));
    }

    // 2. Mengupdate data profil
    public function update(Request $request)
    {
        $user = Auth::user();
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        return back()->with('success', 'Profil berhasil diupdate!');
    }
}

