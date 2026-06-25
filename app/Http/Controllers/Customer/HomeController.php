<?php

namespace App\Http\Controllers\Customer;

use App\Models\Costume;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Costume::query(); //manggil data costume

        // Filter Pencarian (Search)
        $query->when($request->search, function($q) use ($request) {
            $q->where('name', 'like', "%{$request->search}%");
        });

        // Filter Lainnya
        $query->when($request->fandom, function($q) use ($request) {
            $q->where('fandom', $request->fandom);
        });

        $query->when($request->size, function($q) use ($request) {
            $q->where('size', $request->size);
        });

        $query->when($request->grade, function($q) use ($request) {
            $q->where('grade', $request->grade);
        });

        $costumes = $query->latest()->get(); //disorting ke berdasarkan cos terbaru

        // Kalau sudah login, buka folder customer
        if (Auth::check()) {
            return view('customer.home', compact('costumes'));
        }

        // Kalau belum login, buka folder guest
        return view('guest.home');
    }
}