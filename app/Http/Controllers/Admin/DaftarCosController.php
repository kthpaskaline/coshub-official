<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Costume; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DaftarCosController extends Controller
{
    // READ: Menampilkan daftar kostum
    public function index() {
        $costumes = Costume::all();
        return view('costumes.index', compact('costumes'));
    }

    // CREATE: Menyimpan data baru
    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $costume = Costume::create($request->all());

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('costumes', 'public');
                // Simpan ke tabel 'kelengkapans' atau simpan path di kolom JSON
                $costume->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('costumes.index')->with('success', 'Berhasil!');
    }

    // UPDATE: Memperbarui data
    public function update(Request $request, $id) {
        $costume = Costume::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($costume->image) Storage::delete('public/' . $costume->image);
            $data['image'] = $request->file('image')->store('costumes', 'public');
        }

        $costume->update($data);
        return redirect()->route('admin.costumes.index')->with('success', 'Kostum berhasil diupdate!');
    }

    // DELETE: Menghapus data
    public function destroy($id) {
        $costume = Costume::findOrFail($id);
        if ($costume->image) Storage::delete('public/' . $costume->image);
        $costume->delete();

        return redirect()->route('admin.costumes.index')->with('success', 'Kostum dihapus!');
    }

    public function show($id)
    {
        // Mengambil kostum dan relasi ke history rental
        $costume = Costume::with(['rentals.user'])->findOrFail($id);
        
        return view('admin.costumes.show', compact('costume'));
    }
}