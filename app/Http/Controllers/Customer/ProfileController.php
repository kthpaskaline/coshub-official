<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index() 
    { 
        return view('customer.profile'); 
    }

    public function update(Request $request) 
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|max:2048'
        ]);

        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->address = $request->address;

        if ($request->hasFile('avatar')) {
            // Hapus avatar lama jika ada
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diupdate!');
    }

    public function updatePassword(Request $request) 
    {
        // 1. Validasi input
        $request->validate([
            'password' => 'required|min:8|confirmed', // 'confirmed' artinya input harus sama dengan konfirmasi
        ]);

        // 2. Update password user yang sedang login
        $user = auth()->user();
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password berhasil diubah!');
    }

     

    public function history()
    {
        $user = auth()->user();
        $activeRentals = $user->transactions()->whereNotIn('status', ['returned', 'cancelled'])->get();
        $pastRentals = $user->transactions()->whereIn('status', ['returned', 'cancelled'])->get();

        return view('customer.history', compact('activeRentals', 'pastRentals'));
    }
}