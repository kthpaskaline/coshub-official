@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#121318] text-white font-sans py-8 px-4 md:px-8">
    
    <!-- BREADCRUMB -->
    <div class="max-w-7xl mx-auto mb-6 text-xs md:text-sm text-gray-500 flex items-center gap-2">
        <a href="{{ Auth::check() ? route('customer.home') : route('guest.home') }}" class="hover:text-blue-400 transition">Home</a>
        <span>›</span>
        <span class="text-gray-400">Sewa</span>
        <span>›</span>
        <span class="text-gray-300 font-medium">{{ isset($costume) ? $costume->name : 'Costume belum tersedia' }}</span>
    </div>

    <!-- MAIN GRID -->
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- SISI KIRI -->
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-[#1a1c24] border border-gray-800 rounded-2xl overflow-hidden p-4 shadow-xl">
                <div class="relative aspect-square w-full bg-gray-800 rounded-xl overflow-hidden flex items-center justify-center">
                    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ (isset($costume) && $costume->image) ? asset('storage/' . $costume->image) : 'https://via.placeholder.com/500x500' }}');"></div>
                    <span class="absolute top-4 right-4 bg-blue-600 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase">{{ isset($costume) ? $costume->grade : '-' }}</span>
                </div>
            </div>
        </div>

        <!-- SISI TENGAH -->
        <div class="lg:col-span-5 space-y-6">
            <div>
                <h1 class="text-3xl font-extrabold text-white">{{ isset($costume) ? $costume->name : 'Kostum Belum Diberi Nama' }}</h1>
            </div>

            <div class="bg-[#1a1c24] border border-gray-800 p-4 rounded-xl flex items-baseline gap-2">
                <span class="text-2xl font-black text-blue-400">Rp {{ isset($costume) ? number_format($costume->price, 0, ',', '.') : '150.000' }}</span>
                <span class="text-xs text-gray-500">/ 3 Hari</span>
            </div>

            <div class="space-y-4">
                <h3 class="font-bold text-sm text-blue-400 uppercase border-b border-gray-800 pb-2">Detail</h3>
                <div class="text-sm space-y-2">
                    <div class="flex">
                        <span class="w-32 text-gray-500">Character</span><span class="text-gray-300">{{ $costume->name ?? '-' }}</span>
                    </div>
                    <div class="flex">
                        <span class="w-32 text-gray-500">Fandom</span><span class="text-gray-300">{{ $costume->fandom ?? '-' }}</span>
                    </div>
                    <div class="flex">
                        <span class="w-32 text-gray-500">Brand</span><span class="text-gray-300">{{ $costume->brand ?? '-' }}</span>
                    </div>
                    <div class="flex">
                        <span class="w-32 text-gray-500">Gender</span><span class="text-gray-300">{{ $costume->gender ?? '-' }}</span>
                    </div>
                    <div class="flex">
                        <span class="w-32 text-gray-500">Kelengkapan</span><span class="text-gray-300">{{ $costume->kelengkapan ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="font-bold text-sm text-blue-400 uppercase border-b border-gray-800 pb-2">Panduan Ukuran</h3>
                <div class="mt-4 overflow-hidden rounded-lg border border-gray-700">
                    <table class="w-full text-center text-sm">
                        <thead class="bg-blue-600 text-white">
                            <tr>
                                <th class="p-3">Ukuran</th>
                                <th class="p-3">Dada</th>
                                <th class="p-3">Paha</th>
                                <th class="p-3">Panggul</th>
                                <th class="p-3">Tinggi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700 bg-[#1a1c24] text-gray-300">
                            @if(isset($costume->size_chart) && is_array($costume->size_chart))
                                @foreach($costume->size_chart as $row)
                                <tr>
                                    <td class="p-3 font-bold text-white">{{ $row['ukuran'] ?? '-' }}</td>
                                    <td class="p-3">{{ $row['dada'] ?? '-' }}</td>
                                    <td class="p-3">{{ $row['paha'] ?? '-' }}</td>
                                    <td class="p-3">{{ $row['panggul'] ?? '-' }}</td>
                                    <td class="p-3">{{ $row['tinggi'] ?? '-' }}</td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" class="p-4 text-gray-500 italic">Data ukuran tidak tersedia</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

       <!-- SISI KANAN: TIMETABLE -->
        <div class="lg:col-span-3 bg-[#1a1c24] border border-gray-800 rounded-2xl p-5 shadow-xl">
            <form action="{{ route('transaction.store') }}" method="POST" id="transactionForm">
                @csrf
                <input type="hidden" name="costume_id" value="{{ $costume->id ?? 1 }}">
                <input type="hidden" name="start_date" id="inputStartDate">
                <input type="hidden" name="end_date" id="inputEndDate">

                <div class="bg-[#121318] border border-gray-800 rounded-xl p-3 mb-4">
                    <h3 class="text-xs font-bold text-blue-400 uppercase text-center mb-3">
                        Pilih Tanggal Sewa ({{ date('F Y') }})
                    </h3>

                    <div class="grid grid-cols-7 text-center text-[10px] font-bold text-gray-500 mb-2">
                        <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
                    </div>
                    
                    <div class="grid grid-cols-7 text-center text-xs gap-y-2 font-medium" id="calendarGrid">
                        @php
                            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, date('m'), date('Y'));
                            $currentYearMonth = date('Y-m');
                        @endphp
                        
                        @for ($d = 1; $d <= $daysInMonth; $d++)
                            @php $dateStr = $currentYearMonth . '-' . sprintf("%02d", $d); @endphp
                            <div class="date-clickable text-gray-300 py-1 hover:bg-blue-600/20 rounded-md cursor-pointer transition" data-date="{{ $dateStr }}">
                                {{ $d }}
                            </div>
                        @endfor
                    </div>
                </div>

                <button type="button" onclick="sewaSekarang()" 
                    class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition cursor-pointer">
                    Sewa Sekarang
                </button>
            </form>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
        <script>
            document.querySelectorAll('.date-clickable').forEach(el => {
                el.addEventListener('click', function() {
                    const startDate = moment(this.getAttribute('data-date'));
                    // Logika sewa 3 hari: start + 2 hari
                    const endDate = startDate.clone().add(2, 'days');

                    // Reset Highlight
                    document.querySelectorAll('.date-clickable').forEach(i => {
                        i.classList.remove('bg-blue-600', 'text-white');
                    });

                    // Highlight Range
                    document.querySelectorAll('.date-clickable').forEach(el => {
                        const elDate = moment(el.getAttribute('data-date'));
                        if (elDate.isSameOrAfter(startDate) && elDate.isSameOrBefore(endDate)) {
                            el.classList.add('bg-blue-600', 'text-white');
                        }
                    });

                    // Update Input Hidden
                    document.getElementById('inputStartDate').value = startDate.format('YYYY-MM-DD');
                    document.getElementById('inputEndDate').value = endDate.format('YYYY-MM-DD');
                });
            });

            function sewaSekarang() {
                const start = document.getElementById('inputStartDate').value;
                const end = document.getElementById('inputEndDate').value;
                const costumeId = "{{ $costume->id }}";

                if (!start || !end) {
                    alert("Silakan pilih tanggal mulai di kalender!");
                    return;
                }

                const url = "{{ route('transaction.create') }}?costume_id=" + costumeId + "&start_date=" + start + "&end_date=" + end;
                window.location.href = url;
            }
</script>
</script>
@endsection