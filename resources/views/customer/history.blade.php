@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#121318] text-white py-6 px-4 md:px-8">
    <div class="max-w-5xl mx-auto flex flex-col lg:flex-row gap-6">
        
        <div class="w-full lg:w-1/4 bg-[#1a1c24] p-6 rounded-2xl h-fit border border-gray-800">
            <div class="flex flex-col items-center mb-6">
                <img src="{{ auth()->user()->avatar ? asset('storage/'.auth()->user()->avatar) : asset('images/default.png') }}" class="w-20 h-20 rounded-full mb-4 border-2 border-blue-600 object-cover">
                <h2 class="font-bold text-lg">{{ auth()->user()->name }}</h2>
            </div>
            <nav class="space-y-4">
                <a href="{{ route('profile.index') }}" class="block text-gray-400 hover:text-white transition">Profile Saya</a>
                <a href="{{ route('transaction.history') }}" class="block text-blue-400 font-bold">Riwayat Sewa</a>
                
                <form action="{{ route('logout') }}" method="POST" class="w-full"> 
                    @csrf 
                    <button type="submit" class="w-full text-left px-4 py-2 text-red-500 hover:bg-red-500 hover:text-white transition rounded-lg">
                        Keluar (Logout)
                    </button>
                </form>
            </nav>
        </div>

        <div class="flex-1 space-y-6">
            
            <div class="bg-[#1a1c24] p-6 rounded-2xl border border-gray-800">
                <h3 class="text-xl font-extrabold text-white mb-4">Sedang Berlangsung</h3>
                @forelse($activeRentals as $item)
                    <div class="grid grid-cols-5 text-sm p-4 border-b border-gray-800 text-gray-300">
                        <span class="font-bold">{{ $item->costume_name }}</span>
                        <span>{{ $item->rental_date }}</span>
                        <span>{{ $item->courier }}</span>
                        <span class="text-green-500 font-bold">{{ $item->status }}</span>
                        <span class="text-xs text-gray-500">{{ $item->tracking_number }}</span>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm italic">Tidak ada sewa yang sedang berlangsung.</p>
                @endforelse
            </div>

            <div class="bg-[#1a1c24] p-6 rounded-2xl border border-gray-800">
                <h3 class="text-xl font-extrabold text-white mb-4">Riwayat Sewa</h3>
                @forelse($pastRentals as $item)
                    <div class="grid grid-cols-4 text-sm p-4 border-b border-gray-800 text-gray-300">
                        <span>{{ $item->costume_name }}</span>
                        <span>{{ $item->rental_date }}</span>
                        <span class="text-gray-400">{{ $item->status }}</span>
                        <a href="#" class="text-blue-400 hover:underline">Download Invoice</a>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm italic">Belum ada riwayat sewa.</p>
                @endforelse
            </div>

        </div>
    </div>
</div>
@endsection