@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6 text-white">
    <h1 class="text-sm text-gray-400 mb-6">Home > Costume > Tambah Costume</h1>
    
    <form action="{{ route('costumes.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        @csrf
        
        <div class="space-y-6">
            <div class="space-y-4">
                <h2 class="text-lg font-semibold">Informasi Umum</h2>
                <div class="grid grid-cols-2 gap-4">
                    <input type="text" name="name" placeholder="Nama Costume *" class="w-full bg-[#182335] p-3 rounded border border-gray-700">
                    <input type="text" name="brand" placeholder="Brand *" class="w-full bg-[#182335] p-3 rounded border border-gray-700">
                    <input type="text" name="fandom" placeholder="Fandom *" class="w-full bg-[#182335] p-3 rounded border border-gray-700">
                    <input type="text" name="character" placeholder="Character *" class="w-full bg-[#182335] p-3 rounded border border-gray-700">
                    <input type="number" name="price" placeholder="Rp 0" class="bg-[#182335] p-3 rounded border border-gray-700">
                    <input type="number" name="duration" placeholder="3" class="bg-[#182335] p-3 rounded border border-gray-700">
                </div>
                <textarea name="description" placeholder="Deskripsi" class="w-full bg-[#182335] p-3 rounded border border-gray-700 h-24"></textarea>
            </div>

            <div class="space-y-4">
                <p>Gender *</p>
                <div class="flex gap-4">
                    <label><input type="radio" name="gender" value="laki-laki"> Laki-laki</label>
                    <label><input type="radio" name="gender" value="perempuan"> Perempuan</label>
                    <label><input type="radio" name="gender" value="unisex"> Unisex</label>
                </div>
                
                <p>Ukuran *</p>
                <div class="flex flex-wrap gap-4">
                    @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $size)
                        <label><input type="radio" name="size" value="{{ $size }}"> {{ $size }}</label>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <p class="text-xs text-gray-400">Lingkar Pinggang</p>
                        <div class="flex items-center gap-2">
                            <input type="number" placeholder="0" class="w-20 bg-[#182335] p-2 rounded border border-gray-700"> CM -
                            <input type="number" placeholder="0" class="w-20 bg-[#182335] p-2 rounded border border-gray-700"> CM
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Lingkar Dada</p>
                        <div class="flex items-center gap-2">
                            <input type="number" placeholder="0" class="w-20 bg-[#182335] p-2 rounded border border-gray-700"> CM -
                            <input type="number" placeholder="0" class="w-20 bg-[#182335] p-2 rounded border border-gray-700"> CM
                        </div>
                    </div>
                </div>
                
                <div>
                    <p>Status Costume *</p>
                    <label class="mr-4"><input type="radio" name="status" value="ready" checked> Ready</label>
                    <label><input type="radio" name="status" value="coming_soon"> Coming Soon</label>
                </div>
            </div>

            <div class="border-t border-gray-700 pt-6">
                <h2 class="text-lg font-semibold mb-2">Ekspedisi</h2>
                <p class="text-xs text-gray-400 mb-2">Metode Pengiriman</p>
                <div class="flex gap-4 mb-4">
                    <label><input type="checkbox" name="method[]" value="courier"> Courier *</label>
                    <label><input type="checkbox" name="method[]" value="cod"> COD</label>
                </div>
                <div class="mt-6">
                    <h2 class="text-sm font-semibold text-gray-300 mb-4">Dimensi</h2>
                    <div class="grid grid-cols-4 gap-4">
                        <div class="relative">
                            <label class="absolute -top-2.5 left-2 bg-[#111927] px-1 text-[10px] text-gray-400">Panjang *</label>
                            <input type="number" name="length" value="0" class="w-full bg-transparent border border-gray-600 rounded p-3 text-white focus:outline-none focus:border-blue-500">
                            <span class="absolute right-3 top-3 text-gray-500 text-sm">CM</span>
                        </div>

                        <div class="relative">
                            <label class="absolute -top-2.5 left-2 bg-[#111927] px-1 text-[10px] text-gray-400">Lebar *</label>
                            <input type="number" name="width" value="0" class="w-full bg-transparent border border-gray-600 rounded p-3 text-white focus:outline-none focus:border-blue-500">
                            <span class="absolute right-3 top-3 text-gray-500 text-sm">CM</span>
                        </div>

                        <div class="relative">
                            <label class="absolute -top-2.5 left-2 bg-[#111927] px-1 text-[10px] text-gray-400">Tinggi *</label>
                            <input type="number" name="height" value="0" class="w-full bg-transparent border border-gray-600 rounded p-3 text-white focus:outline-none focus:border-blue-500">
                            <span class="absolute right-3 top-3 text-gray-500 text-sm">CM</span>
                        </div>

                        <div class="relative">
                            <label class="absolute -top-2.5 left-2 bg-[#111927] px-1 text-[10px] text-gray-400">Berat *</label>
                            <input type="number" name="weight" value="0" class="w-full bg-transparent border border-gray-600 rounded p-3 text-white focus:outline-none focus:border-blue-500">
                            <span class="absolute right-3 top-3 text-gray-500 text-sm">KG</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div>
                <h2 class="text-lg font-semibold mb-2">Add Ons</h2>
                <div class="grid grid-cols-2 gap-4 mb-2">
                    <input type="text" placeholder="Nama Item *" class="bg-[#182335] p-3 rounded border border-gray-700">
                    <input type="number" placeholder="Harga *" class="bg-[#182335] p-3 rounded border border-gray-700">
                </div>
                <textarea placeholder="Deskripsi" class="w-full bg-[#182335] p-3 rounded border border-gray-700 h-24 mb-2"></textarea>
                <button type="button" class="w-full bg-blue-600 py-2 rounded text-sm font-semibold">+ TAMBAH ADD-ON</button>
            </div>

            <div class="border-t border-gray-700 pt-6">
                <h2 class="text-lg font-semibold mb-4">Kelengkapan Costume</h2>
                <div class="border-2 border-dashed border-gray-700 p-8 rounded flex justify-center items-center h-32">
                    <label class="cursor-pointer text-gray-500 flex flex-col items-center">
                        <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <input type="file" name="images[]" class="hidden">
                    </label>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 text-right">
            <button type="submit" class="bg-blue-600 px-10 py-2 rounded font-bold hover:bg-blue-700">SIMPAN</button>
        </div>
    </form>
</div>
@endsection