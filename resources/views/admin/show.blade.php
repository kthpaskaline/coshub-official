@extends('layouts.admin')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 text-white">
    <div class="lg:col-span-1 space-y-6">
        <img src="{{ asset('storage/'.$costume->image) }}" class="w-full h-80 object-cover rounded-xl">
        <div class="grid grid-cols-4 gap-2">
            @foreach(range(1,4) as $i) 
                <div class="bg-gray-800 h-20 rounded"></div> 
            @endforeach
        </div>
    </div>

    <div class="lg:col-span-1 space-y-6">
        <h1 class="text-3xl font-bold">{{ $costume->name }}</h1>
        <div class="bg-[#111927] p-6 rounded-xl border border-gray-800">
            <h3 class="text-gray-400">Harga</h3>
            <p class="text-2xl font-bold text-blue-500">Rp {{ number_format($costume->price) }}</p>
        </div>
        
        <div class="bg-[#111927] p-6 rounded-xl border border-gray-800">
            <h2 class="font-bold mb-4">Rental History</h2>
            @foreach($costume->rentals as $rental)
                <div class="flex justify-between border-b border-gray-800 py-2">
                    <div>
                        <p class="font-bold">{{ $rental->user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $rental->created_at->format('d M Y') }}</p>
                    </div>
                    <span class="text-green-500 text-sm">{{ ucfirst($rental->status) }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="lg:col-span-1 space-y-6">
        <div class="bg-[#111927] p-6 rounded-xl border border-gray-800">
            <h2 class="font-bold mb-4">Quick Actions</h2>
            <button class="w-full bg-blue-600 py-2 rounded mb-2">Edit Costume</button>
            <button class="w-full bg-blue-500 py-2 rounded mb-2">Maintenance Mode</button>
            <button class="w-full border border-red-500 text-red-500 py-2 rounded">Delete Costume</button>
        </div>
        <div class="bg-[#111927] p-6 rounded-xl border border-gray-800">
            <h2 class="font-bold mb-4">Maintenance Notes</h2>
            <p class="text-gray-400 text-sm">{{ $costume->maintenance_notes ?? 'Tidak ada catatan' }}</p>
        </div>
    </div>
</div>
@endsection