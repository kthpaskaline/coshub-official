@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Dashboard Admin</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-[#111927] p-6 rounded-xl border border-gray-800">
            <h3 class="text-gray-400 text-sm">Total Kostum</h3>
            <p class="text-3xl font-bold mt-2">{{ $totalCostumes }}</p>
        </div>
        <div class="bg-[#111927] p-6 rounded-xl border border-gray-800">
            <h3 class="text-gray-400 text-sm">Total Penghasilan (Paid)</h3>
            <p class="text-3xl font-bold mt-2 text-green-400">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="bg-[#111927] p-6 rounded-xl border border-gray-800">
            <h3 class="text-gray-400 text-sm">Kostum Keluar</h3>
            <p class="text-3xl font-bold mt-2 text-blue-400">{{ $totalCostumesOut }}</p>
        </div>
    </div>

    <div class="bg-[#111927] p-6 rounded-xl border border-gray-800 mb-8">
        <h2 class="text-xl font-bold mb-4">Grafik Sewa Kostum Per Bulan</h2>
        <canvas id="rentalChart" height="80"></canvas>
    </div>

    <div class="bg-[#111927] p-6 rounded-xl border border-gray-800">
        <h2 class="text-xl font-bold mb-4">Log Transaksi Terbaru</h2>
        <table class="w-full text-left">
            @foreach($recentRentals as $rental)
                @endforeach
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('rentalChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Jumlah Sewa',
                    data: {{ json_encode(array_values($monthlyCounts)) }},
                    borderColor: '#3b82f6',
                    tension: 0.4
                }]
            }
        });
    </script>
@endsection