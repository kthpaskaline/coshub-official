@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#121318] text-white py-6 px-4 md:px-8">
    
    @if(session('success'))
    <div class="max-w-5xl mx-auto mb-6 bg-green-500/20 border border-green-500 text-green-500 p-4 rounded-xl text-center font-bold">
        {{ session('success') }}
    </div>
    @endif

    <div class="max-w-5xl mx-auto flex flex-col lg:flex-row gap-6">
        
        <div class="w-full lg:w-1/4 bg-[#1a1c24] p-6 rounded-2xl h-fit border border-gray-800">
            <div class="flex flex-col items-center mb-6">
                <img src="{{ auth()->user()->avatar ? asset('storage/'.auth()->user()->avatar) : asset('images/default.png') }}" class="w-20 h-20 rounded-full mb-4 border-2 border-blue-600 object-cover">
                <h2 class="font-bold text-lg">{{ auth()->user()->name }}</h2>
            </div>
            <nav class="space-y-4">
                <a href="{{ route('profile.index') }}" class="block text-blue-400 font-bold">Profile Saya</a>
                <a href="{{ route('transaction.history') }}" class="block text-gray-400 hover:text-white transition">Riwayat Sewa</a>
                
                <form action="{{ route('logout') }}" method="POST" class="w-full"> 
                    @csrf 
                    <button type="submit" class="w-full text-left px-4 py-2 text-red-500 hover:bg-red-500 hover:text-white transition rounded-lg">
                        Keluar (Logout)
                    </button>
                </form>
            </nav>
        </div>

        <div class="flex-1 space-y-4">
            
            @if(empty(auth()->user()->phone) || empty(auth()->user()->address))
            <div class="bg-amber-500/10 border border-amber-500 text-amber-500 p-4 rounded-xl flex items-start gap-4">
                <div class="text-xl">⚠️</div>
                <div>
                    <h4 class="font-bold text-sm">Data Profil Belum Lengkap</h4>
                    <p class="text-xs opacity-90 mt-1">Mohon isi Nomor HP dan Alamat kamu agar proses booking tidak terkendala.</p>
                </div>
            </div>
            @endif

            <div class="bg-[#1a1c24] p-5 rounded-2xl border border-gray-800 flex items-center gap-6">
                <img src="{{ auth()->user()->avatar ? asset('storage/'.auth()->user()->avatar) : asset('images/default.png') }}" class="w-12 h-12 rounded-full object-cover">
                <div>
                    <h1 class="text-xl font-bold">{{ auth()->user()->name }}</h1>
                    <p class="text-gray-400 text-sm">Total Rental: {{ auth()->user()->transactions()->count() }} kali</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" 
                      class="lg:col-span-2 bg-[#1a1c24] p-6 rounded-2xl border border-gray-800 space-y-4">
                    @csrf @method('PUT')
                    
                    <h3 class="text-2xl font-extrabold text-white mb-4">Data Diri</h3>

                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-gray-400 uppercase">Foto profile</label>
                        <input type="file" name="avatar" class="w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:bg-blue-600 file:text-white cursor-pointer border border-gray-700 rounded-lg">
                        @error('avatar') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-gray-400 uppercase">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ auth()->user()->name }}" class="w-full bg-[#121318] border border-gray-700 rounded-lg p-3 text-white">
                            @error('name') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-gray-400 uppercase">Email</label>
                            <input type="email" value="{{ auth()->user()->email }}" disabled class="w-full bg-[#121318]/50 border border-gray-800 rounded-lg p-3 text-gray-500 cursor-not-allowed">
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-gray-400 uppercase">Nomor HP</label>
                        <input type="text" name="phone" value="{{ auth()->user()->phone ?? '' }}" class="w-full bg-[#121318] border border-gray-700 rounded-lg p-3 text-white">
                        @error('phone') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-gray-400 uppercase">Alamat</label>
                        <textarea name="address" rows="2" class="w-full bg-[#121318] border border-gray-700 rounded-lg p-3 text-white">{{ auth()->user()->address ?? '' }}</textarea>
                        @error('address') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 transition font-bold py-3 rounded-lg text-white">Simpan Data</button>
                </form>

                <form action="{{ route('profile.password') }}" method="POST" 
                    class="lg:col-span-1 bg-[#1a1c24] p-6 rounded-2xl border border-gray-800 space-y-4 h-fit">
                    @csrf 
                    <h3 class="text-2xl font-extrabold text-white mb-4">Ganti Password</h3>
                    
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-gray-400 uppercase">Baru</label>
                        <div class="relative">
                            <input type="password" name="password" id="password" class="w-full bg-[#121318] border border-gray-700 rounded-lg p-3 text-white pr-10" required>
                            <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-3 text-gray-400 hover:text-white">
                                👁️
                            </button>
                        </div>
                        @error('password') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-gray-400 uppercase">Konfirmasi</label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="password" class="w-full bg-[#121318] border border-gray-700 rounded-lg p-3 text-white pr-10" required>
                            <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-3 text-gray-400 hover:text-white">
                                👁️
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 transition font-bold py-3 rounded-lg text-white">Simpan Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    if (input.type === "password") {
        input.type = "text";
    } else {
        input.type = "password";
    }
}
</script>
@endsection