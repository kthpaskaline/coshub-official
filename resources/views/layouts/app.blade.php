<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coshub Official</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
</head>
<body class="bg-[#0b111e] text-white min-h-screen flex flex-col">

    @if(!Request::is('login') && !Request::is('register'))
        <nav class="w-full bg-[#1a1c24] text-white px-6 py-3 flex flex-col sm:flex-row justify-between items-center gap-4 shadow-md border-b border-gray-800">
            
            <div class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('images/kosup.png') }}" alt="Logo Coshub" class="h-10 w-auto object-contain">
                <div>
                    <a href="{{ route('customer.home') }}" class="block">
                        <h2 class="font-bold text-base leading-tight text-white tracking-wide">Coshub Official</h2>
                        <p class="text-[11px] text-gray-400 font-medium">Cosplay Corner</p>
                    </a>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-end flex-1 gap-6 w-full sm:ml-auto">
                <div class="flex items-center gap-6 text-sm font-semibold text-gray-400 shrink-0">
                    <a href="{{ route('customer.home') }}" class="hover:text-blue-400 transition">Home</a>
                    <a href="#" class="hover:text-blue-400 transition">Tentang Kami</a>
                    <a href="#" class="hover:text-blue-400 transition">S&K</a>
                </div>
                
                <form action="{{ route('customer.home') }}" method="GET" class="relative w-full max-w-xs bg-[#121318] rounded-full px-4 py-1.5 flex items-center gap-2 border border-gray-700 focus-within:border-blue-500 transition">
                    <span class="text-gray-500 text-xs">🔍</span>
                    
                    <input 
                        type="text" 
                        name="search" 
                        class="bg-transparent text-sm text-white placeholder-gray-500 w-full outline-none" 
                        placeholder="Cari costume..." 
                        value="{{ request('search') }}"
                    >
                    
                    <button type="submit" class="text-white text-sm ml-2">Cari</button>
                </form>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                @auth
                    <div class="relative group">
                        <button class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center font-bold text-xs border border-gray-600 shadow-md">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </button>
                        
                        <div class="absolute right-0 mt-2 w-52 bg-[#1a1c24] border border-gray-800 rounded-xl shadow-2xl py-2 hidden group-hover:block z-50">
                            <div class="px-4 py-2 border-b border-gray-800 mb-1">
                                <p class="text-xs text-gray-500 uppercase font-bold">Akun Anda</p>
                                <p class="text-xs font-semibold text-blue-400 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ route('profile.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-300 hover:bg-[#121318] hover:text-blue-400 transition">👤 Profil Saya</a>
                            <a href="{{ route('transaction.history') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-300 hover:bg-[#121318] hover:text-blue-400 transition">📦 Riwayat Sewa</a>
                            <hr class="my-1 border-gray-800">
                            
                            <form action="{{ route('logout') }}" method="POST" class="block w-full">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-400 hover:bg-red-950/30 font-medium transition text-left">
                                    🚪 Keluar (Logout)
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-5 py-2.5 rounded-full transition shadow-lg shadow-blue-600/20">
                        Masuk
                    </a>
                @endauth
            </div>
        </nav>
    @endif

    <main class="flex-1 w-full">
        @yield('content')
    </main>

</body>
</html>