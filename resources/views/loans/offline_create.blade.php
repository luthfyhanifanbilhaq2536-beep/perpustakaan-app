@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-2">
            <span class="bg-blue-600 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest">Staff Only</span>
        </div>
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Peminjaman Offline</h2>
        <p class="text-slate-500 mt-1 italic leading-relaxed">Input data peminjam di sini. Jika email belum terdaftar, sistem akan otomatis membuatkan akun baru.</p>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 p-10">
        <form action="{{ route('loans.offline.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="group">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 group-focus-within:text-blue-600 transition-colors">Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Contoh: Budi Santoso" 
                        class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:border-blue-500 focus:bg-white font-bold transition-all shadow-inner" required>
                </div>

                <div class="group">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 group-focus-within:text-blue-600 transition-colors">Alamat Email</label>
                    <input type="email" name="email" placeholder="budi@example.com" 
                        class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:border-blue-500 focus:bg-white font-bold transition-all shadow-inner" required>
                </div>
            </div>

            <hr class="border-slate-100 my-2">

            <div class="group">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 group-focus-within:text-blue-600 transition-colors">Pilih Judul Buku</label>
                <select name="book_id" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:border-blue-500 focus:bg-white font-bold transition-all shadow-inner" required>
                    <option value="">-- Pilih Buku yang Tersedia --</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}">{{ $book->title }} (Stok: {{ $book->stock }})</option>
                    @endforeach
                </select>
            </div>

            <div class="group">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 text-blue-600">Batas Waktu Pengembalian</label>
                <input type="date" name="due_date" value="{{ date('Y-m-d', strtotime('+7 days')) }}" 
                    class="w-full px-5 py-4 bg-slate-50 border border-blue-100 rounded-2xl outline-none focus:border-blue-500 focus:bg-white font-bold transition-all shadow-sm" required>
                <p class="text-[9px] text-slate-400 mt-2 italic">* Standar waktu pinjam adalah 1 minggu.</p>
            </div>

            <div class="pt-6 flex gap-4">
                <a href="{{ route('loans.index') }}" class="flex-1 px-6 py-4 rounded-2xl text-[10px] font-black uppercase text-slate-400 text-center tracking-widest hover:bg-slate-50 transition-colors">Kembali</a>
                <button type="submit" class="flex-1 bg-slate-900 text-white px-6 py-4 rounded-2xl font-black text-[10px] uppercase shadow-xl hover:bg-blue-600 transition-all active:scale-95">Proses Pinjaman</button>
            </div>
        </form>
    </div>
</div>
@endsection