<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 p-4 text-white shadow-lg mb-6">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-xl font-bold">LibManager</a>
            
            <div class="space-x-4 flex items-center">
                {{-- BAGIAN UNTUK USER YANG SUDAH LOGIN --}}
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
                    <a href="{{ route('books.index') }}" class="hover:underline">Buku</a>
                    <a href="{{ route('loans.index') }}" class="hover:underline">Peminjaman</a>
                    
                    <span class="text-blue-200">|</span>
                    
                    <span class="font-semibold text-sm bg-blue-700 px-3 py-1 rounded-full">
                        Hi, {{ Auth::user()->name }}
                    </span>
                    
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded text-sm transition shadow-sm">
                            Logout
                        </button>
                    </form>
                @endauth

                {{-- BAGIAN UNTUK USER YANG BELUM LOGIN (GUEST) --}}
                @guest
                    <a href="{{ route('login') }}" class="hover:underline">Login</a>
                    <a href="{{ route('register') }}" class="bg-white text-blue-600 px-4 py-1 rounded font-bold hover:bg-blue-50 transition shadow-sm">
                        Daftar Anggota
                    </a>
                @endguest
            </div>
        </div>
    </nav>

    <main class="container mx-auto mt-10 p-6 bg-white shadow-md rounded-lg">
        @yield('content')
    </main>
</body>
</html>