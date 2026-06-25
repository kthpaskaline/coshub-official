<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Kosukon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-[#0b111e] text-white min-h-screen flex items-center justify-center font-sans p-4">

    <div class="max-w-6xl w-full grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
        
        <div class="md:col-span-7 space-y-6">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/kosup.png') }}" alt="Logo" class="h-16 w-16 object-contain">            
                <span class="text-3xl font-bold tracking-wider text-white">Coshub Official</span>
            </div>
            <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight text-[#3b82f6] leading-tight uppercase">
                Join Us & <br>Start Connecting
            </h1>
            <p class="text-gray-400 text-lg max-w-md">
                Daftarkan akunmu dan mulai pengalaman sewa kostum terbaik.
            </p>
        </div>

        <div class="md:col-span-5 bg-[#111927] p-8 rounded-xl shadow-2xl border border-gray-800">
            <h2 class="text-2xl font-bold text-center tracking-widest text-[#3b82f6] mb-6 uppercase">Daftar</h2>

            @if ($errors->any())
                <div class="bg-red-500/20 border border-red-500 text-red-400 p-3 rounded text-xs mb-4">
                    <ul class="list-disc pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.perform') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama Anda" 
                        class="w-full bg-[#182335] border border-gray-700 rounded-md p-2.5 text-sm text-white focus:outline-none focus:border-[#3b82f6]" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="yourmail@mail.com" 
                        class="w-full bg-[#182335] border border-gray-700 rounded-md p-2.5 text-sm text-white focus:outline-none focus:border-[#3b82f6]" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1">Password</label>
                    <input type="password" name="password" placeholder="Minimal 6 karakter" 
                        class="w-full bg-[#182335] border border-gray-700 rounded-md p-2.5 text-sm text-white focus:outline-none focus:border-[#3b82f6]" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password" 
                        class="w-full bg-[#182335] border border-gray-700 rounded-md p-2.5 text-sm text-white focus:outline-none focus:border-[#3b82f6]" required>
                </div>

                <button type="submit" class="w-full bg-[#3b82f6] hover:bg-blue-600 text-white font-bold py-2.5 rounded-md text-sm transition tracking-wider mt-4">
                    DAFTAR
                </button>

                <p class="text-center text-xs text-gray-400 pt-2">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-sky-400 hover:underline font-medium">Login disini</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>