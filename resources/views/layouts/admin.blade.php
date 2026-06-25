<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Kosukon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-[#0b111e] text-white flex min-h-screen">

    <aside class="w-64 bg-[#111927] border-r border-gray-800 p-6 flex flex-col">
        <div class="mb-10 text-xl font-bold text-[#3b82f6] tracking-widest text-center">KOSUKON ADMIN</div>
        
       <nav class="space-y-2 flex-grow">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 hover:bg-[#182335] rounded-lg transition">
                <i class="fas fa-home mr-3 text-[#3b82f6]"></i> Dashboard
            </a>

            <a href="{{ route('costumes.index') }}" class="flex items-center p-3 hover:bg-[#182335] rounded-lg transition">
                <i class="fas fa-tshirt mr-3 text-[#3b82f6]"></i> Daftar Costume
            </a>

            <a href="{{ route('admin.users.index') }}" class="flex items-center p-3 hover:bg-[#182335] rounded-lg transition">
                <i class="fas fa-users mr-3 text-[#3b82f6]"></i> Daftar User
            </a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="mt-auto">
            @csrf
            <button type="submit" class="w-full text-left p-3 text-red-500 hover:bg-red-900/20 rounded-lg"><i class="fas fa-sign-out-alt mr-3"></i> Logout</button>
        </form>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto">
        @yield('content')
    </main>
</body>
</html>