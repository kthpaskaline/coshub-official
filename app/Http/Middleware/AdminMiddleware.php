<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Cek apakah rolenya admin
        if (auth()->user()->role === 'admin') {
            return $next($request); // Lanjut, jangan pindah ke mana-mana!
        }

        // Jika bukan admin, baru lempar ke home
        return redirect('/home')->with('error', 'Akses ditolak!');
    }
}