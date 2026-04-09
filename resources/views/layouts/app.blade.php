<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LibManager - Sistem Informasi Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .fade-in { animation: fadeIn 0.5s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        /* Custom scrollbar untuk tampilan lebih bersih */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col">

    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-slate-200">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center h-20">
            
            <div class="flex items-center gap-10">
                <a href="/" class="flex items-center gap-2 group">
                    <div class="bg-blue-600 p-2 rounded-xl group-hover:rotate-12 transition-transform shadow-lg shadow-blue-200 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="text-xl font-black tracking-tighter text-slate-800">LibManager</span>
                </a>
                
                <div class="hidden md:flex items-center space-x-1">
                    @auth
                        <a href="/" class="px-4 py-2 rounded-xl text-sm font-bold transition-all {{ request()->is('/') ? 'bg-blue-50 text-blue-600' : 'text-slate-500 hover:bg-slate-50 hover:text-blue-600' }}">
                            Dashboard
                        </a>
                        
                        @if(Auth::user()->role == 'staf')
                            {{-- MENU KHUSUS STAF --}}
                            <a href="{{ route('books.index') }}" class="px-4 py-2 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('books.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-500 hover:bg-slate-50' }}">
                                Kelola Buku
                            </a>
                            <a href="{{ route('loans.index') }}" class="px-4 py-2 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('loans.index') ? 'bg-blue-50 text-blue-600' : 'text-slate-500 hover:bg-slate-50' }}">
                                Transaksi
                            </a>
                            <a href="{{ route('users.index') }}" class="px-4 py-2 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('users.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-500 hover:bg-slate-50' }}">
                                Anggota
                            </a>
                        @else
                            {{-- MENU KHUSUS ANGGOTA --}}
                            <a href="{{ route('books.index') }}" class="px-4 py-2 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('books.index') ? 'bg-blue-50 text-blue-600' : 'text-slate-500 hover:bg-slate-50' }}">
                                Katalog
                            </a>
                            <a href="{{ route('loans.my') }}" class="px-4 py-2 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('loans.my') ? 'bg-blue-50 text-blue-600' : 'text-slate-500 hover:bg-slate-50' }}">
                                Pinjaman Saya
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="flex items-center gap-4">
                @auth
                    <div class="flex items-center gap-4 pl-6 border-l border-slate-200">
                        <div class="text-right hidden sm:block leading-tight">
                            <p class="text-[10px] text-blue-600 font-black uppercase tracking-widest">{{ Auth::user()->role }}</p>
                            <p class="text-sm font-black text-slate-800 tracking-tight">{{ Auth::user()->name }}</p>
                        </div>
                        
                        <div class="h-10 w-10 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-500 border border-slate-200">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-rose-50 text-rose-600 p-2.5 rounded-xl hover:bg-rose-600 hover:text-white transition-all shadow-sm active:scale-95 group">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                @endauth

                @guest
                    <div class="flex items-center gap-4">
                        <a href="{{ route('login') }}" class="text-sm text-slate-500 font-bold hover:text-blue-600 transition">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-6 py-3 rounded-2xl text-sm font-black hover:bg-blue-700 transition shadow-xl shadow-blue-100 active:scale-95">Daftar</a>
                    </div>
                @endguest
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-6 py-12 flex-grow">
        {{-- Flash Message Success --}}
        @if(session('success'))
            <div class="fade-in max-w-4xl mx-auto mb-10 bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-[1.5rem] font-bold text-sm flex items-center gap-4 shadow-sm shadow-emerald-50">
                <div class="bg-emerald-500 text-white p-1 rounded-full shadow-lg shadow-emerald-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </div>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Flash Message Error --}}
        @if(session('error'))
            <div class="fade-in max-w-4xl mx-auto mb-10 bg-rose-50 border border-rose-100 text-rose-700 px-6 py-4 rounded-[1.5rem] font-bold text-sm flex items-center gap-4 shadow-sm shadow-rose-50">
                <div class="bg-rose-500 text-white p-1 rounded-full shadow-lg shadow-rose-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </div>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 py-12 mt-auto">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-2">
                    <div class="bg-slate-900 p-1.5 rounded-lg">
                        <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="text-sm font-black text-slate-800 tracking-tight">LibManager.</span>
                </div>
                
                <p class="text-slate-400 text-[10px] font-bold uppercase tracking-[0.2em]">
                    &copy; 2026 LibManager &bull; Universitas Mayasari Bakti &bull; Created by Luthfy
                </p>
                
                <div class="flex gap-4">
                    <div class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></div>
                    <span class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">System Online</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>