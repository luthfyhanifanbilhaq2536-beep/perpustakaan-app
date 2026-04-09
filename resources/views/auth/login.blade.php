@extends('layouts.app')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[60vh]">
    <div class="max-w-md w-full bg-white p-10 rounded-3xl shadow-2xl shadow-slate-200 border border-slate-100">
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-50 rounded-2xl text-blue-600 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Selamat Datang</h2>
            <p class="text-slate-500 mt-2 font-medium text-sm italic">Silakan masuk untuk mengelola koleksi buku.</p>
        </div>
        
        @if($errors->any())
            <div class="bg-rose-50 border border-rose-100 text-rose-600 p-4 mb-8 rounded-xl flex items-center gap-3">
                <p class="text-xs font-bold uppercase tracking-wide">{{ $errors->first() }}</p>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf
            <div class="group">
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Alamat Email</label>
                <input type="email" name="email" autocomplete="off" value="{{ old('email') }}"
                    class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-medium" 
                    placeholder="nama@email.com" required>
            </div>
            
            <div class="group">
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Kata Sandi</label>
                <input type="password" autocomplete="off" name="password" 
                    class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-medium" 
                    placeholder="••••••••" required>
            </div>

            <button type="submit" class="w-full bg-slate-900 hover:bg-blue-600 text-white font-black py-4 rounded-2xl shadow-xl transition duration-300 transform active:scale-95">
                Masuk Sekarang
            </button>
        </form>
        
        <div class="mt-10 text-center border-t border-slate-100 pt-8">
            <p class="text-sm text-slate-500 font-medium">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-blue-600 font-extrabold hover:underline">Daftar Anggota</a>
            </p>
        </div>
    </div>
</div>
@endsection