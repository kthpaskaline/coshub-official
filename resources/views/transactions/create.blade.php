@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#121318] text-white font-sans py-8 px-4 md:px-8">
    
    <div class="max-w-6xl mx-auto mb-6">
        <h1 class="text-2xl font-extrabold text-white">Formulir Konfirmasi Penyewaan</h1>
    </div>

    <form action="{{ route('transaction.store') }}" method="POST" enctype="multipart/form-data" id="formCheckout">
        @csrf
        <input type="hidden" name="costume_id" value="{{ $costume->id }}">
        <input type="hidden" name="start_date" value="{{ $startDate }}">
        <input type="hidden" name="end_date" value="{{ $endDate }}">

        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8 items-stretch">
            
            <div class="lg:col-span-2 space-y-6">
                
                <div class="bg-[#1a1c24] border border-gray-800 rounded-2xl p-6">
                    <h3 class="text-xs font-bold text-blue-400 uppercase tracking-wider mb-3">Ringkasan Pesanan</h3>
                    <p class="font-semibold text-gray-200">Costume: <span class="text-white">{{ $costume->name }}</span></p>
                    <p class="text-sm text-gray-400 mt-1">🗓️ Tanggal: {{ $startDate }} - {{ $endDate }}</p>
                </div>

                <div class="bg-[#1a1c24] border border-gray-800 rounded-2xl p-6 space-y-4">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Data Diri & Pengiriman</h3>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase mb-2">Nama Lengkap</label>
                        <input type="text" name="cosplayer_name" required class="w-full bg-[#121318] border border-gray-700 rounded-lg p-3 text-sm text-white focus:border-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase mb-2">Alamat Pengiriman</label>
                        <textarea name="shipping_address" required rows="3" class="w-full bg-[#121318] border border-gray-700 rounded-lg p-3 text-sm text-white focus:border-blue-500 outline-none"></textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 uppercase mb-2">Foto KTP</label>
                            <input type="file" name="ktp_image" accept="image/*" required class="w-full text-xs text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:bg-blue-600 file:text-white cursor-pointer">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 uppercase mb-2">Selfie dengan KTP</label>
                            <input type="file" name="selfie_ktp_image" accept="image/*" required class="w-full text-xs text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:bg-blue-600 file:text-white cursor-pointer">
                        </div>
                    </div>
                </div>

                <div class="bg-[#1a1c24] border border-gray-800 rounded-2xl p-6 space-y-4">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Kurir & Pembayaran</h3>
                    
                    <div class="flex items-center gap-3 p-3 bg-[#121318] rounded-lg border border-gray-800">
                        <input type="checkbox" id="cod_toggle" name="cod_mode" class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500">
                        <label for="cod_toggle" class="text-sm">COD (Jemput Langsung)</label>
                    </div>

                    <div id="courier_section" class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Kurir</label>
                            <select id="courier" name="courier" class="w-full bg-[#121318] border border-gray-700 rounded-lg p-3 text-sm">
                                <option value="gojek">GOJEK</option>
                                <option value="jnt">J&T</option>
                                <option value="paxel">Paxel</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Layanan</label>
                            <select id="service" name="service" class="w-full bg-[#121318] border border-gray-700 rounded-lg p-3 text-sm"></select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Metode Pembayaran</label>
                        <select name="payment_method" required class="w-full bg-[#121318] border border-gray-700 rounded-lg p-3 text-sm">
                            <option value="qris">QRIS (Otomatis)</option>
                            <option value="bca">BCA Transfer</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2 pt-2">
                        <input type="checkbox" id="agree" required class="w-4 h-4 rounded text-blue-600 bg-gray-900 border-gray-700">
                        <label for="agree" class="text-xs text-gray-300">Saya setuju dengan S&K rental costume.</label>
                    </div>
                </div>
            </div>

            <form action="{{ route('transaction.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="lg:col-span-1">
                <div class="sticky top-8 bg-[#1a1c24] border border-gray-800 rounded-2xl overflow-hidden shadow-xl">
                    <div class="bg-blue-600 p-4 font-bold text-white text-center text-sm">RINCIAN PEMBAYARAN</div>
                    
                    <div class="p-5 space-y-3 text-sm flex-grow">
                        <div class="flex justify-between text-gray-400"><span>Biaya Rental</span><span>Rp 150.000</span></div>
                        <div class="flex justify-between text-gray-400 border-b border-gray-800 pb-3"><span>Ongkos Kirim</span><span>Rp 52.000</span></div>
                        <div class="flex justify-between font-bold text-lg text-white"><span>Total</span><span class="text-blue-400">Rp 202.000</span></div>
                        
                        <div class="pt-4 space-y-3 border-t border-gray-800">
                            <p class="text-gray-300"><strong>BCA:</strong> 12345667 a.n Julio Anthony</p>
                            <div class="space-y-1">
                                <p class="text-gray-300"><strong>Melalui QRIS:</strong></p>
                                <img src="{{ asset('images/qriskosup.jpeg') }}" alt="QRIS" class="w-full max-w-[200px] rounded-lg">
                            </div>
                            
                            <div class="space-y-2">
                                <label class="block text-gray-400 text-xs">Unggah Bukti Bayar:</label>
                                <input type="file" name="bukti_bayar" required class="w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-5">
                        <button type="button" id="btn-submit" class="w-full bg-blue-600 hover:bg-blue-700 font-bold py-4 rounded-lg text-white transition uppercase">KIRIM</button>
                    </div>
                </div>
            </div>
        </form>

        <script>
            document.querySelector('form').addEventListener('submit', function(e) {
                // Jika ingin validasi manual sebelum kirim:
                // alert("Formulir Sewa Berhasil Dikirim");
            });
        </script>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('btn-submit').addEventListener('click', function(e) {
    // Mencegah aksi submit default
    e.preventDefault(); 

    Swal.fire({
        title: 'Berhasil!',
        text: 'Formulir Sewa Berhasil Dikirim',
        icon: 'success',
        confirmButtonText: 'OK'
    }).then((result) => {
        if (result.isConfirmed) {
            // Baru kirim formnya setelah user klik OK
            document.querySelector('form').submit();
        }
    });
});
</script>

<script>
    const courierData = {
        'gojek': ['Instant', 'Same Day'],
        'jnt': ['Next Day', 'Reguler'],
        'paxel': ['Same Day', 'Next Day'],
        'lion_parcel': ['Boss', 'Reguler']
    };

    const courierSelect = document.getElementById('courier');
    const serviceSelect = document.getElementById('service');

    function updateServices() {
        const services = courierData[courierSelect.value];
        serviceSelect.innerHTML = services.map(s => `<option value="${s.toLowerCase().replace(' ', '_')}">${s}</option>`).join('');
    }

    courierSelect.addEventListener('change', updateServices);
    updateServices();

    document.getElementById('cod_toggle').addEventListener('change', function() {
        const section = document.getElementById('courier_section');
        section.style.opacity = this.checked ? '0.3' : '1';
        section.style.pointerEvents = this.checked ? 'none' : 'auto';
    });
</script>
@endsection