<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\Request;
use App\Models\Costume;


class RentalController extends Controller
{
    public function index()
    {
        // Mengambil semua rental dengan relasi user dan costume
        $rentals = Rental::with(['user', 'costume'])->latest()->get();
        return view('admin.rentals.index', compact('rentals'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,paid,shipped,returned,cancelled']);
        
        $rental = Rental::findOrFail($id);
        $rental->update(['status' => $request->status]);

        return back()->with('success', 'Status transaksi berhasil diperbarui!');
    }
}