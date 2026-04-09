@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('books.index') }}" class="group inline-flex items-center gap-2 text-slate-500 hover:text-blue-600 transition-colors font-medium">
            <div class="p-2 rounded-lg bg-white border border-slate-200 group-hover:border-blue-200 group-hover:bg-blue-50 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
            </div>
            Kembali ke Katalog
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-8 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-black text-slate-800 tracking-tight">Edit Koleksi</h2>
                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-1">Update Data Buku</p>
            </div>
            <span class="bg-amber-100 text-amber-700 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest border border-amber-200">
                Mode Koreksi
            </span>
        </div>

        {{-- Jangan lupa enctype untuk upload file --}}
        <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            @method('PUT')
            
            <div class="group">
                <label for="title" class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 group-focus-within:text-blue-600 transition-colors">Judul Buku</label>
                <input type="text" name="title" id="title" value="{{ $book->title }}"
                    class="w-full px-5 py-4 rounded-2xl bg-slate-50 border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-bold text-slate-700" required>
            </div>

            <div class="group">
                <label for="author" class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 group-focus-within:text-blue-600 transition-colors">Nama Penulis</label>
                <input type="text" name="author" id="author" value="{{ $book->author }}"
                    class="w-full px-5 py-4 rounded-2xl bg-slate-50 border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-bold text-slate-700" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="group">
                    <label for="stock" class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Jumlah Stok</label>
                    <input type="number" name="stock" id="stock" min="0" value="{{ $book->stock }}"
                        class="w-full px-5 py-4 rounded-2xl bg-slate-50 border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-black text-blue-600" required>
                </div>

                <div class="group">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Cover Saat Ini</label>
                    <div class="h-14 w-14 rounded-xl border border-slate-200 overflow-hidden bg-slate-100 flex items-center justify-center">
                        @if($book->image)
                            <img src="{{ asset('storage/books/' . $book->image) }}" class="w-full h-full object-cover">
                        @else
                            <svg class="h-6 w-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        @endif
                    </div>
                </div>
            </div>

            <div class="group">
                <label for="image" class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 text-wrap">Ganti Cover (Kosongkan jika tidak diubah)</label>
                <input type="file" name="image" id="image" 
                    class="w-full px-5 py-3 rounded-2xl border-2 border-dashed border-slate-200 hover:border-blue-400 hover:bg-blue-50/50 transition-all cursor-pointer text-sm font-bold text-slate-500 file:hidden">
            </div>

            <div class="mt-10 pt-8 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('books.index') }}" class="px-6 py-3 rounded-xl text-slate-400 font-black uppercase text-[10px] tracking-widest hover:text-rose-500 transition-colors">
                    Batalkan
                </a>
                <button type="submit" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-blue-600 text-white px-8 py-4 rounded-2xl font-black text-sm transition-all shadow-xl shadow-slate-200 active:scale-95 group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-400 group-hover:rotate-180 transition-transform duration-500" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" />
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection