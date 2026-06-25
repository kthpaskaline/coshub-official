@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">Log Transaksi</h1>

<div class="bg-[#111927] p-6 rounded-xl border border-gray-800">
    <table class="w-full text-left">
        <thead>
            <tr class="text-gray-400 border-b border-gray-700">
                <th class="pb-3">No</th>
                <th class="pb-3">Order ID</th>
                <th class="pb-3">Penyewa</th>
                <th class="pb-3">Status</th>
                <th class="pb-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rentals as $index => $rental)
            <tr class="border-b border-gray-800">
                <td class="py-4">{{ $index + 1 }}</td>
                <td class="py-4 font-mono text-blue-400">{{ $rental->order_id }}</td>
                <td class="py-4">{{ $rental->user->name }}</td>
                <td class="py-4">
                    <form action="{{ route('admin.rental.update', $rental->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()" class="bg-[#182335] text-sm p-1 rounded">
                            @foreach(['pending', 'paid', 'shipped', 'returned', 'cancelled'] as $s)
                                <option value="{{ $s }}" {{ $rental->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </form>
                </td>
                <td class="py-4">
                    <button onclick="showModal('modal-{{ $rental->id }}')" class="bg-gray-700 px-3 py-1 rounded text-xs">Detail</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@foreach($rentals as $rental)
<div id="modal-{{ $rental->id }}" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center">
    <div class="bg-[#111927] p-6 rounded-xl w-1/2">
        <h2 class="text-xl font-bold mb-4">Detail Order: {{ $rental->order_id }}</h2>
        <div class="grid grid-cols-2 gap-4">
            <p><strong>Penyewa:</strong> {{ $rental->user->name }}</p>
            <p><strong>Kostum:</strong> {{ $rental->costume->name }}</p>
            <p><strong>Tanggal Sewa:</strong> {{ $rental->start_date }}</p>
            <p><strong>Ekspedisi:</strong> {{ $rental->expedition_name }}</p>
        </div>
        <div class="mt-4 flex gap-4">
            <div><p>KTP:</p><img src="{{ asset('storage/'.$rental->ktp_image) }}" class="w-32 h-20 object-cover"></div>
            <div><p>Bukti TF:</p><img src="{{ asset('storage/'.$rental->payment_proof) }}" class="w-32 h-20 object-cover"></div>
        </div>
        <button onclick="closeModal('modal-{{ $rental->id }}')" class="mt-4 bg-red-600 px-4 py-2 rounded">Tutup</button>
    </div>
</div>
@endforeach

<script>
    function showModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
</script>
@endsection