@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-6 py-8 text-white">
    <div class="mb-6">
        <h1 class="text-sm text-gray-400 mb-1">Home > Daftar Costume</h1>
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold">Daftar Katalog</h2>
            <div class="flex gap-3">
                <input type="text" placeholder="Cari katalog..." class="bg-[#182335] border border-gray-700 rounded-lg px-4 py-2 w-64 text-sm">
                <button class="bg-[#182335] border border-gray-700 px-4 py-2 rounded-lg text-sm font-semibold">Filter</button>
                <a href="{{ route('costumes.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                    TAMBAH COSTUME
                </a>
            </div>
        </div>
    </div>

    <div class="bg-[#111927] p-6 rounded-xl border border-gray-800">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-gray-400 text-sm border-b border-gray-700">
                    <th class="pb-4 font-normal">Image</th>
                    <th class="pb-4 font-normal">Costume</th>
                    <th class="pb-4 text-center font-normal">Dirental</th>
                    <th class="pb-4 font-normal">Status</th>
                    <th class="pb-4 font-normal">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($costumes as $costume)
                <tr class="border-b border-gray-800 hover:bg-[#182335] transition">
                    <td class="py-4">
                        <img src="{{ asset('storage/' . $costume->image) }}" class="w-16 h-16 object-cover rounded-md">
                    </td>
                    <td class="py-4">
                        <p class="font-bold text-blue-400 text-sm">{{ $costume->name }} - {{ $costume->fandom }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $costume->character }} - {{ $costume->fandom }}</p>
                        <p class="text-sm mt-1">Rp {{ number_format($costume->price, 0, ',', '.') }} / 3 Hari</p>
                        <div class="flex gap-2 mt-1">
                            <span class="text-[10px] bg-gray-700 px-2 py-0.5 rounded text-gray-300">{{ $costume->size }}</span>
                            <span class="text-[10px] bg-gray-700 px-2 py-0.5 rounded text-gray-300">{{ $costume->brand }}</span>
                        </div>
                    </td>
                    <td class="py-4 text-center">0</td> <td class="py-4">
                        @if($costume->status == 'ready')
                            <span class="bg-green-900/30 text-green-500 text-xs px-3 py-1 rounded-full border border-green-800 font-semibold">Ready</span>
                        @elseif($costume->status == 'booked')
                            <span class="bg-orange-900/30 text-orange-500 text-xs px-3 py-1 rounded-full border border-orange-800 font-semibold">Booked</span>
                        @else
                            <span class="bg-gray-700 text-gray-400 text-xs px-3 py-1 rounded-full border border-gray-600">-</span>
                        @endif
                    </td>
                    <td class="py-4">
                        <div class="flex gap-4 items-center">
                            <a href="{{ route('costumes.show', $costume->id) }}" class="text-gray-400 hover:text-white text-lg">👁️</a>
                            <a href="{{ route('costumes.edit', $costume->id) }}" class="text-gray-400 hover:text-white text-lg">✎</a>
                            <form action="{{ route('costumes.destroy', $costume->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-lg">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection