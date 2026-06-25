<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Costume;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class CostumeController extends Controller
{
    // Fungsi Index dengan Filter Dinamis
    public function index(Request $request)
    {
        $query = Costume::query();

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

        // Ambil data
        $costumes = $query->latest()->get();

        // Kirim ke view yang sesuai
        // Pastikan view-nya benar, apakah 'customer.home' atau 'costumes.index'?
        return view('customer.home', compact('costumes'));
    }

    public function create()
    {
        return view('costumes.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi Data
        $request->validate([
            'character_name' => 'required',
            'price' => 'required|numeric',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        // 2. Ambil semua input
        $data = $request->except(['images']);

        // 3. Proses Upload Banyak Gambar
        if ($request->hasFile('images')) {
            $imagePaths = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('costumes', 'public');
                $imagePaths[] = $path;
            }
            $data['images'] = $imagePaths;
        }

        // 4. Simpan ke MongoDB
        Costume::create($data);

        return redirect()->route('costumes.index')->with('success', 'Costume berhasil ditambahkan!');
    }

    public function show($id)
    {
        $costume = Costume::findOrFail($id);
        return view('costumes.show', compact('costume'));
    }

    
}