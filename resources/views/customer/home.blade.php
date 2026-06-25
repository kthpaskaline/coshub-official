@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#121318] text-white font-sans">
    
    <!-- 1. JUMBOTRON SECTION -->
    <div class="relative bg-gradient-to-r from-[#111927] to-[#0f172a] py-12 px-6 text-center border-b border-gray-800 shadow-xl">
        <div class="max-w-3xl mx-auto flex flex-col items-center">
            
            <!-- Judul Utama: Menggunakan Teks Bersih Sesuai Request -->
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 tracking-wide text-center">
                Ayo Sewa di <span class="text-blue-500">Coshub Official</span>
            </h1>

            <!-- Notifikasi Pengguna Aktif Dinamis -->
            <p class="text-gray-300 text-base md:text-lg mb-4">
                Halo, <span class="text-blue-400 font-bold">{{ Auth::user()->name ?? 'User Test Mode' }}</span>! Selamat datang kembali.   
            </p>
            <p class="text-gray-500 text-xs md:text-sm max-w-xl">
                Silakan pilih booking pada kostum favoritmu yang tersedia di bawah ini.
            </p>
        </div>
    </div>

    <!-- 2. MAIN CONTENT: FILTER & CATALOG -->
    <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- SIDEBAR FILTER (Kiri) -->
        <aside class="bg-[#1a1c24] p-6 rounded-2xl border border-gray-800 h-fit space-y-6 shadow-md">
            <form action="{{ route('customer.home') }}" method="GET">
                
                <div class="pb-3 border-b border-gray-800 mb-6">
                    <h2 class="font-bold text-lg text-blue-400">Filter Berdasarkan</h2>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-400 uppercase mb-2">Fandom</label>
                    <select name="fandom" class="w-full bg-[#121318] border border-gray-700 rounded-lg p-2.5 text-sm text-white focus:border-blue-500 outline-none">
                        <option value="">Semua Fandom</option>
                        <option value="Genshin Impact" {{ request('fandom') == 'Genshin Impact' ? 'selected' : '' }}>Genshin Impact</option>
                        <option value="Honkai: Starrail" {{ request('fandom') == 'Honkai: Starrail' ? 'selected' : '' }}>Honkai: Star Rail</option>
                        <option value="Wuthering Waves" {{ request('fandom') == 'Wuthering Waves' ? 'selected' : '' }}>Wuthering Waves</option>

                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-400 uppercase mb-2">Ukuran</label>
                    <select name="size" class="w-full bg-[#121318] border border-gray-700 rounded-lg p-2.5 text-sm text-white focus:border-blue-500 outline-none">
                        <option value="">Semua Ukuran</option>
                        <option value="S" {{ request('size') == 'S' ? 'selected' : '' }}>S</option>
                        <option value="M" {{ request('size') == 'M' ? 'selected' : '' }}>M</option>
                        <option value="L" {{ request('size') == 'L' ? 'selected' : '' }}>L</option>
                        <option value="XL" {{ request('size') == 'XL' ? 'selected' : '' }}>XL</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-semibold text-gray-400 uppercase mb-2">Grade</label>
                    <select name="grade" class="w-full bg-[#121318] border border-gray-700 rounded-lg p-2.5 text-sm text-white focus:border-blue-500 outline-none">
                        <option value="">Semua Grade</option>
                        <option value="SSR" {{ request('grade') == 'SSR' ? 'selected' : '' }}>SSR</option>
                        <option value="SR" {{ request('grade') == 'SR' ? 'selected' : '' }}>SR</option>
                        <option value="R" {{ request('grade') == 'R' ? 'selected' : '' }}>R</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg transition">
                    Terapkan Filter
                </button>
            </form>
        </aside>
        <!-- KATALOG PRODUK (Kanan) -->
        <main class="lg:col-span-3 space-y-6">
            
            <!-- BAR HASIL PRODUK & TOMBOL RESET FILTER PINDAHAN -->
            <div class="flex flex-row justify-between items-center bg-[#1a1c24] p-4 rounded-xl border border-gray-800">
                <p class="text-sm text-gray-400">
                    <span class="text-white font-bold">{{ $costumes->count() }}</span> Costume Ditemukan
                </p>
                
                <a href="{{ route('customer.home') }}" class="bg-[#121318] hover:bg-red-950/40 border border-gray-700 hover:border-red-500/50 text-xs font-semibold text-gray-400 hover:text-red-400 px-4 py-2 rounded-lg transition duration-200">
                    🔄 Reset Filter
                </a>
            </div>

            <!-- GRID CARD ITEM COSTUME -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

                @foreach($costumes as $costume)
                <div class="bg-[#1a1c24] rounded-2xl border border-gray-800 overflow-hidden shadow-lg group hover:border-blue-500 transition duration-300">
                    
                    <div class="relative h-64 bg-gray-800 flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 bg-cover bg-center opacity-90 group-hover:scale-105 transition duration-300"
                            style="background-image: url('{{ isset($costume->images[0]) ? asset('storage/'.$costume->images[0]) : 'https://via.placeholder.com/300x400' }}');">
                        </div>

                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold shadow 
                            {{ $costume->grade == 'SSR' ? 'bg-yellow-500 text-black' : 
                            ($costume->grade == 'SR' ? 'bg-purple-500 text-white' : 
                            ($costume->grade == 'R' ? 'bg-blue-600 text-white' : 'bg-gray-500 text-white')) }}">
                            {{ strtoupper($costume->grade ?? 'R') }}
                        </span>

                    @php
                        // Bersihkan data: jadiin huruf kecil semua dan hapus spasi (trim)
                        $cleanStatus = strtolower(trim($costume->status ?? ''));
                    @endphp

                    @if($cleanStatus == 'ready')
                        <span class="absolute bottom-3 left-3 bg-green-500/20 text-green-400 border border-green-500/30 text-[10px] font-bold px-2 py-0.5 rounded uppercase">
                            READY
                        </span>
                    @elseif($cleanStatus == 'maintenance')
                        <span class="absolute bottom-3 left-3 bg-red-500/20 text-red-400 border border-red-500/30 text-[10px] font-bold px-2 py-0.5 rounded uppercase">
                            MAINTENANCE
                        </span>
                    @else
                        <span class="absolute bottom-3 left-3 bg-gray-500/20 text-gray-400 border border-gray-500/30 text-[10px] font-bold px-2 py-0.5 rounded uppercase">
                            {{ strtoupper($costume->status ?? 'UNAVAILABLE') }}
                        </span>
                    @endif
                    </div>

                    <div class="p-4 space-y-3">
                        <h3 class="text-lg font-extrabold text-white truncate mb-1">
                            {{ $costume->name ?? 'Nama Kostum' }}
                        </h3>

                        <div class="flex items-center gap-2 mb-3">
                            <span class="inline-block bg-blue-900/30 border border-blue-500/50 text-blue-300 text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">
                                {{ $costume->brand ?? 'NO BRAND' }}
                            </span>

                            <span class="bg-[#121318] border border-gray-700 px-2 py-0.5 rounded text-white text-[10px] font-bold">
                                {{ $costume->size ?? '-' }}
                            </span>
                        </div>

                        <div class="text-xs text-gray-400 truncate mb-4">
                            {{ $costume->character_name ?? '' }}
                        </div>

                        <div class="pt-2 border-t border-gray-800 flex justify-between items-center">
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase">
                                    Harga Rental
                                </p>

                                <p class="text-sm font-bold text-blue-400">
                                    Rp {{ number_format($costume->price, 0, ',', '.') }}
                                    <span class="text-xs font-normal text-gray-500">
                                        / 3 Hari
                                    </span>
                                </p>
                            </div>

                            <a href="{{ route('costume.show', ['id' => $costume->_id]) }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-2 rounded-lg text-center transition shadow-md shadow-blue-600/20">
                                Booking
                            </a>
                        </div>
                    </div>

                </div>
            @endforeach
            </div>
        </main>
    </div>
</div>
@endsection