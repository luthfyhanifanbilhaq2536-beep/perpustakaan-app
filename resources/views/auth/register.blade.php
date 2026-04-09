@extends('layouts.app')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[80vh]">
    <div class="max-w-md w-full bg-white p-10 rounded-3xl shadow-2xl shadow-slate-200 border border-slate-100">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-50 rounded-2xl text-blue-600 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
            </div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Gabung Anggota</h2>
            <p class="text-slate-500 mt-2 font-medium text-sm">Mulai petualangan literasimu bersama LibManager.</p>
        </div>

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-100 text-rose-600 p-4 mb-6 rounded-2xl animate-shake">
                <div class="flex items-center gap-2 mb-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <p class="text-xs font-black uppercase tracking-wider">Periksa Kembali Data Anda:</p>
                </div>
                <ul class="list-disc ml-5 text-[11px] font-bold leading-relaxed">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/register" method="POST" class="space-y-5">
            @csrf
            
            <div class="group">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1.5 group-focus-within:text-blue-600 transition-colors">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white outline-none transition-all placeholder:text-slate-300 font-medium" 
                    placeholder="Masukkan nama lengkap..." required>
            </div>

            <div class="group">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1.5 group-focus-within:text-blue-600 transition-colors">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white outline-none transition-all placeholder:text-slate-300 font-medium" 
                    placeholder="nama@email.com" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="group">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1.5 group-focus-within:text-blue-600 transition-colors">Password</label>
                    <input type="password" name="password" 
                        class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white outline-none transition-all placeholder:text-slate-300 font-medium" 
                        placeholder="••••••••" required>
                </div>
                <div class="group">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1.5 group-focus-within:text-blue-600 transition-colors">Konfirmasi</label>
                    <input type="password" name="password_confirmation" 
                        class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white outline-none transition-all placeholder:text-slate-300 font-medium" 
                        placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-2xl shadow-xl shadow-blue-100 transition duration-300 transform active:scale-95 flex items-center justify-center gap-2 group mt-4">
                Daftar Sekarang
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </form>

        <div class="mt-10 text-center border-t border-slate-100 pt-8">
            <p class="text-sm text-slate-500 font-medium">
                Sudah punya akun? 
                <a href="/login" class="text-blue-600 font-extrabold hover:text-blue-700 hover:underline underline-offset-4 decoration-2 transition-all">Login di sini</a>
            </p>
        </div>
    </div>
</div>

<style>
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-4px); }
        75% { transform: translateX(4px); }
    }
    .animate-shake { animation: shake 0.4s ease-in-out; }
</style>
@endsection