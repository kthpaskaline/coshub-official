@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#121318] text-white font-sans">
    
    <!-- 1. JUMBOTRON SECTION (GUEST MODE) -->
    <div class="relative bg-gradient-to-r from-[#1e293b] to-[#0f172a] py-16 px-6 text-center border-b border-gray-800 shadow-xl">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 tracking-wide text-center">
                Ayo Sewa di <span class="text-blue-500">Coshub Official</span>
            </h1>
            <p class="text-gray-400 text-base md:text-lg mb-6">
                Jelajahi ribuan koleksi kostum anime, game, dan manga terbaik. Cari dan temukan kostum impianmu di sini!
            </p>
            <div class="inline-flex gap-3 bg-[#182335] p-2 rounded-full border border-gray-700">
                <span class="text-sm text-gray-400 px-4 py-2 flex items-center">GUEST MODE</span>
                <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-sm font-bold px-5 py-2 rounded-full transition">
                    Login / Daftar
                </a>
            </div>
        </div>
    </div>

    <!-- 2. MAIN CONTENT: FILTER & CATALOG -->
    <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- SIDEBAR FILTER (Kiri) -->
        <aside class="bg-[#1a1c24] p-6 rounded-2xl border border-gray-800 h-fit space-y-6 shadow-md">
            <div class="pb-3 border-b border-gray-800">
                <h2 class="font-bold text-lg text-blue-400">Filter Berdasarkan</h2>
                <!-- Tombol reset lama di sini sudah dihapus agar tidak dobel -->
            </div>

            <!-- Fandom -->
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase mb-2">Fandom</label>
                <select class="w-full bg-[#121318] border border-gray-700 rounded-lg p-2.5 text-sm text-white focus:border-blue-500 outline-none">
                    <option value="">Semua Fandom</option>
                    <option value="genshin">Genshin Impact</option>
                    <option value="hsr">Honkai: Star Rail</option>
                </select>
            </div>

            <!-- Ukuran Costume -->
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase mb-2">Ukuran Costume</label>
                <div class="grid grid-cols-4 gap-2 text-center text-xs">
                    <button class="bg-[#121318] border border-gray-700 py-2 rounded-md hover:border-blue-500 transition">S</button>
                    <button class="bg-[#121318] border border-gray-700 py-2 rounded-md hover:border-blue-500 transition">M</button>
                    <button class="bg-[#121318] border border-gray-700 py-2 rounded-md hover:border-blue-500 transition">L</button>
                    <button class="bg-[#121318] border border-gray-700 py-2 rounded-md hover:border-blue-500 transition">XL</button>
                </div>
            </div>

            <!-- Jenis Kelamin -->
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase mb-2">Jenis Kelamin</label>
                <select class="w-full bg-[#121318] border border-gray-700 rounded-lg p-2.5 text-sm text-white focus:border-blue-500 outline-none">
                    <option value="">Semua</option>
                    <option value="male">Pria</option>
                    <option value="female">Wanita</option>
                </select>
            </div>

            <!-- Grade -->
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase mb-2">Grade</label>
                <select class="w-full bg-[#121318] border border-gray-700 rounded-lg p-2.5 text-sm text-white focus:border-blue-500 outline-none">
                    <option value="">Semua Grade</option>
                    <option value="ssr">SSR Grade</option>
                    <option value="sr">SR Grade</option>
                </select>
            </div>
        </aside>

        <!-- KATALOG UTAMA (Kanan) -->
        <main class="lg:col-span-3 space-y-6">
            
            <!-- BAR HASIL PRODUK & TOMBOL RESET FILTER PINDAHAN -->
            <div class="flex flex-row justify-between items-center bg-[#1a1c24] p-4 rounded-xl border border-gray-800">
                <p class="text-sm text-gray-400"><span class="text-white font-bold">2</span> Produk Ditemukan (Preview Mode)</p>
                
                <!-- Tombol Reset Filter Pindahan dengan gaya minimalis elegan -->
                <button class="bg-[#121318] hover:bg-red-950/40 border border-gray-700 hover:border-red-500/50 text-xs font-semibold text-gray-400 hover:text-red-400 px-4 py-2 rounded-lg transition duration-200">
                    🔄 Reset Filter
                </button>
            </div>

            <!-- GRID PRODUK -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                
                <!-- CARD 1: Nefer -->
                <div class="bg-[#1a1c24] rounded-2xl border border-gray-800 overflow-hidden shadow-lg group hover:border-blue-500 transition duration-300">
                    <div class="relative h-64 bg-gray-800 flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 bg-cover bg-center opacity-80 group-hover:scale-105 transition duration-300" style="background-image: url('https://via.placeholder.com/300x400');"></div>
                        <span class="absolute top-3 right-3 bg-blue-600 text-[10px] font-bold px-2.5 py-1 rounded-full shadow-md">SSR GRADE</span>
                    </div>
                    <div class="p-4 space-y-3">
                        <div class="flex justify-between items-center text-xs text-gray-400">
                            <span>Genshin Impact</span>
                            <span class="bg-[#121318] border border-gray-700 px-2 py-0.5 rounded text-white">Size S</span>
                        </div>
                        <h3 class="font-bold text-base text-white tracking-wide truncate">Nefer - Genshin Impact</h3>
                        <div class="pt-2 border-t border-gray-800 flex justify-between items-center">
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase">Harga Rental</p>
                                <p class="text-sm font-bold text-blue-400">Rp 150.000 <span class="text-xs font-normal text-gray-500">/ 3 Hari</span></p>
                            </div>
                            <button onclick="openLoginModal()" class="bg-[#182335] hover:bg-blue-600 text-white text-xs font-bold px-4 py-2 rounded-lg transition shadow-md">
                                Booking
                            </button>
                        </div>
                    </div>
                </div>

                <!-- CARD 2: Flins -->
                <div class="bg-[#1a1c24] rounded-2xl border border-gray-800 overflow-hidden shadow-lg group hover:border-blue-500 transition duration-300">
                    <div class="relative h-64 bg-gray-800 flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 bg-cover bg-center opacity-80 group-hover:scale-105 transition duration-300" style="background-image: url('https://via.placeholder.com/300x400');"></div>
                        <span class="absolute top-3 right-3 bg-blue-600 text-[10px] font-bold px-2.5 py-1 rounded-full shadow-md">SSR GRADE</span>
                    </div>
                    <div class="p-4 space-y-3">
                        <div class="flex justify-between items-center text-xs text-gray-400">
                            <span>Genshin Impact</span>
                            <span class="bg-[#121318] border border-gray-700 px-2 py-0.5 rounded text-white">Size XL</span>
                        </div>
                        <h3 class="font-bold text-base text-white tracking-wide truncate">Flins - Genshin Impact</h3>
                        <div class="pt-2 border-t border-gray-800 flex justify-between items-center">
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase">Harga Rental</p>
                                <p class="text-sm font-bold text-blue-400">Rp 150.000 <span class="text-xs font-normal text-gray-500">/ 3 Hari</span></p>
                            </div>
                            <button onclick="openLoginModal()" class="bg-[#182335] hover:bg-blue-600 text-white text-xs font-bold px-4 py-2 rounded-lg transition shadow-md">
                                Booking
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- 3. FOOTER SECTION -->
    <footer class="bg-[#1a1c24] border-t border-gray-800 py-8 text-center px-4">
        <div class="max-w-xl mx-auto space-y-3">
            <p class="text-gray-300 text-sm md:text-base font-medium">Sudah punya akun atau ingin memesan costume di atas?</p>
            <a href="{{ route('login') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm px-8 py-3 rounded-xl shadow-lg transition shadow-blue-600/10">
                Login Disini
            </a>
        </div>
    </footer>

    <!-- 4. MODAL WARNING AUTENTIKASI -->
    <div id="loginModal" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-50 px-4">
        <div class="bg-[#1a1c24] border border-gray-800 p-8 rounded-2xl max-w-sm w-full text-center space-y-6 shadow-2xl">
            <div class="text-4xl text-blue-500">🔒</div>
            <div>
                <h3 class="text-xl font-bold text-white mb-2">Autentikasi Diperlukan</h3>
                <p class="text-sm text-gray-400">Kamu harus login atau membuat akun terlebih dahulu sebelum bisa menyewa produk kami.</p>
            </div>
            <div class="flex flex-col gap-3">
                <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg font-bold text-sm transition text-center shadow-md">
                    Login Sekarang
                </a>
                <button onclick="closeLoginModal()" class="text-xs text-gray-500 hover:text-gray-300 py-1 transition outline-none">
                    Kembali Menjelajah
                </button>
            </div>
        </div>
    </div>

</div>

<!-- SCRIPT LOGIK MODAL -->
<script>
    function openLoginModal() {
        document.getElementById('loginModal').classList.remove('hidden');
    }
    function closeLoginModal() {
        document.getElementById('loginModal').classList.add('hidden');
    }
</script>
@endsection